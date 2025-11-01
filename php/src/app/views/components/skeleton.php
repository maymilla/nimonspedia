<?php
function skeleton($width = "100%", $height = "1rem", $rounded = "8px") {
    echo "
        <div class='skeleton' style='
            width: $width;
            height: $height;
            border-radius: $rounded;
        '></div>
    ";
}
?>

<!-- How to use -->
<!-- include __DIR__ . '/../components/skeleton.php'; -->
 
<!-- // 200px x 20px skeleton
skeleton("200px", "20px");

// 50% width, 3rem height
skeleton("50%", "3rem", "12px");

// Circle skeleton
skeleton("60px", "60px", "50%"); -->