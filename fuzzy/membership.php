<?php
// mengubah angka mentah menjadi nilai derajat keanggotaan (0 - 1)

// 1. KRITERIA PENDAPATAN
// kategori: rendah, sedang, tinggi
// batas: 1.500.000 - 3.500.000 - 5.500.000
function fuzzifikasiPendapatan($pendapatan) {
    $derajat_pendapatan = [
        'Rendah' => 0,
        'Sedang' => 0,
        'Tinggi' => 0
    ];

    // kategori RENDAH (tinggi jika <= 1.5jt, lalu kurva turun sampai 3.5jt)
    if ($pendapatan <= 1500000) {
        $derajat_pendapatan['Rendah'] = 1;
    } elseif ($pendapatan > 1500000 && $pendapatan < 3500000) {
        $derajat_pendapatan['Rendah'] = (3500000 - $pendapatan) / (3500000 - 1500000);
    } else {
        $derajat_pendapatan['Rendah'] = 0;
    }

    // kategori SEDANG (kurva naik 1.5jt - 3.5jt, lalu turun sampai 5.5jt)
    if ($pendapatan > 1500000 && $pendapatan < 3500000) {
        $derajat_pendapatan['Sedang'] = ($pendapatan - 1500000) / (3500000 - 1500000);
    } elseif ($pendapatan == 3500000) {
        $derajat_pendapatan['Sedang'] = 1;
    } elseif ($pendapatan > 3500000 && $pendapatan < 5500000) {
        $derajat_pendapatan['Sedang'] = (5500000 - $pendapatan) / (5500000 - 3500000);
    } else {
        $derajat_pendapatan['Sedang'] = 0;
    }

    // kategori TINGGI (kurva naik mulai dari 3.5jt, kurva tertinggi >= 5.5jt)
    if ($pendapatan <= 3500000) {
        $derajat_pendapatan['Tinggi'] = 0;
    } elseif ($pendapatan > 3500000 && $pendapatan < 5500000) {
        $derajat_pendapatan['Tinggi'] = ($pendapatan - 3500000) / (5500000 - 3500000);
    } else {
        $derajat_pendapatan['Tinggi'] = 1;
    }

    return $derajat_pendapatan;
}

// 2. KRITERIA TANGGUNGAN
// kategori: sedikit, sedang, banyak
// batas: 2 - 4 - 6
function fuzzifikasiTanggungan($tanggungan) {
    $derajat_tanggungan = [
        'Sedikit' => 0,
        'Sedang'  => 0,
        'Banyak'  => 0
    ];

    // kategori SEDIKIT (kurva tinggi <= 2 orang, kurva turun semakin dekat ke 4 orang)
    if ($tanggungan <= 2) {
        $derajat_tanggungan['Sedikit'] = 1;
    } elseif ($tanggungan > 2 && $tanggungan < 4) {
        $derajat_tanggungan['Sedikit'] = (4 - $tanggungan) / (4 - 2);
    } else {
        $derajat_tanggungan['Sedikit'] = 0;
    }

    // kategori SEDANG (kurva naik 2 - 4, puncak di 4, turun 4 - 6)
    if ($tanggungan > 2 && $tanggungan < 4) {
        $derajat_tanggungan['Sedang'] = ($tanggungan - 2) / (4 - 2);
    } elseif ($tanggungan == 4) {
        $derajat_tanggungan['Sedang'] = 1;
    } elseif ($tanggungan > 4 && $tanggungan < 6) {
        $derajat_tanggungan['Sedang'] = (6 - $tanggungan) / (6 - 4);
    } else {
        $derajat_tanggungan['Sedang'] = 0;
    }

    // kategori BANYAK (kurva naik mulai dari 4 orang, paling tinggi pas >= 6 orang)
    if ($tanggungan <= 4) {
        $derajat_tanggungan['Banyak'] = 0;
    } elseif ($tanggungan > 4 && $tanggungan < 6) {
        $derajat_tanggungan['Banyak'] = ($tanggungan - 4) / (6 - 4);
    } else {
        $derajat_tanggungan['Banyak'] = 1;
    }

    return $derajat_tanggungan;
}

// 3. KRITERIA KONDISI RUMAH (Skor Komposit: 30 - 100)
// kategori: buruk, sedang, baik
// batas: 40 - 65 - 90

function fuzzifikasiRumah($skor_rumah) {
    $derajat_rumah = [
        'Buruk'  => 0,
        'Sedang' => 0,
        'Baik'   => 0
    ];

    // kategori BURUK (kurva tertinggi <= 40, kurva menurun sampai 65)
    if ($skor_rumah <= 40) {
        $derajat_rumah['Buruk'] = 1;
    } elseif ($skor_rumah > 40 && $skor_rumah < 65) {
        $derajat_rumah['Buruk'] = (65 - $skor_rumah) / (65 - 40);
    } else {
        $derajat_rumah['Buruk'] = 0;
    }

    // kategori SEDANG (kurva naik 40 - 65, puncak di 65, turun 65 - 90)
    if ($skor_rumah > 40 && $skor_rumah < 65) {
        $derajat_rumah['Sedang'] = ($skor_rumah - 40) / (65 - 40);
    } elseif ($skor_rumah == 65) {
        $derajat_rumah['Sedang'] = 1;
    } elseif ($skor_rumah > 65 && $skor_rumah < 90) {
        $derajat_rumah['Sedang'] = (90 - $skor_rumah) / (90 - 65);
    } else {
        $derajat_rumah['Sedang'] = 0;
    }

    // kategori BAIK (kurva naik mulai dari 65, paling tinggi jika >= 90)
    if ($skor_rumah <= 65) {
        $derajat_rumah['Baik'] = 0;
    } elseif ($skor_rumah > 65 && $skor_rumah < 90) {
        $derajat_rumah['Baik'] = ($skor_rumah - 65) / (90 - 65);
    } else {
        $derajat_rumah['Baik'] = 1;
    }

    return $derajat_rumah;
}

// 4. KRITERIA PEKERJAAN (skor Kategori: 15 - 85)
function fuzzifikasiPekerjaan($skor_pekerjaan) {
    $derajat_pekerjaan = [
        'Tidak Tetap' => 0,
        'Kontrak'     => 0,
        'Tetap'       => 0
    ];

    // Kategori TIDAK TETAP (penuh <= 30, turun sampai 50)
    if ($skor_pekerjaan <= 30) {
        $derajat_pekerjaan['Tidak Tetap'] = 1;
    } elseif ($skor_pekerjaan > 30 && $skor_pekerjaan < 50) {
        $derajat_pekerjaan['Tidak Tetap'] = (50 - $skor_pekerjaan) / (50 - 30);
    } else {
        $derajat_pekerjaan['Tidak Tetap'] = 0;
    }

    // Kategori KONTRAK (naik 30 - 50, puncak di 50, turun 50 - 70)
    if ($skor_pekerjaan > 30 && $skor_pekerjaan <= 50) {
        $derajat_pekerjaan['Kontrak'] = ($skor_pekerjaan - 30) / (50 - 30);
    } elseif ($skor_pekerjaan > 50 && $skor_pekerjaan < 70) {
        $derajat_pekerjaan['Kontrak'] = (70 - $skor_pekerjaan) / (70 - 50);
    } else {
        $derajat_pekerjaan['Kontrak'] = 0;
    }

    // Kategori TETAP (naik mulai 50, penuh >= 70)
    if ($skor_pekerjaan <= 50) {
        $derajat_pekerjaan['Tetap'] = 0;
    } elseif ($skor_pekerjaan > 50 && $skor_pekerjaan < 70) {
        $derajat_pekerjaan['Tetap'] = ($skor_pekerjaan - 50) / (70 - 50);
    } else {
        $derajat_pekerjaan['Tetap'] = 1;
    }

    return $derajat_pekerjaan;
}

// 5. VARIABEL OUTPUT: KELAYAKAN (semesta 0 - 100)
// kategori: Tidak Layak [0, 0, 20, 45], Dipertimbangkan [25, 50, 75], Layak [55, 80, 100, 100]
function keanggotaanOutput($z) {
    $derajat_output = [
        'Tidak Layak'     => 0,
        'Dipertimbangkan' => 0,
        'Layak'           => 0
    ];

    // kategori TIDAK LAYAK (penuh <= 20, turun sampai 45)
    if ($z <= 20) {
        $derajat_output['Tidak Layak'] = 1;
    } elseif ($z > 20 && $z < 45) {
        $derajat_output['Tidak Layak'] = (45 - $z) / (45 - 20);
    } else {
        $derajat_output['Tidak Layak'] = 0;
    }

    // kategori DIPERTIMBANGKAN (naik 25 - 50, puncak di 50, turun 50 - 75)
    if ($z > 25 && $z <= 50) {
        $derajat_output['Dipertimbangkan'] = ($z - 25) / (50 - 25);
    } elseif ($z > 50 && $z < 75) {
        $derajat_output['Dipertimbangkan'] = (75 - $z) / (75 - 50);
    } else {
        $derajat_output['Dipertimbangkan'] = 0;
    }

    // kategori LAYAK (naik mulai 55, penuh >= 80)
    if ($z <= 55) {
        $derajat_output['Layak'] = 0;
    } elseif ($z > 55 && $z < 80) {
        $derajat_output['Layak'] = ($z - 55) / (80 - 55);
    } else {
        $derajat_output['Layak'] = 1;
    }

    return $derajat_output;
}
?>