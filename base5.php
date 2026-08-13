<?php
 function cek_data($data){
    if (isset $get[$data]) =="true"}{
        return $_GET[$data]
    } else{
        return 0;
    }
     }
 function cal($name){
      if(cek_data($name) == "module"){
        return $a % $b;
      }else if(cek_data($name) =="bagi"){
        return $a / $b;

      }  
 }
?>

<html>
    <head>
    <title>value bagi</title>
</head>

<body>
    <form action="" method="get">
        <label for="angka 1"></label>
        <input type="number" name "angka1">
        <br>
        <label for="angka 2" name "angka2">
        </label>
        <br>
        <label for="angka 3" name="angka2">
        </label>
        <br>
        <input type="submit" name="dor" value="module">
        <input type="submit" name="dor" value="bagi">
    </form>
    <a href="base5.php">
    <button>Refresh</button>
    </a>
<hr>
<h3>output</h3>
<p>angka 1 = <?= cek_data("angka1");  ?></p>
<p>angka 2 = <?= cek_data("angka2");  ?></p>
<p>angka 3 = <?= cek_data("angka3");  ?></p>
<p>Hasilnya</p>

</body>
