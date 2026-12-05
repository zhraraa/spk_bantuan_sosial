
<?php

$daftar_aturan = [
    // KELOMPOK 1: PENDAPATAN RENDAH (R1 - R27)
    // Tanggungan Banyak
    ['kode' => 'R1',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R2',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R3',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Layak'],

    ['kode' => 'R4',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R5',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R6',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Layak'],

    ['kode' => 'R7',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R8',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R9',  'pendapatan' => 'Rendah', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    // Tanggungan Sedang
    ['kode' => 'R10', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R11', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R12', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Layak'],

    ['kode' => 'R13', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R14', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R15', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    ['kode' => 'R16', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R17', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R18', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    // Tanggungan Sedikit
    ['kode' => 'R19', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R20', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R21', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    ['kode' => 'R22', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R23', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R24', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    ['kode' => 'R25', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R26', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R27', 'pendapatan' => 'Rendah', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],


    // KELOMPOK 2: PENDAPATAN SEDANG (R28 - R54)
    // Tanggungan Banyak
    ['kode' => 'R28', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R29', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R30', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Layak'],

    ['kode' => 'R31', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R32', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R33', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    ['kode' => 'R34', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R35', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R36', 'pendapatan' => 'Sedang', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    // Tanggungan Sedang
    ['kode' => 'R37', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Layak'],
    ['kode' => 'R38', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Layak'],
    ['kode' => 'R39', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    ['kode' => 'R40', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R41', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R42', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    ['kode' => 'R43', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R44', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R45', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    // Tanggungan Sedikit
    ['kode' => 'R46', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R47', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R48', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    ['kode' => 'R49', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R50', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R51', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    ['kode' => 'R52', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R53', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R54', 'pendapatan' => 'Sedang', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],


    // KELOMPOK 3: PENDAPATAN TINGGI (R55 - R81)
    // Tanggungan Banyak
    ['kode' => 'R55', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R56', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R57', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Dipertimbangkan'],

    ['kode' => 'R58', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R59', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R60', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    ['kode' => 'R61', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R62', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R63', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Banyak',  'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    // Tanggungan Sedang
    ['kode' => 'R64', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R65', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Dipertimbangkan'],
    ['kode' => 'R66', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    ['kode' => 'R67', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R68', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R69', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    ['kode' => 'R70', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R71', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R72', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedang',  'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    // Tanggungan Sedikit
    ['kode' => 'R73', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R74', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R75', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Buruk',  'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    ['kode' => 'R76', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R77', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R78', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Sedang', 'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

    ['kode' => 'R79', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Tidak Tetap', 'keputusan' => 'Tidak Layak'],
    ['kode' => 'R80', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Kontrak',     'keputusan' => 'Tidak Layak'],
    ['kode' => 'R81', 'pendapatan' => 'Tinggi', 'tanggungan' => 'Sedikit', 'rumah' => 'Baik',   'pekerjaan' => 'Tetap',       'keputusan' => 'Tidak Layak'],

];

?>
