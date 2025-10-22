<?php
// BAGIAN A (DERET A)

$deretA = [4, 6, 9, 13, 18]; 
$jml_angka_tambahan_A = 2; // jumlah angka yg ingin ditambahkan itu ada 2 setelah angka 18

// hitung berapa selisih di dua angka terakhir (18 - 13 = 5)
$selisih = $deretA[count($deretA) - 1] - $deretA[count($deretA) - 2];

// perulangan untuk menambahkan angka selanjutnya yaitu sebanyak 2 angka
for ($i = 0; $i < $jml_angka_tambahan_A; $i++) {
    $selisih++;  // selisih ditambah 1
    $deretA[] = end($deretA) + $selisih;
}

echo implode(", ", $deretA) . "<br>";


// BAGIAN B (DERET B)
$deretB = [2, 2, 3, 3, 4]; 
$jml_angka_tambahan_B = 2; // jumlah angka yg mau ditambah, itu ada 2 setelah angka 4 (terakhir)

for ($i = 0; $i < $jml_angka_tambahan_B; $i++) {
    $jml_data_awal = count($deretB); // ini dibuatkan dlu variabel untuk simpan jumlah datanya biar tdk terlalu panjang kalau di percabangan

    if ($deretB[$jml_data_awal - 1] == $deretB[$jml_data_awal - 2]) {
        $deretB[] = $deretB[$jml_data_awal - 1] + 1; // kalau 2 angka terakhirnya sm, tambah 1 angka paling akhir (4+1=5)
    } else {
        $deretB[] = $deretB[$jml_data_awal - 1]; // kalau tdk sm, maka yg muncul angka terakhir itu lagi (jadii diulang munculnya)
    } 
}

echo implode(", ", $deretB) . "<br>";


// BAGIAN C (DERET C)
$deretC = [1, 9, 2, 10, 3];
$jml_tambah = 2;


$lastKecil = 0; // buat dlu variabel utk tampung angka kecil-kecil (1,2,3, dll)
$lastBesar = 0; // variabel utk tampung angka besar-besar (9,10, dll)

for ($i = 0; $i < count($deretC); $i++) {
    if ($i % 2 == 0) {
        // indeks genap → angka kecil
        $lastKecil = $deretC[$i];
    } else {
        // indeks ganjil → angka besar
        $lastBesar = $deretC[$i];
    }
}

// Tambahkan angka sesuai pola
for ($i = 0; $i < $jml_tambah; $i++) {
    if (count($deretC) % 2 == 0) {
        // jumlah data genap → giliran jalur kecil
        $lastKecil++;
        $deretC[] = $lastKecil;
    } else {
        // jumlah data ganjil → giliran jalur besar
        $lastBesar++;
        $deretC[] = $lastBesar;
    }
}

echo implode(", ", $deretC);

?>
