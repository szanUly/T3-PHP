<?php
class Mahasiswa {
    public $nama;
    public $nim;
    public $nilai_uts;
    public $nilai_uas;

    public function __construct($nama, $nim, $nilai_uts, $nilai_uas) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->nilai_uts = $nilai_uts;
        $this->nilai_uas = $nilai_uas;
    }

    public function hitungNilaiAkhir() {
        return ($this->nilai_uts * 0.40) + ($this->nilai_uas * 0.60);
    }
}
function tentukanGrade($nilai_akhir) {
    if ($nilai_akhir >= 80) {
        return 'A';
    } elseif ($nilai_akhir >= 70) {
        return 'B';
    } elseif ($nilai_akhir >= 60) {
        return 'C';
    } elseif ($nilai_akhir >= 50) {
        return 'D';
    } else {
        return 'E';
    }
}

$data_mahasiswa = [
    new Mahasiswa("Ulya", "2400096", 80, 90),
    new Mahasiswa("Edward", "2400001", 99, 100),
    new Mahasiswa("Ace", "2400002", 78, 60),
    new Mahasiswa("Anya", "2400003", 45, 50),
    new Mahasiswa("Dazai", "2400004", 92, 98)
];

$total_nilai_kelas = 0;
$jumlah_mahasiswa = count($data_mahasiswa);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Nilai Mahasiswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 900px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #e9ecef;
        }
        th {
            background-color: #667eea;
            color: white;
            font-weight: 600;
        }
        tr:hover {
            background-color: #f1f3f5;
        }
        .row-danger {
            background-color: #fff3cd !important;
            color: #856404;
        }
        .row-danger:hover {
            background-color: #ffe8a1 !important;
        }
        .grade-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
            color: white;
        }
        .grade-A { background-color: #28a745; }
        .grade-B { background-color: #17a2b8; }
        .grade-C { background-color: #ffc107; color: #212529; }
        .grade-D { background-color: #fd7e14; }
        .grade-E { background-color: #dc3545; }
        
        .rata-rata-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📊 Data Nilai Mahasiswa</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Nilai UTS</th>
                <th>Nilai UAS</th>
                <th>Nilai Akhir</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($data_mahasiswa as $mhs) {
                $nilai_akhir = $mhs->hitungNilaiAkhir();
                $grade = tentukanGrade($nilai_akhir);
                
                $total_nilai_kelas += $nilai_akhir;

                $row_class = ($nilai_akhir < 60) ? 'row-danger' : '';

                echo "<tr class='{$row_class}'>";
                echo "<td>{$no}</td>";
                echo "<td style='text-align: left;'>{$mhs->nama}</td>";
                echo "<td>{$mhs->nim}</td>";
                echo "<td>{$mhs->nilai_uts}</td>";
                echo "<td>{$mhs->nilai_uas}</td>";
                echo "<td><strong>" . round($nilai_akhir, 2) . "</strong></td>";
                echo "<td><span class='grade-badge grade-{$grade}'>{$grade}</span></td>";
                echo "</tr>";

                $no++;
            }
            ?>
        </tbody>
    </table>

    <?php
    $rata_rata_kelas = $total_nilai_kelas / $jumlah_mahasiswa;
    ?>
    
    <div class="rata-rata-box">
        📈 Rata-Rata Nilai Kelas: <?php echo round($rata_rata_kelas, 2); ?>
    </div>
</div>

</body>
</html>