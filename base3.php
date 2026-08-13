<?php
$nama = $_GET['nama'];
$umur = $_GET['umur'];

//foreach
//superglobal variable 
//fungsi yang sudah disediakn oleh php
//1. $_post
//2. $_get

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <form:get>
   <input type="text" name="nama">
   <label for="umur"></label>
   <input type="number" name="umur">
   <label for=""></label>
   <input type="submit" value="kirim">
   <<?php eche $nama; ?>
   <?=  $umur; 
    ?>
    <--jika umurnya di ats 17 =selamat, [nama ] dapat ktp-->
    <--jika umurnya di bawah 16 =mohon maaf [nama]  tidak dapat ktp-->
</body>;
</html>
