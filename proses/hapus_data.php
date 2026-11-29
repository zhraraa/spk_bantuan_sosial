<?php

require_once __DIR__ . '/../config/koneksi.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    if ($id > 0) {

        $query = "DELETE FROM input_kriteria WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../views/data_penerima.php?status=sukses_hapus");
            exit;
        } else {
            echo "Gagal menghapus data warga: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    } else {
        header("Location: ../views/data_penerima.php?status=id_tidak_valid");
        exit;
    }

} else {
    header("Location: ../views/data_penerima.php");
    exit;
}
?>