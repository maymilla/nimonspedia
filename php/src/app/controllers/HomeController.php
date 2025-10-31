<?php

class HomeController extends BaseController {
    
    public function index() {
        $role = $_SESSION['role'] ?? 'guest';
        if ($role === 'SELLER') {
            $this->redirect('/dashboard');
        } else {
            $this->redirect('/discover');
        }
    }
}