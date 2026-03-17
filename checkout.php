<?php

require_once 'vendor/autoload.php';

$config = require 'config.php';

$client = new \GuzzleHttp\Client();

$product_id = $_GET['product_id'] ?? '';

if (!$product_id) {
    die('No product selected.');
}

try {
    // Fetch product details
    $response = $client->get("https://api.stripe.com/v1/products/$product_id", [
        'headers' => [
            'Authorization' => 'Bearer ' . $config['secret_key'],
        ],
    ]);

    $product = json_decode($response->getBody(), true);
    $price_id = $product['default_price'] ?? null;

    if (!$price_id) {
        die('No price associated with this product.');
    }

    // Fetch price details to determine mode
    $response = $client->get("https://api.stripe.com/v1/prices/$price_id", [
        'headers' => [
            'Authorization' => 'Bearer ' . $config['secret_key'],
        ],
    ]);

    $price = json_decode($response->getBody(), true);
    $mode = isset($price['recurring']) ? 'subscription' : 'payment';

    // Create checkout session
    $response = $client->post('https://api.stripe.com/v1/checkout/sessions', [
        'headers' => [
            'Authorization' => 'Bearer ' . $config['secret_key'],
            'Content-Type' => 'application/x-www-form-urlencoded',
        ],
        'form_params' => [
            'line_items[0][price]' => $price_id,
            'line_items[0][quantity]' => 1,
            'mode' => $mode,
            'success_url' => 'http://localhost:8000/success.php',
            'cancel_url' => 'http://localhost:8000/cancel.php',
        ],
    ]);

    $session = json_decode($response->getBody(), true);

    // Redirect to Stripe Checkout
    header('Location: ' . $session['url']);
    exit;

} catch (\Exception $e) {
    die('Error: ' . $e->getMessage());
}