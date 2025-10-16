<?php
require "User.php";
require "Product.php";
require "Order.php";

$user = new User("Widianto", "widianto@email.com");
$product = new Product("Laptop", 100000);
$order = new Order($user, $product, 2);

echo $order->getOrderDetails();
?>