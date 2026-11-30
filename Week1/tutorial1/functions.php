
<?php

// Exercise 9
function formatPrice($price) {
    return "Rs. " . $price;
}

// Exercise 10
function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
}

?>
