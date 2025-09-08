<?php
if ($_POST) {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $op = $_POST['op'];

    if ($op == '+') {
        $hasil = $a + $b;
    } elseif ($op == '-') {
        $hasil = $a - $b;
    } elseif ($op == '*') {
        $hasil = $a * $b;
    } elseif ($op == '/') {
        $hasil = $b != 0 ? $a / $b : "Tidak bisa bagi nol!";
    } else {
        $hasil = "Operator tidak dikenal";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator IF ELSE</title>
    <style>
        <?php include 'style.css'; ?>
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator IF ELSE</h2>
        <form method="post">
            <input type="number" name="a" placeholder="Angka pertama" required>
            <input type="number" name="b" placeholder="Angka kedua" required>
            <select name="op">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
            </select>
            <button type="submit">Hitung</button>
        </form>
        <?php if (isset($hasil)) echo "<h3>Hasil: $hasil</h3>"; ?>
    </div>
</body>
</html>
