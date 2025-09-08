<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Array Map</title>
    <style>
        body { font-family: Arial; background: #fdfdfd; padding: 20px; }
        .container { background: white; padding: 20px; width: 500px; margin: auto; border-radius: 8px; box-shadow: 0 0 10px #aaa; }
        input, button { width: 100%; margin: 8px 0; padding: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator Array Map</h2>
        <form method="post">
            <input type="text" name="a" placeholder="Masukkan array angka 1 (pisahkan dengan koma)" required>
            <input type="text" name="b" placeholder="Masukkan array angka 2 (pisahkan dengan koma)" required>
            <button type="submit">Hitung Penjumlahan</button>
        </form>

        <?php
        if ($_POST) {
            $a = explode(',', $_POST['a']);
            $b = explode(',', $_POST['b']);

            $hasil = array_map(function($x, $y) {
                return $x + $y;
            }, $a, $b);

            echo "<h3>Hasil: [" . implode(', ', $hasil) . "]</h3>";
        }
        ?>
    </div>
</body>
</html>
