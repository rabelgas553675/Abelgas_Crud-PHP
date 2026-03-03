<?php

// Validate number (reject negative)
function validateNumber($number) {
    if (!is_numeric($number) || $number < 0) {
        return false;
    }
    return true;
}

// Compute total
function computeTotal($price, $qty) {
    return $price * $qty;
}

// Redirect function
function redirect($page) {
    header("Location: $page");
    exit();
}

?>