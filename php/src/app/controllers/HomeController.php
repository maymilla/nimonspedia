<?php

class HomeController extends BaseController {
    
    public function index() {
        // Redirect to products page (product discovery)
        $this->redirect('/products');
    }
}