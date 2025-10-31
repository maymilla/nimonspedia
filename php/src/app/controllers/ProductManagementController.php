<?php

class ProductManagementController extends BaseController {
    
    public function index() {


            // Dummy data: array of array
            $products = [
                ["/public/assets/defaut-avatar.webp", "Kopi Arabika Gayo", "Minuman", "Rp 75.000", 25, "Tersedia"],
                ["/public/assets/defaut-avatar.webp", "Teh Hijau Premium", "Minuman", "Rp 50.000", 12, "Tersedia"],
                ["/public/assets/defaut-avatar.webp", "Cokelat Hitam 80%", "Makanan", "Rp 40.000", 8, "Hampir Habis"],
                ["/public/assets/defaut-avatar.webp", "Madu Hutan Asli", "Kesehatan", "Rp 120.000", 0, "Stok Habis"],
                ["/public/assets/defaut-avatar.webp", "Minyak Zaitun Extra Virgin", "Bahan Dapur", "Rp 90.000", 17, "Tersedia"]
            ];


        $this->render('components/productManagement', [
            'title' => 'Product Management - Nimonspedia',
            'hideNavbar' => false,
            'products' => $products
        ]);
    }
}