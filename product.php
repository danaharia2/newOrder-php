<?php
class Product {
    private $productName;
    private $price;

    public function __construct($productName, $price) {
        $this->productName = $productName;
        $this->price = $price;
    }

    public function getProductName() {
        return $this->productName;
    }

    public function getPrice() {
        return $this->price;
    }

    public function setProductName($productName) {
        $this->productName = $productName;
    }

    public function setPrice($price) {
        $this->price = $price;
    }
}