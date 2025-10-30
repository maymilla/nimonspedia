<?php
    // halaman khusus seller
    requireSeller();
?>

<h1>Welcome to your dashboard</h1>
<?php 

// halaman khusus seller
requireSeller();

echo "session data : <br>";
print_r($_SESSION);
echo "<br>cookie data : <br>";
print_r($_COOKIE);
?>