<?php
function kalkulator($a, $b, $op) {
    if ($op == '+') return $a + $b;
    if ($op == '-') return $a - $b;
    if ($op == '*') return $a * $b;
    if ($op == '/') return $a / $b;
    return "Operator tidak valid";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Function</title>
    <style>
        body { font-family: Arial; background: #eef; padding: 20px; }
        .container { background: white; padding: 20px; max-width: 400px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
        input, select, button { width: 100%; margin: 8px 0; padding: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Function</h2>
        <form method="post">
            <input type="number" name="a" placeholder="Angka pertama" required>
            <input type="number" name="b" placeholder="Angka kedua" required>
            <select name="op">
                <option value="+">Tambah (+)</option>
                <option value="-">Kurang (-)</option>
                <option value="*">Kali (*)</option>
                <option value="/">Bagi (/)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>

        <?php
        if ($_POST) {
            $a = $_POST['a'];
            $b = $_POST['b'];
            $op = $_POST['op'];
            echo "<h3>Hasil: " . kalkulator($a, $b, $op) . "</h3>";
        }
        ?>
    </div>
</body>
</html>