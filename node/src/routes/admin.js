import express from 'express';
import bcrypt from 'bcrypt';
import { verifyJWT } from '../middleware/auth.js';
import pool from '../config/database.js';
import jwt from 'jsonwebtoken';

const router = express.Router();

// Admin login (JWT generation)
router.post('/login', async (req, res) => {
  // TODO: Implement admin login logic
  // res.json({ message: 'Admin login endpoint - To be implemented' });
  const { email, password } = req.body;

  console.log('Login attempt for email:', email);
  console.log('Password provided:', password);

  // validate input 
  if (!email || !password) {
    return res.status(400).json({ message: 'Email and password are required' })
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

    console.log('User fetched from DB:', user);

    //  user tidak ditemukan
    if (!user) {
      return res.status(401).json({ error: 'Password atau Email salah' });
    }

    // 3. Pastikan ini admin 
    if (user.role !== 'ADMIN') { 
      return res.status(403).json({ error: 'Akses ditolak' });
    }

    // 4. Bandingkan password
    const isMatch = await bcrypt.compare(password, user.password);

    console.log('Password match result:', isMatch);

    if (!isMatch) {
      return res.status(401).json({ error: 'Password salah' });
      // return res.status(401).json({ error: 'Password atau Email salah' });
    }

    // 5. Buat JWT token
    const token = jwt.sign(
      {
        id: user.id,
        email: user.email,
        role: user.role
      },
      process.env.JWT_SECRET,
      { expiresIn: '1h' }
    );

      res.json({
      message: 'Login berhasil',
      token
    });

  } catch (err) {
    console.error('Login error:', err);
    res.status(500).json({ error: 'Server error' });
  }
});

// Admin info
// router.get('/info', verifyJWT, async (req, res) => {
//   try {
//     const result = await pool.query(
//       `SELECT user_id, name, email, password, role 
//        FROM "User" 
//        WHERE email = $1`,
//       [email]
//     );
//     const user = result.rows[0];
//   }
// });

// Mock data (ganti dengan DB query)
// const allUsers = [
//   { id: 1, name: "User 1", email: "user1@test.com", role: "buyer", balance: 50000, createdAt: "2024-01-15", flags: { checkout: true, chat: true, auction: false } },
//   { id: 2, name: "User 2", email: "user2@test.com", role: "seller", balance: 150000, createdAt: "2024-01-20", flags: { checkout: true, chat: false, auction: true } },
//   { id: 3, name: "User 3", email: "user3@test.com", role: "buyer", balance: 75000, createdAt: "2024-02-01", flags: { checkout: true, chat: true, auction: true } },
//   { id: 4, name: "User 4", email: "user4@test.com", role: "buyer", balance: 75000, createdAt: "2024-02-01", flags: { checkout: true, chat: true, auction: true } },
// ];

// // GET /users?search=xxx&page=1&limit=10
// router.get('/users', verifyJWT, async (req, res) => {
//   try {
//     const search = (req.query.search ) || '';
//     const page = parseInt((req.query.page ) || '1');
//     const limit = parseInt((req.query.limit ) || '10');

//     // Filter berdasarkan name atau email
//     let filteredUsers = allUsers.filter(
//       (u) =>
//         u.name.toLowerCase().includes(search.toLowerCase()) ||
//         u.email.toLowerCase().includes(search.toLowerCase())
//     );

//     const total = filteredUsers.length;

//     // Pagination
//     const start = (page - 1) * limit;
//     const end = start + limit;
//     const pagedUsers = filteredUsers.slice(start, end);

//     res.json({
//       data: pagedUsers,
//       total,
//       page,
//       limit
//     });
//   } catch (err) {
//     console.error(err);
//     res.status(500).json({ message: "Server error" });
//   }
// });

// admin.js
router.get('/users', async (req, res) => {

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
      GROUP BY u.user_id
      ORDER BY u.user_id
    `);

    // res.json(usersResult.rows);
    res.json(usersResult.rows);

    // console.log('Fetched users:', usersResult.rows);
  } catch (err) {
    console.error('Error fetching users:', err);
    res.status(500).json({ error: 'Gagal memuat data user' });
  }
});


// Update user feature flags (protected)
router.put('/users/:userId/features', verifyJWT, async (req, res) => {
  // TODO: Implement feature flag update logic
  res.json({ message: 'Update feature flags endpoint - To be implemented' });
});

// Update global feature flags (protected)
router.put('/features/global', verifyJWT, async (req, res) => {
  // TODO: Implement global feature flag update logic
  res.json({ message: 'Update global flags endpoint - To be implemented' });
});

export default router;
