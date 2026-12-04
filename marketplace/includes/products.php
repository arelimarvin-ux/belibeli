
<?php

/*
|--------------------------------------------------------------------------
| DATA PRODUK BELIBELI MARKETPLACE
|--------------------------------------------------------------------------
| File ini digunakan oleh:
| - index.php
| - keranjang.php
| - checkout.php
|
| Harga disimpan dalam rupiah.
| Diskon menggunakan angka persen.
|--------------------------------------------------------------------------
*/

$products = [

    // PRODUK 1
    [
        "id" => 1,
        "name" => "Smartphone Android 128GB",
        "category" => "Elektronik",
        "price" => 2500000,
        "discount" => 10,
        "rating" => 4.9,
        "sold" => 125,
        "stock" => 20,
        "image" => "https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&q=80",
        "description" => "Smartphone Android dengan kapasitas penyimpanan 128GB, layar jernih, dan performa untuk kebutuhan sehari-hari."
    ],

    // PRODUK 2
    [
        "id" => 2,
        "name" => "Headphone Wireless Bluetooth",
        "category" => "Elektronik",
        "price" => 450000,
        "discount" => 15,
        "rating" => 4.8,
        "sold" => 98,
        "stock" => 35,
        "image" => "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80",
        "description" => "Headphone wireless dengan koneksi Bluetooth, desain nyaman, dan kualitas suara untuk musik maupun aktivitas belajar."
    ],

    // PRODUK 3
    [
        "id" => 3,
        "name" => "Sepatu Casual Pria",
        "category" => "Fashion",
        "price" => 350000,
        "discount" => 20,
        "rating" => 4.7,
        "sold" => 210,
        "stock" => 40,
        "image" => "https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80",
        "description" => "Sepatu casual dengan desain modern, nyaman digunakan untuk aktivitas sehari-hari."
    ],

    // PRODUK 4
    [
        "id" => 4,
        "name" => "Tas Ransel Minimalis",
        "category" => "Fashion",
        "price" => 275000,
        "discount" => 10,
        "rating" => 4.8,
        "sold" => 175,
        "stock" => 30,
        "image" => "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=600&q=80",
        "description" => "Tas ransel minimalis dengan ruang penyimpanan yang luas untuk sekolah, kuliah, dan bepergian."
    ],

    // PRODUK 5
    [
        "id" => 5,
        "name" => "Jam Tangan Casual",
        "category" => "Aksesoris",
        "price" => 320000,
        "discount" => 12,
        "rating" => 4.6,
        "sold" => 88,
        "stock" => 25,
        "image" => "https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=600&q=80",
        "description" => "Jam tangan casual dengan tampilan elegan dan cocok digunakan untuk berbagai kegiatan."
    ],

    // PRODUK 6
    [
        "id" => 6,
        "name" => "Keyboard Mechanical",
        "category" => "Elektronik",
        "price" => 650000,
        "discount" => 18,
        "rating" => 4.9,
        "sold" => 145,
        "stock" => 18,
        "image" => "https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=600&q=80",
        "description" => "Keyboard mechanical dengan desain ergonomis untuk mengetik, belajar, dan bekerja."
    ],

    // PRODUK 7
    [
        "id" => 7,
        "name" => "Mouse Wireless",
        "category" => "Elektronik",
        "price" => 150000,
        "discount" => 5,
        "rating" => 4.7,
        "sold" => 320,
        "stock" => 50,
        "image" => "https://images.unsplash.com/photo-1527814050087-3793815479db?auto=format&fit=crop&w=600&q=80",
        "description" => "Mouse wireless dengan desain sederhana, nyaman digunakan untuk komputer dan laptop."
    ],

    // PRODUK 8
    [
        "id" => 8,
        "name" => "Kacamata Fashion",
        "category" => "Aksesoris",
        "price" => 125000,
        "discount" => 0,
        "rating" => 4.5,
        "sold" => 76,
        "stock" => 40,
        "image" => "https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=600&q=80",
        "description" => "Kacamata dengan desain modern yang cocok sebagai aksesoris penampilan sehari-hari."
    ],

    // PRODUK 9
    [
        "id" => 9,
        "name" => "Botol Minum Stainless",
        "category" => "Rumah Tangga",
        "price" => 95000,
        "discount" => 8,
        "rating" => 4.6,
        "sold" => 190,
        "stock" => 60,
        "image" => "https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=600&q=80",
        "description" => "Botol minum stainless yang praktis dibawa ke sekolah, kampus, atau saat bepergian."
    ],

    // PRODUK 10
    [
        "id" => 10,
        "name" => "Lampu Meja Minimalis",
        "category" => "Rumah Tangga",
        "price" => 180000,
        "discount" => 10,
        "rating" => 4.8,
        "sold" => 105,
        "stock" => 22,
        "image" => "https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=600&q=80",
        "description" => "Lampu meja minimalis untuk membantu pencahayaan saat membaca dan belajar."
    ],

    // PRODUK 11
    [
        "id" => 11,
        "name" => "Sneakers Wanita",
        "category" => "Fashion",
        "price" => 400000,
        "discount" => 15,
        "rating" => 4.9,
        "sold" => 230,
        "stock" => 28,
        "image" => "https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=600&q=80",
        "description" => "Sneakers wanita dengan desain modern dan nyaman untuk aktivitas sehari-hari."
    ],

    // PRODUK 12
    [
        "id" => 12,
        "name" => "Dompet Kulit Minimalis",
        "category" => "Aksesoris",
        "price" => 175000,
        "discount" => 10,
        "rating" => 4.7,
        "sold" => 90,
        "stock" => 32,
        "image" => "https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=600&q=80",
        "description" => "Dompet minimalis dengan ruang penyimpanan kartu dan uang yang praktis."
    ],

    // PRODUK 13
    [
        "id" => 13,
        "name" => "Tablet Android 10 Inch",
        "category" => "Elektronik",
        "price" => 1800000,
        "discount" => 12,
        "rating" => 4.8,
        "sold" => 150,
        "stock" => 24,
        "image" => "https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=600&q=80",
        "description" => "Tablet Android dengan layar luas untuk belajar, membaca, dan menikmati hiburan."
    ],

    // PRODUK 14
    [
        "id" => 14,
        "name" => "Smartwatch Digital",
        "category" => "Elektronik",
        "price" => 550000,
        "discount" => 15,
        "rating" => 4.7,
        "sold" => 180,
        "stock" => 30,
        "image" => "https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80",
        "description" => "Smartwatch dengan tampilan digital dan desain modern untuk aktivitas sehari-hari."
    ],

    // PRODUK 15
    [
        "id" => 15,
        "name" => "Speaker Bluetooth Portable",
        "category" => "Elektronik",
        "price" => 275000,
        "discount" => 10,
        "rating" => 4.8,
        "sold" => 215,
        "stock" => 35,
        "image" => "https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=600&q=80",
        "description" => "Speaker portable dengan desain ringkas untuk mendengarkan musik di rumah atau saat bepergian."
    ],

    // PRODUK 16
    [
        "id" => 16,
        "name" => "Powerbank 20000mAh",
        "category" => "Elektronik",
        "price" => 350000,
        "discount" => 18,
        "rating" => 4.9,
        "sold" => 275,
        "stock" => 40,
        "image" => "https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?auto=format&fit=crop&w=600&q=80",
        "description" => "Powerbank berkapasitas besar untuk membantu mengisi daya perangkat saat bepergian."
    ],

    // PRODUK 17
    [
        "id" => 17,
        "name" => "Jaket Casual Unisex",
        "category" => "Fashion",
        "price" => 285000,
        "discount" => 15,
        "rating" => 4.7,
        "sold" => 135,
        "stock" => 26,
        "image" => "https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80",
        "description" => "Jaket casual dengan gaya sederhana yang cocok untuk kegiatan sehari-hari."
    ],

    // PRODUK 18
    [
        "id" => 18,
        "name" => "Kaos Basic Cotton",
        "category" => "Fashion",
        "price" => 95000,
        "discount" => 5,
        "rating" => 4.6,
        "sold" => 340,
        "stock" => 60,
        "image" => "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=600&q=80",
        "description" => "Kaos basic dengan desain simpel yang mudah dipadukan dengan berbagai pakaian."
    ],

    // PRODUK 19
    [
        "id" => 19,
        "name" => "Topi Baseball",
        "category" => "Fashion",
        "price" => 85000,
        "discount" => 10,
        "rating" => 4.5,
        "sold" => 120,
        "stock" => 45,
        "image" => "https://images.unsplash.com/photo-帽子?auto=format&fit=crop&w=600&q=80",
        "description" => "Topi baseball dengan desain casual untuk melengkapi penampilan sehari-hari."
    ],

    // PRODUK 20
    [
        "id" => 20,
        "name" => "Sandal Casual",
        "category" => "Fashion",
        "price" => 120000,
        "discount" => 8,
        "rating" => 4.6,
        "sold" => 195,
        "stock" => 50,
        "image" => "https://images.unsplash.com/photo-1603487742131-4160ec999306?auto=format&fit=crop&w=600&q=80",
        "description" => "Sandal casual dengan desain praktis untuk penggunaan sehari-hari."
    ],

    // PRODUK 21
    [
        "id" => 21,
        "name" => "Cermin Meja Minimalis",
        "category" => "Rumah Tangga",
        "price" => 110000,
        "discount" => 10,
        "rating" => 4.7,
        "sold" => 85,
        "stock" => 20,
        "image" => "https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=600&q=80",
        "description" => "Cermin meja dengan desain minimalis untuk mempercantik ruangan."
    ],

    // PRODUK 22
    [
        "id" => 22,
        "name" => "Organizer Meja Kerja",
        "category" => "Rumah Tangga",
        "price" => 75000,
        "discount" => 5,
        "rating" => 4.5,
        "sold" => 145,
        "stock" => 55,
        "image" => "https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&w=600&q=80",
        "description" => "Organizer meja untuk merapikan alat tulis dan perlengkapan kerja."
    ],

    // PRODUK 23
    [
        "id" => 23,
        "name" => "Tempat Penyimpanan Serbaguna",
        "category" => "Rumah Tangga",
        "price" => 135000,
        "discount" => 12,
        "rating" => 4.6,
        "sold" => 110,
        "stock" => 28,
        "image" => "https://images.unsplash.com/photo-収納?auto=format&fit=crop&w=600&q=80",
        "description" => "Tempat penyimpanan serbaguna untuk membantu menjaga barang tetap rapi."
    ],

    // PRODUK 24
    [
        "id" => 24,
        "name" => "Gelang Fashion",
        "category" => "Aksesoris",
        "price" => 65000,
        "discount" => 0,
        "rating" => 4.5,
        "sold" => 160,
        "stock" => 70,
        "image" => "https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=600&q=80",
        "description" => "Gelang fashion dengan desain sederhana untuk melengkapi aksesoris harian."
    ]


];


/*
|--------------------------------------------------------------------------
| FUNGSI HARGA PRODUK
|--------------------------------------------------------------------------
| Menghitung harga setelah diskon.
|--------------------------------------------------------------------------
*/

if (!function_exists("getProductPrice")) {

    function getProductPrice($product)
    {
        $price = (float) $product["price"];

        $discount = (float) ($product["discount"] ?? 0);

        if ($discount > 0) {
            $price = $price - ($price * $discount / 100);
        }

        return max(0, $price);
    }

}


/*
|--------------------------------------------------------------------------
| FUNGSI FORMAT RUPIAH
|--------------------------------------------------------------------------
*/

if (!function_exists("formatRupiah")) {

    function formatRupiah($amount)
    {
        return "Rp" . number_format(
            (float) $amount,
            0,
            ",",
            "."
        );
    }

}


/*
|--------------------------------------------------------------------------
| FUNGSI MENCARI PRODUK BERDASARKAN ID
|--------------------------------------------------------------------------
*/

if (!function_exists("findProductById")) {

    function findProductById($products, $productId)
    {
        foreach ($products as $product) {

            if ((int) $product["id"] === (int) $productId) {
                return $product;
            }

        }

        return null;
    }

}
