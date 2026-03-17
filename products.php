<?php

require_once 'vendor/autoload.php';

$config = require 'config.php';

$client = new \GuzzleHttp\Client();

try {
    $response = $client->get('https://api.stripe.com/v1/products', [
        'headers' => [
            'Authorization' => 'Bearer ' . $config['secret_key'],
        ],
    ]);

    $data = json_decode($response->getBody(), true);
    $products = $data['data'];
} catch (\Exception $e) {
    // Handle error
    $products = [];
    echo 'Error fetching products: ' . $e->getMessage();
}

// Display products
if (!empty($products)) {
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Store</title>
    <style>
        body { font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1 { text-align: center; color: #333; margin-bottom: 40px; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .product { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 20px; transition: transform 0.2s; }
        .product:hover { transform: translateY(-5px); }
        .product img { max-width: 100%; height: 200px; object-fit: cover; border-radius: 4px; margin-bottom: 15px; }
        .product h2 { color: #333; margin: 0 0 10px 0; font-size: 1.2em; }
        .product p { color: #666; margin: 0 0 15px 0; }
        .buy-btn { display: inline-block; background: #6772e5; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold; transition: background 0.2s; }
        .buy-btn:hover { background: #5469d4; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Our Products</h1>
        <div class="products-grid">';
    foreach ($products as $product) {
        echo '<div class="product">';
        if (!empty($product['images'])) {
            echo '<img src="' . htmlspecialchars($product['images'][0]) . '" alt="' . htmlspecialchars($product['name']) . '">';
        } else {
            echo '<div style="height: 200px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #999;">No Image</div>';
        }
        echo '<h2>' . htmlspecialchars($product['name']) . '</h2>';
        echo '<p>' . htmlspecialchars($product['description'] ?? 'No description') . '</p>';
        echo '<a href="checkout.php?product_id=' . $product['id'] . '" class="buy-btn">Buy Now</a>';
        echo '</div>';
    }
    echo '</div></div></body></html>';
} else {
    echo '<!DOCTYPE html><html><head><title>No Products</title></head><body><h1>No products found.</h1></body></html>';
}