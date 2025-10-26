<?php

class ShoppingCartController extends BaseController {
    public function index() {
        $this->render('components/shoppingCart', [
            'title' => 'Cart - Nimonspedia',
            'hideNavbar' => false
        ]);
    }
}
?>