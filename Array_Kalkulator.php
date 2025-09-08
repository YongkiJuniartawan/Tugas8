<?php
if ($_POST) {
    $a = explode(',', $_POST['a']);
    $b = explode(',', $_POST['b']);

    $hasil = array_map(function($x, $y) {
        return $x + $y;
    }, $a, $b);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Array Map</title>
    <style>
        <?php include 'style.css'; ?>
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Array Map</h2>
        <form method="post">
            <input type="text" name="a" placeholder="Angka array 1 (contoh: 1,2,3)" required>
            <input type="text" name="b" placeholder="Angka array 2 (contoh: 4,5,6)" required>
            <button type="submit">Hitung Penjumlahan</button>
        </form>
        <?php
        if (isset($hasil)) {
            echo "<h3>Hasil: " . implode(', ', $hasil) . "</h3>";
        }
        ?>
    </div>
</body>
</html>
