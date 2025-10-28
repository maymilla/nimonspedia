<?php

class ProfileController extends BaseController {
    public function index() {
        $this->render('components/profile', [
            'title' => 'Profile - Nimonspedia',
            'hideNavbar' => false
        ]);
    }

    public function editUsername() {
        $this->render('modal/profile-edit-username', [
            'title' => 'Edit Username - Nimonspedia',
            'hideNavbar' => true
        ]);
    }
}
?>