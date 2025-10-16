<?php
class Order {
    private $user;
    private $product;
    private $quantity;

    public function __construct(User $user, Product $product, $quantity) {
        $this->user = $user;
        $this->product = $product;
        $this->quantity = $quantity;
    }

    // Fungsi untuk format mata uang Rupiah
    private function formatRupiah($angka) {
        return number_format($angka, 2, ',', '.');
    }

    // Method baru yang sudah dimodifikasi
    public function getOrderDetails() {
        $totalHarga = $this->product->getPrice() * $this->quantity;
        
        return "Nama User: " . $this->user->getName() . "<br>" .
               "Produk: " . $this->product->getProductName() . "<br>" .
               "Harga Satuan: " . $this->formatRupiah($this->product->getPrice()) . "<br>" .
               "Jumlah: " . $this->quantity . "<br>" .
               "Total Harga: " . $this->formatRupiah($totalHarga);
    }
}