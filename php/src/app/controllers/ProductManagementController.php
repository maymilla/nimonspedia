<?php

class ProductManagementController extends BaseController {
    
    public function index() {
        $this->render('components/productManagement', [
            'title' => 'Product Management - Nimonspedia',
            'hideNavbar' => false
        ]);
    }
}