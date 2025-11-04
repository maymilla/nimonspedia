<?php

class DashboardController extends BaseController {
    private $userModel;
    private $storeModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();
        $this->storeModel = new StoreModel();
    }

    public function index() {

        // ambil data session
        $userid = $_SESSION['user_id'] ?? null;
        

        // ambil data dari database
        $storename = $this->userModel->getStoreNameByUserId($userid);
        $storedesc = $this->userModel->getStoreDescriptionByUserId($userid);
        $storelogopath = $this->userModel->getStoreLogoPathByUserId($userid);

        $this->render('components/dashboard', [
            'title' => 'Dashboard - Nimonspedia',
            'hideNavbar' => false,
            'storename' => $storename,
            'storedesc' => $storedesc,
            'storeavatar' => $storelogopath
        ]);
    }

    public function edit() {
        // ambil data session
        $userid = $_SESSION['user_id'] ?? null;
        $username = $_SESSION['username'] ?? null;

        // ambil data dari form
        $newStoreName = !empty($_POST['new_username']) ? $_POST['new_username'] : null;
        $newStoreDesc = !empty($_POST['new_description']) ? $_POST['new_description'] : null;
        $newStoreAvatar = !empty($_FILES['new_avatar']['name']) ? $_FILES['new_avatar'] : null;

        // cek apakah nama toko lebih dari 100 karakter
        if ($newStoreName !== null && !isStoreNameValid($newStoreName)) {
            $this->render('components/dashboard', [
                'title' => 'Dashboard - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Store name must be 100 characters or less',
                'notification_type' => 'error',
            ]);
            exit();
        }

        // cek apakah nama toko sudah dipakai
        if ($this->storeModel->isStoreNameTaken($newStoreName)) {
            $this->render('components/dashboard', [
                'title' => 'Dashboard - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Store name is already taken',
                'notification_type' => 'error',
            ]);
            exit();
        }

        // update data di database
        if ($newStoreName !== null) {
            $this->userModel->updateStoreName($userid, $newStoreName);
            $_SESSION['store_name'] = $newStoreName;
        }
        if ($newStoreDesc !== null && strip_tags($newStoreDesc) !== '') {
            // echo "Updating store description to: " . $newStoreDesc; // Debug 
            $this->userModel->updateStoreDescription($userid, $newStoreDesc);
            $_SESSION['store_description'] = $newStoreDesc;
            
        }
        if ($newStoreAvatar !== null && isset($newStoreAvatar['error']) && $newStoreAvatar['error'] === UPLOAD_ERR_OK) {
            $targetDir = __DIR__ . '/../../public/assets/images/profiles/';
            $fileTmpPath = $newStoreAvatar['tmp_name'];
            $fileName = $newStoreAvatar['name'];
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = $username . '_logo_' . uniqid() . '.' . $fileExtension;

            $destPath = $targetDir . $newFileName;
            move_uploaded_file($fileTmpPath, $destPath);

            $avatarPath = '/public/assets/images/profiles/' . $newFileName;
            $this->userModel->updateAvatar($userid, $avatarPath);
            $this->userModel->updateStoreLogoPath($userid, $avatarPath);

            $_SESSION['avatar_path'] = $avatarPath;
        }



        header("Location: /dashboard");
        exit();
    }
}
?>