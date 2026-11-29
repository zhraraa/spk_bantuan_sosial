<?php
require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $nama_warga = mysqli_real_escape_string($conn, trim($_POST['nama_warga']));

    $pendapatan = (int) $_POST['pendapatan'];
    $tanggungan = (int) $_POST['tanggungan'];
    
    $skor_dinding = (int) $_POST['dinding'];
    $skor_lantai  = (int) $_POST['lantai'];
    $skor_atap    = (int) $_POST['atap'];

    $total_kelayakan_rumah = $skor_dinding + $skor_lantai + $skor_atap;

    $bekerja = (int) $_POST['bekerja'];

    if (!empty($nama_warga) && $total_kelayakan_rumah > 0) {
        
        $query = "INSERT INTO input_kriteria 
                  (nama_warga, pendapatan, tanggungan, dinding, lantai, atap, total_kelayakan_rumah, bekerja) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt, 
            "siiiiiii", 
            $nama_warga, 
            $pendapatan, 
            $tanggungan, 
            $skor_dinding, 
            $skor_lantai, 
            $skor_atap, 
            $total_kelayakan_rumah, 
            $bekerja
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../views/data_penerima.php?status=sukses_tambah");
            exit;
        } else {
            echo "Gagal menyimpan data ke database: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    } else {
        header("Location: ../views/data_penerima.php?status=data_kosong");
        exit;
    }

} else {
    header("Location: ../views/data_penerima.php");
    exit;
}
?>