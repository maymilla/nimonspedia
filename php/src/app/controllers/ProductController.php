<?php

class ProductController extends BaseController {
    
    public function index() {
        $this->render('components/productDiscovery', [
            'title' => 'Product Discovery - Nimonspedia',
            'hideNavbar' => false
        ]);
    }
}