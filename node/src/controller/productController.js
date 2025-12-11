import pool from "../config/database.js";

export const getAllProducts = async (req, res) => {
  try {
    const includeDeleted = String(req.query.include_deleted || "0") === "1";

    const sql = `
      SELECT *
      FROM Product
      ${includeDeleted ? "" : "WHERE deleted_at IS NULL"}
      ORDER BY product_id ASC
    `;

    const result = await pool.query(sql);
    res.json(result.rows);
  } catch (err) {
    console.error("Error fetching products:", err);
    res.status(500).json({ error: "Failed to fetch products" });
  }
};

export const getProductsById = async (req, res) => {
    try {
    const { productId } = req.params;

    const sql = `
      SELECT *
      FROM Product
      WHERE product_id = $1
      AND deleted_at IS NULL
    `;

    const result = await pool.query(sql, [productId]);

    if (result.rows.length === 0) {
      return res.status(404).json({ error: "Product not found" });
    }

    res.json(result.rows);
  } catch (err) {
    console.error("Error fetching product:", err);
    res.status(500).json({ error: "Failed to fetch product" });
  }
};


export const getProductByStoreId = async (req, res) => {
  try {
    const { storeId } = req.params;

    const sql = `
      SELECT *
      FROM Product
      WHERE store_id = $1
      AND deleted_at IS NULL
    `;

    const result = await pool.query(sql, [storeId]);

    if (result.rows.length === 0) {
      return res.status(404).json({ error: "Product not found" });
    }

    res.json(result.rows);
  } catch (err) {
    console.error("Error fetching product:", err);
    res.status(500).json({ error: "Failed to fetch product" });
  }
};
