<?php

class ProfileController extends BaseController {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new UserModel();
    }

    public function index() {

        // mengambil data user dari database 
        $userid = $_SESSION['user_id'];

        $name = $this->userModel->getUsernameById($userid);
        $email = $this->userModel->getEmailById($userid);
        $address = $this->userModel->getAddressById($userid);
        $avatar = $this->userModel->getAvatarPathByUserId($userid);

        $this->render('components/profile', [
            'title' => 'Profile - Nimonspedia',
            'hideNavbar' => false,
            'name' => $name,
            'email' => $email,
            'address' => $address,
            'avatarpath' => $avatar
        ]);
    }

    public function editUsername() {

        // ambil data dari form POST
        $newUsername = $_POST['new_username'];

        // cek apakah username kososng
        if (empty($newUsername)) {
            $this->render('components/profile', [
                'title' => 'Edit Username - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Username tidak boleh kosong!',
                'notification_type' => 'error'
            ]);
            exit();
        }

        // cek apakah username sudah dipakai
        if ($this->userModel->isUsernameExists($newUsername)) {
            $this->render('components/profile', [
                'title' => 'Edit Username - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Username sudah dipakai!',
                'notification_type' => 'error'
            ]);
            exit();
        }

        // update username di database
        $userid = $_SESSION['user_id'];
        $this->userModel->updateUsername($userid, $newUsername);
        $_SESSION['username'] = $newUsername;

        // edit berhasil
        $name = $this->userModel->getUsernameById($userid);
        $email = $this->userModel->getEmailById($userid);
        $address = $this->userModel->getAddressById($userid);
        $avatar = $this->userModel->getAvatarPathByUserId($userid);
        $this->render('components/profile', [
            'title' => 'Edit Address - Nimonspedia',
            'hideNavbar' => false,
            'notification' => 'Username berhasil diupdate!',
            'notification_type' => 'success',
            'name' => $name,
            'email' => $email,
            'address' => $address,
            'avatarpath' => $avatar
        ]);
    }

    public function editAddress() {

        // ambil data dari form POST
        $newAddress = $_POST['new_address'];

        // cek apakah address kosong
        if (empty($newAddress)) {
            $this->render('components/profile', [
                'title' => 'Edit Address - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Address tidak boleh kosong!',
                'notification_type' => 'error'
            ]);
            exit();
        }

        // update address di database
        $userid = $_SESSION['user_id'];
        $this->userModel->updateAddress($userid, $newAddress);

        // edit berhasil
        $name = $this->userModel->getUsernameById($userid);
        $email = $this->userModel->getEmailById($userid);
        $address = $this->userModel->getAddressById($userid);
        $avatar = $this->userModel->getAvatarPathByUserId($userid);
        $this->render('components/profile', [
            'title' => 'Edit Address - Nimonspedia',
            'hideNavbar' => false,
            'notification' => 'Address berhasil diupdate!',
            'notification_type' => 'success',
            'name' => $name,
            'email' => $email,
            'address' => $address,
            'avatarpath' => $avatar
        ]);
    }

    public function editPassword() {
        // ambil data dari form POST
        $oldPassword = $_POST['old_password'];
        $newPassword = $_POST['new_password'];
        $newPasswordConfirm = $_POST['new_password_confirm'];
        $userid = $_SESSION['user_id'];

        // cek apakah old pasword benar
        $realPassword = $this->userModel->getPasswordById($userid);
        if (!password_verify($oldPassword, $realPassword)) {
            $this->render('components/profile', [
                'title' => 'Edit Password - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Password Salah!',
                'notification_type' => 'error'
            ]);
            exit();
        }

        // cek apakah new password dan konfirmasi sama
        if ($newPassword !== $newPasswordConfirm) {
            $this->render('components/profile', [
                'title' => 'Edit Password - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Konfirmasi Password masih salah!',
                'notification_type' => 'error'
            ]);
            exit();
        }

        // update password di database
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->userModel->updatePassword($userid, $hashedPassword);

        // edit berhasil
        $_SESSION['password'] = $newPassword;
        $name = $this->userModel->getUsernameById($userid);
        $email = $this->userModel->getEmailById($userid);
        $address = $this->userModel->getAddressById($userid);
        $avatar = $this->userModel->getAvatarPathByUserId($userid);
        $this->render('components/profile', [
            'title' => 'Edit Address - Nimonspedia',
            'hideNavbar' => false,
            'notification' => 'Password berhasil diupdate!',
            'notification_type' => 'success',
            'name' => $name,
            'email' => $email,
            'address' => $address,
            'avatarpath' => $avatar
        ]);
    }

    public function editAvatar() {
        // ambil data dari form POST
        $userid = $_SESSION['user_id'];
        $avatarFile = $_FILES['new_avatar'];

        // cek apakah file diupload tanpa error
        if ($avatarFile['error'] !== UPLOAD_ERR_OK) {
            $this->render('components/profile', [
                'title' => 'Edit Avatar - Nimonspedia',
                'hideNavbar' => false,
                'notification' => 'Error saat mengupload avatar!',
                'notification_type' => 'error'
            ]);
            exit();
        }

        // ambil username untuk penamaan file
        $username = $this->userModel->getUsernameById($userid);

        // simpan file avatar ke folder profiles
        $targetDir = __DIR__ . '/../../public/assets/images/profiles/';
        $fileTmpPath = $avatarFile['tmp_name'];
        $fileName = $avatarFile['name'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = $username . '_avatar_' . uniqid() . '.' . $fileExtension;

        $destPath = $targetDir . $newFileName;
        move_uploaded_file($fileTmpPath, $destPath);

        // update path avatar di database
        $avatarPath = '/public/assets/images/profiles/' . $newFileName;
        $this->userModel->updateAvatar($userid, $avatarPath);

        // avatar path itu yang disimpan di server
        // dest path itu yang disimpan di brower (cuma buat move)
        // yang disimpan di database itu avatar path
        

        // echo "<pre>";
        // // echo "Avatar Path after upload: " . $avatarPath . "\n";
        // echo "Destination Path: " . $destPath . "\n";
        // echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>";
        // echo "</pre>";

        // edit berhasil
        $name = $this->userModel->getUsernameById($userid);
        $email = $this->userModel->getEmailById($userid);
        $address = $this->userModel->getAddressById($userid);
        $avatar = $this->userModel->getAvatarPathByUserId($userid);
        $_SESSION['avatar_path'] = $avatarPath;
        $this->render('components/profile', [
            'title' => 'Edit Avatar - Nimonspedia',
            'hideNavbar' => false,
            'notification' => 'Avatar berhasil diupdate!',
            'notification_type' => 'success',
            'name' => $name,
            'email' => $email,
            'address' => $address,
            'avatarpath' => $avatarPath
        ]);
    }

    public function getBalance() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $balance = $this->userModel->getBalanceByUserId($userId);
        
        echo json_encode(['balance' => $balance]);
    }

    public function getProfile() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $userId = $_SESSION['user_id'];
        
        $user = [
            'user_id' => $userId,
            'name' => $this->userModel->getUsernameById($userId),
            'email' => $this->userModel->getEmailById($userId),
            'address' => $this->userModel->getAddressById($userId),
            'balance' => $this->userModel->getBalanceByUserId($userId),
            'avatar_path' => $this->userModel->getAvatarPathByUserId($userId),
            'role' => $_SESSION['role'] ?? null
        ];
        
        echo json_encode(['user' => $user]);
    }

}
?>