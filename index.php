<?php
include "Mahasiswa.php";

// Objek Pertama (dari materi utama) [cite: 167]
echo "<h3>Data Mahasiswa 1:</h3>";
$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');
$mahasiswaTI->tampilkanData(); // Menggunakan method baru dari latihan

// LATIHAN: Menambah 2 objek baru 

// Objek Kedua
echo "<h3>Data Mahasiswa 2:</h3>";
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2020.16081', 'Amar', 'Sistem Informasi');
$mahasiswaSI->tampilkanData();

// Objek Ketiga
echo "<h3>Data Mahasiswa 3:</h3>";
$mahasiswaBaru = new Mahasiswa();
$mahasiswaBaru->setData('A11.2023.12345', 'Visco', 'Teknik Informatika');
$mahasiswaBaru->tampilkanData();