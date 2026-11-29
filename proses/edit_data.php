<?php

require_once __DIR__ . '/../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) $_POST['id'];

    $nama_warga = mysqli_real_escape_string($conn, trim($_POST['nama_warga']));
    $pendapatan = (int) $_POST['pendapatan'];
    $tanggungan = (int) $_POST['tanggungan'];

    $skor_dinding = (int) $_POST['dinding'];
    $skor_lantai  = (int) $_POST['lantai'];
    $skor_atap    = (int) $_POST['atap'];

    $total_kelayakan_rumah = $skor_dinding + $skor_lantai + $skor_atap;

    $bekerja = (int) $_POST['bekerja'];

    if ($id > 0 && !empty($nama_warga) && $total_kelayakan_rumah > 0) {

        $query = "UPDATE input_kriteria 
                  SET nama_warga = ?, 
                      pendapatan = ?, 
                      tanggungan = ?, 
                      dinding = ?, 
                      lantai = ?, 
                      atap = ?, 
                      total_kelayakan_rumah = ?, 
                      bekerja = ? 
                  WHERE id = ?";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "siiiiiiii",
            $nama_warga,
            $pendapatan,
            $tanggungan,
            $skor_dinding,
            $skor_lantai,
            $skor_atap,
            $total_kelayakan_rumah,
            $bekerja,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../views/data_penerima.php?status=sukses_edit");
            exit;
        } else {
            echo "Gagal memperbarui data warga: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    } else {
        header("Location: ../views/data_penerima.php?status=gagal_edit");
        exit;
    }

} else {
    header("Location: ../views/data_penerima.php");
    exit;
}
?>