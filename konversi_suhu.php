<?php
// Function PHP untuk setiap konversi sesuai rumus
function celcius_to_fahrenheit($c) {
    return ($c * 9/5) + 32;
}

function fahrenheit_to_celcius($f) {
    return ($f - 32) * 5/9;
}

function celcius_to_kelvin($c) {
    return $c + 273.15;
}

$hasil_konversi = "";
$pesan_error = "";

// Proses konversi (self-processing form)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suhu = $_POST["suhu"];
    $jenis_konversi = $_POST["jenis_konversi"];

    if ($suhu === "") {
        $pesan_error = "Input suhu tidak boleh kosong!";
    } elseif (!is_numeric($suhu)) {
        $pesan_error = "Input suhu harus berupa angka!";
    } else {
        $suhu = floatval($suhu);
        
        switch ($jenis_konversi) {
            case "c_to_f":
                $hasil = celcius_to_fahrenheit($suhu);
                $hasil_konversi = "$suhu °C &nbsp; = &nbsp; <strong>" . round($hasil, 2) . " °F</strong>";
                break;
            case "f_to_c":
                $hasil = fahrenheit_to_celcius($suhu);
                $hasil_konversi = "$suhu °F &nbsp; = &nbsp; <strong>" . round($hasil, 2) . " °C</strong>";
                break;
            case "c_to_k":
                $hasil = celcius_to_kelvin($suhu);
                $hasil_konversi = "$suhu °C &nbsp; = &nbsp; <strong>" . round($hasil, 2) . " K</strong>";
                break;
            default:
                $pesan_error = "Pilihan konversi tidak valid!";
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Konversi Suhu</title>
    <!-- Import Font Poppins dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Background gradasi modern */
            background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #333;
        }

        .card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 26px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
            font-size: 14px;
        }

        input[type="text"], select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            box-sizing: border-box;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            outline: none;
        }

        input[type="text"]:focus, select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3);
        }

        button:active {
            transform: translateY(0);
        }

        .result-box {
            margin-top: 25px;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            font-size: 18px;
            animation: fadeIn 0.5s ease;
        }

        .result {
            background-color: #ebf8ff;
            color: #2b6cb0;
            border: 1px solid #bee3f8;
        }

        .error {
            background-color: #fff5f5;
            color: #c53030;
            border: 1px solid #fed7d7;
            font-size: 15px;
            font-weight: 500;
        }

        /* Animasi muncul pelan-pelan */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🌡️ Konversi Suhu</h2>
    
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label for="suhu">Masukkan Angka Suhu</label>
            <input type="text" id="suhu" name="suhu" placeholder="Contoh: 30.5" value="<?php echo isset($_POST['suhu']) ? $_POST['suhu'] : ''; ?>" autocomplete="off">
        </div>
        
        <div class="form-group">
            <label for="jenis_konversi">Pilih Metode Konversi</label>
            <select id="jenis_konversi" name="jenis_konversi">
                <option value="c_to_f" <?php if(isset($_POST['jenis_konversi']) && $_POST['jenis_konversi'] == 'c_to_f') echo 'selected'; ?>>Celsius &rarr; Fahrenheit</option>
                <option value="f_to_c" <?php if(isset($_POST['jenis_konversi']) && $_POST['jenis_konversi'] == 'f_to_c') echo 'selected'; ?>>Fahrenheit &rarr; Celsius</option>
                <option value="c_to_k" <?php if(isset($_POST['jenis_konversi']) && $_POST['jenis_konversi'] == 'c_to_k') echo 'selected'; ?>>Celsius &rarr; Kelvin</option>
            </select>
        </div>
        
        <button type="submit">Hitung Konversi</button>
    </form>

    <?php
    if ($pesan_error != "") {
        echo "<div class='result-box error'>$pesan_error</div>";
    } elseif ($hasil_konversi != "") {
        echo "<div class='result-box result'>$hasil_konversi</div>";
    }
    ?>
</div>

</body>
</html>