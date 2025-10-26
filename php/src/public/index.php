<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Index</title>
    <link rel="stylesheet" href="style/navbar.css">
</head>
<body>

    <?php 
    // include 'components/guest-navbar.php'; 
    include 'components/buyer-navbar.php'; 
    // include 'components/seller-navbar.php'; 

    if (isset($_GET['query'])) {
        $query = trim($_GET['query']);
        echo "<br><p>Hasil pencarian untuk: " . htmlspecialchars($query) . "</p>";
    }
    ?>

    <script src="js/script.js"></script>
</body>
</html>
