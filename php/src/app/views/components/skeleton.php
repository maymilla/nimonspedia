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