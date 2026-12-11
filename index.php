<?php

require('./Jasa.php');
require('./Qris.php');
require('./VirtualAccount.php');

use PemObjek\Marketplace\Jasa;
use PemObjek\Marketplace\Qris;
use PemObjek\Marketplace\VirtualAccount;

// Membuat object dan mengisi properti melalui setter (method chaining)
$produk = new Jasa();

$produk->setKode('P0001')
       ->setNama('Laptop')
       ->setHarga(10000000)
       ->setStok(5);

// Menampilkan hasil melalui getter & method
echo "Kode: " . $produk->getKode() . "<br/>";
echo "Produk: " . $produk->getNama() . "<br/>";
echo "Harga: Rp. " . $produk->getHarga() . "<br/>";
echo "Stok: " . $produk->getStok() . "<br/>";
echo "Pajak: " . $produk->pajak() . "%<br/>";
echo "Total harga setelah pajak: Rp. " . $produk->total() . "<br/>";
echo "Metode pembayaran: " . $produk->payment(new Qris()) . "<br/>";
echo "Metode pembayaran: " . $produk->payment(new VirtualAccount()) . "<br/>";