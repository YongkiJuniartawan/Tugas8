<?php
if ($_POST) {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $op = $_POST['op'];

    // Validasi sederhana untuk menghindari error /0
    if ($op == '/' && $b == 0) {
        $hasil = "Tidak bisa dibagi dengan nol!";
    } else {
        $expression = "$a $op $b";
        $hasil = eval("return $expression;");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator EVAL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }
        .container {
            background-color: #fff;
            width: 400px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input, select, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #2ecc71;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #27ae60;
        }
        h3 {
            text-align: center;
            color: green;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator EVAL</h2>
        <form method="post">
            <input type="number" name="a" placeholder="Masukkan angka pertama" required>
            <input type="number" name="b" placeholder="Masukkan angka kedua" required>
            <select name="op" required>
                <option value="+">Tambah (+)</option>
                <option value="-">Kurang (-)</option>
                <option value="*">Kali (*)</option>
                <option value="/">Bagi (/)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>

        <?php
        if (isset($hasil)) {
            echo "<h3>Hasil: $hasil</h3>";
        }
        ?>
    </div>
</body>
</html>
