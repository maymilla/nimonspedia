import express from "express";
import { getAllProducts, getProductByStoreId, getProductsById } from "../controller/productController.js";

const router = express.Router();

router.get("/", getAllProducts);
router.get("/:productId", getProductsById);
router.get("/store/:storeId", getProductByStoreId);

export default router;
