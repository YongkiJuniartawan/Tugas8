<?php
function kalkulator($a, $b, $op) {
    switch ($op) {
        case '+': return $a + $b;
        case '-': return $a - $b;
        case '*': return $a * $b;
        case '/': return $b != 0 ? $a / $b : "Tidak bisa bagi nol!";
        default: return "Operator tidak dikenali";
    }
}

if ($_POST) {
    $hasil = kalkulator($_POST['a'], $_POST['b'], $_POST['op']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Function</title>
    <style>
        <?php include 'style.css'; ?>
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Function</h2>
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