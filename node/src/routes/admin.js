import express from "express";
import bcrypt from "bcrypt";
import { verifyJWT } from "../middleware/auth.js";
import pool from "../config/database.js";
import jwt from "jsonwebtoken";

const router = express.Router();

// Admin login (JWT generation)
router.post("/login", async (req, res) => {
  // TODO: Implement admin login logic
  // res.json({ message: 'Admin login endpoint - To be implemented' });
  const { email, password } = req.body;

  console.log("Login attempt for email:", email);
  console.log("Password provided:", password);

  // validate input
  if (!email || !password) {
    return res.status(400).json({ message: "Email and password are required" });
  }

  try {
    // ambil user dari database
    const result = await pool.query(
      `SELECT user_id, name, email, password, role 
       FROM "User" 
       WHERE email = $1`,
      [email]
    );
    const user = result.rows[0];

    console.log("User fetched from DB:", user);

    //  user tidak ditemukan
    if (!user) {
      return res.status(401).json({ error: "Password atau Email salah" });
    }

    // 3. Pastikan ini admin
    if (user.role !== "ADMIN") {
      return res.status(403).json({ error: "Akses ditolak" });
    }

    // 4. Bandingkan password
    const isMatch = await bcrypt.compare(password, user.password);

    console.log("Password match result:", isMatch);

    if (!isMatch) {
      return res.status(401).json({ error: "Password salah" });
      // return res.status(401).json({ error: 'Password atau Email salah' });
    }

    // 5. Buat JWT token
    const token = jwt.sign(
      {
        id: user.id,
        email: user.email,
        role: user.role,
      },
      process.env.JWT_SECRET,
      { expiresIn: "1h" }
    );

    res.json({
      message: "Login berhasil",
      token,
    });
  } catch (err) {
    console.error("Login error:", err);
    res.status(500).json({ error: "Server error" });
  }
});

// admin.js
router.get("/users", verifyJWT, async (req, res) => {
  try {
    const usersResult = await pool.query(`
      SELECT 
        u.user_id AS id, 
        u.name, 
        u.email, 
        u.role, 
        u.balance, 
        u.created_at,
        COALESCE(jsonb_object_agg(f.feature_name, f.is_enabled) 
                 FILTER (WHERE f.access_id IS NOT NULL), '{}') AS flags
      FROM "User" u
      LEFT JOIN User_Feature_Access f ON u.user_id = f.user_id
      WHERE u.role != 'ADMIN'
      GROUP BY u.user_id
      ORDER BY u.user_id
    `);

    // res.json(usersResult.rows);
    res.json(usersResult.rows);

    // console.log('Fetched users:', usersResult.rows);
  } catch (err) {
    console.error("Error fetching users:", err);
    res.status(500).json({ error: "Gagal memuat data user" });
  }
});

// Update user feature flags (protected)
router.put("/users/:userId/features", verifyJWT, async (req, res) => {
  const { userId } = req.params;
  const { checkout, chat, auction, reasons } = req.body;

  // Validation
  if (
    typeof checkout !== "boolean" ||
    typeof chat !== "boolean" ||
    typeof auction !== "boolean"
  ) {
    return res.status(400).json({ error: "Invalid flag values" });
  }

  // Validate reasons for disabled flags
  if (!checkout && (!reasons?.checkout || reasons.checkout.length < 10)) {
    return res
      .status(400)
      .json({ error: "Alasan untuk checkout harus minimal 10 karakter" });
  }
  if (!chat && (!reasons?.chat || reasons.chat.length < 10)) {
    return res
      .status(400)
      .json({ error: "Alasan untuk chat harus minimal 10 karakter" });
  }
  if (!auction && (!reasons?.auction || reasons.auction.length < 10)) {
    return res
      .status(400)
      .json({ error: "Alasan untuk auction harus minimal 10 karakter" });
  }

  const client = await pool.connect();

  try {
    await client.query("BEGIN");

    // Update user feature flags
    const flagsToUpdate = [
      {
        feature: "checkout_enabled",
        enabled: checkout,
        reason: reasons?.checkout || null,
      },
      { feature: "chat_enabled", enabled: chat, reason: reasons?.chat || null },
      {
        feature: "auction_enabled",
        enabled: auction,
        reason: reasons?.auction || null,
      },
    ];

    for (const flag of flagsToUpdate) {
      await client.query(
        `
        UPDATE User_Feature_Access
        SET is_enabled = $2,
            reason = $3,
            updated_at = CURRENT_TIMESTAMP
        WHERE user_id = $4 AND feature_name = $1::feature_name_enum
      `,
        [flag.feature, flag.enabled, flag.reason, userId]
      );
    }

    await client.query("COMMIT");

    res.json({
      message: "User flags berhasil diperbarui",
      flags: {
        checkout,
        chat,
        auction,
      },
    });
  } catch (err) {
    await client.query("ROLLBACK");
    console.error("Error updating user flags:", err);
    res.status(500).json({ error: "Gagal memperbarui user flags" });
  } finally {
    client.release();
  }
});

// Get global feature flags
router.get("/features/global", verifyJWT, async (req, res) => {
  try {
    // Query to get all global feature flags
    // We'll use a convention: user_id IS NULL represents global flags
    const result = await pool.query(`
      SELECT feature_name, is_enabled, reason
      FROM User_Feature_Access
      WHERE user_id IS NULL
    `);

    // Transform to the format expected by frontend
    const flags = {
      auctionEnabled: true,
      chatEnabled: true,
      checkoutEnabled: true,
    };

    result.rows.forEach((row) => {
      if (row.feature_name === "auction_enabled") {
        flags.auctionEnabled = row.is_enabled;
      } else if (row.feature_name === "chat_enabled") {
        flags.chatEnabled = row.is_enabled;
      } else if (row.feature_name === "checkout_enabled") {
        flags.checkoutEnabled = row.is_enabled;
      }
    });

    res.json(flags);
  } catch (err) {
    console.error("Error fetching global flags:", err);
    res.status(500).json({ error: "Gagal memuat global flags" });
  }
});

// Update global feature flags (protected)
router.put("/features/global", verifyJWT, async (req, res) => {
  const { auctionEnabled, chatEnabled, checkoutEnabled, reasons } = req.body;

  // Validation
  if (
    typeof auctionEnabled !== "boolean" ||
    typeof chatEnabled !== "boolean" ||
    typeof checkoutEnabled !== "boolean"
  ) {
    return res.status(400).json({ error: "Invalid flag values" });
  }

  // Validate reasons for disabled flags
  if (!auctionEnabled && (!reasons?.auction || reasons.auction.length < 20)) {
    return res
      .status(400)
      .json({ error: "Alasan untuk auction harus minimal 20 karakter" });
  }
  if (!chatEnabled && (!reasons?.chat || reasons.chat.length < 20)) {
    return res
      .status(400)
      .json({ error: "Alasan untuk chat harus minimal 20 karakter" });
  }
  if (
    !checkoutEnabled &&
    (!reasons?.checkout || reasons.checkout.length < 20)
  ) {
    return res
      .status(400)
      .json({ error: "Alasan untuk checkout harus minimal 20 karakter" });
  }

  const client = await pool.connect();

  try {
    await client.query("BEGIN");

    // Update global flags (using user_id IS NULL as convention for global)
    const flagsToUpdate = [
      {
        feature: "auction_enabled",
        enabled: auctionEnabled,
        reason: reasons?.auction || null,
      },
      {
        feature: "chat_enabled",
        enabled: chatEnabled,
        reason: reasons?.chat || null,
      },
      {
        feature: "checkout_enabled",
        enabled: checkoutEnabled,
        reason: reasons?.checkout || null,
      },
    ];

    for (const flag of flagsToUpdate) {
      await client.query(
        `
        UPDATE User_Feature_Access
        SET is_enabled = $2,
            reason = $3,
            updated_at = CURRENT_TIMESTAMP
        WHERE user_id IS NULL AND feature_name = $1::feature_name_enum
      `,
        [flag.feature, flag.enabled, flag.reason]
      );
    }

    await client.query("COMMIT");

    res.json({
      message: "Global flags berhasil diperbarui",
      flags: {
        auctionEnabled,
        chatEnabled,
        checkoutEnabled,
      },
    });
  } catch (err) {
    await client.query("ROLLBACK");
    console.error("Error updating global flags:", err);
    res.status(500).json({ error: "Gagal memperbarui global flags" });
  } finally {
    client.release();
  }
});

export default router;

// router.put('/users/:userId/features', verifyJWT, async (req, res) => {  JWT
