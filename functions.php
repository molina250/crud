<?php
// Validate numbers (Reject negatives)
function validateNumber($num) {
    return (is_numeric($num) && $num >= 0);
}

// Compute total
function computeTotal($price, $qty) {
    return $price * $qty;
}

// Redirect helper
function redirect($url) {
    header("Location: $url");
    exit();
}
?>