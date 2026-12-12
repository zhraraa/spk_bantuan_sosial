<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../fuzzy/mamdani.php';
require_once __DIR__ . '/../fuzzy/hasil_penilaian.php';

$pesan = "";
$pesanError = false;

// 1. Fitur Isi Sampel Data Otomatis (Jika Database Kosong)
if (isset($_POST['isi_sampel'])) {
        $samples = [
        ['Slamet Riyadi',   800000, 6, 10, 10, 10,  30, 15],
        ['Siti Aminah',    1200000, 7, 10, 20, 10,  40, 30],
        ['M. Kasim',       1500000, 4, 10, 20, 10,  40, 50],
        ['Budi Santoso',   2500000, 4, 25, 20, 20,  65, 30],
        ['Wagiman',        2000000, 5, 25, 20, 10,  55, 40],
        ['Rahmat Hidayat', 3500000, 4, 25, 20, 20,  65, 50],
        ['Dedi Kurniawan', 4500000, 4, 25, 20, 20,  65, 50],
        ['Agus Salim',     4000000, 4, 40, 20, 20,  80, 60],
        ['Rina Hartati',   3500000, 2, 40, 30, 20,  90, 50],
        ['Hendro Gunawan', 6000000, 1, 40, 30, 30, 100, 85]
    ];

    foreach ($samples as $s) {
        $nama = $s[0];
        $cek = mysqli_query($conn, "SELECT id FROM input_kriteria WHERE nama = '$nama'");
        if (mysqli_num_rows($cek) == 0) {
            mysqli_query($conn, "INSERT INTO input_kriteria (nama, pendapatan, tanggungan, dinding, lantai, atap, total_kelayakan_rumah, bekerja)
                                 VALUES ('$s[0]', $s[1], $s[2], $s[3], $s[4], $s[5], $s[6], $s[7])");
        }
    }
    $pesan = "Data sampel warga berhasil dimasukkan.";
}

// 2. Hitung dan simpan hasil Fuzzy Mamdani
if (isset($_POST['proses_semua'])) {
    try {
        $semua_hasil = prosesFuzzyDenganSkor(
            $conn,
            null,
            'kurva_mamdani'
        );

        $jumlahTersimpan = simpanBatchHasilPenilaian(
            $conn,
            $semua_hasil
        );

        $pesan = "Perhitungan Fuzzy Mamdani berhasil. "
               . $jumlahTersimpan
               . " hasil penilaian berhasil disimpan.";

        $pesanError = false;

    } catch (Throwable $e) {

        error_log(
            'Kesalahan proses penilaian: ' . $e->getMessage()
        );

        $pesan = "Gagal memproses penilaian: " . $e->getMessage();

        $pesanError = true;
    }
}


 // Ambil Statistik
$q_total = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM input_kriteria
");

$total_warga = mysqli_fetch_assoc($q_total)['total'] ?? 0;

// Mengambil hasil penilaian terbaru untuk setiap calon.
// MAX(id) digunakan karena id merupakan AUTO_INCREMENT.
$q_layak = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM hasil_penilaian h
    INNER JOIN (
        SELECT id_calon, MAX(id) AS id_terbaru
        FROM hasil_penilaian
        GROUP BY id_calon
    ) terbaru ON h.id = terbaru.id_terbaru
    WHERE h.kategori = 'Layak'
");

$total_layak = mysqli_fetch_assoc($q_layak)['total'] ?? 0;

$q_cadangan = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM hasil_penilaian h
    INNER JOIN (
        SELECT id_calon, MAX(id) AS id_terbaru
        FROM hasil_penilaian
        GROUP BY id_calon
    ) terbaru ON h.id = terbaru.id_terbaru
    WHERE h.kategori = 'Dipertimbangkan'
");

$total_cadangan = mysqli_fetch_assoc($q_cadangan)['total'] ?? 0;

$q_tidak = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM hasil_penilaian h
    INNER JOIN (
        SELECT id_calon, MAX(id) AS id_terbaru
        FROM hasil_penilaian
        GROUP BY id_calon
    ) terbaru ON h.id = terbaru.id_terbaru
    WHERE h.kategori = 'Tidak Layak'
");

$total_tidak = mysqli_fetch_assoc($q_tidak)['total'] ?? 0;


// Ambil Ranking: hanya hasil penilaian terbaru setiap calon.
$q_ranking = mysqli_query($conn, "
    SELECT
        h.id_calon,
        h.nama_calon,
        h.skor_akhir,
        h.kategori,
        i.pendapatan,
        i.tanggungan
    FROM hasil_penilaian h
    INNER JOIN (
        SELECT id_calon, MAX(id) AS id_terbaru
        FROM hasil_penilaian
        GROUP BY id_calon
    ) terbaru ON h.id = terbaru.id_terbaru
    INNER JOIN input_kriteria i ON h.id_calon = i.id
    ORDER BY h.skor_akhir DESC, h.id ASC
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SPK Bantuan Sosial Fuzzy Mamdani</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <?php require_once __DIR__ . '/../views/navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- Header Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Dashboard Penerima Bansos</h1>
                <p class="text-sm text-slate-500 mt-1">Penilaian kelayakan calon penerima dengan 81 aturan Fuzzy Mamdani dan metode Centroid.</p>
            </div>
            <form method="POST" class="flex flex-wrap items-center gap-3">
                <button type="submit" name="isi_sampel"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition cursor-pointer">
                    Isi Data Sampel
                </button>
                <button type="submit" name="proses_semua"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                    Hitung & Sinkronkan
                </button>
            </form>
        </div>

        <!-- Alert Notifikasi -->
        <?php if ($pesan): ?>
            <div id="alert"
                class="<?= $pesanError
                    ? 'bg-rose-50 border-rose-200 text-rose-800'
                    : 'bg-emerald-50 border-emerald-200 text-emerald-800'
                ?> border px-5 py-3.5 rounded-2xl text-sm font-medium flex items-center justify-between shadow-sm">

                <span><?= htmlspecialchars($pesan) ?></span>

                <button
                    onclick="document.getElementById('alert').style.display='none'"
                    class="font-bold ml-4">
                    ×
                </button>
            </div>
        <?php endif; ?>

        <!-- Kartu Statistik (4 Kolom) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-700"></span>
                    Total Calon
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-3xl font-bold text-slate-900"><?= $total_warga ?></span>
                    <span class="text-sm font-medium text-slate-400">KK</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                    Layak
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-3xl font-bold text-emerald-700"><?= $total_layak ?></span>
                    <span class="text-sm font-medium text-slate-400">KK</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-amber-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    Dipertimbangkan
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-3xl font-bold text-amber-600"><?= $total_cadangan ?></span>
                    <span class="text-sm font-medium text-slate-400">KK</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-rose-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    Tidak Layak
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-3xl font-bold text-rose-600"><?= $total_tidak ?></span>
                    <span class="text-sm font-medium text-slate-400">KK</span>
                </div>
            </div>
        </div>

        <!-- Grid Utama: Grafik Proporsi & Tabel Peringkat -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Card Donut Chart -->
            <?php
                $total_dinilai   = $total_layak + $total_cadangan + $total_tidak;
                $persen_layak    = $total_dinilai > 0 ? round(($total_layak / $total_dinilai) * 100) : 0;
                $persen_cadangan = $total_dinilai > 0 ? round(($total_cadangan / $total_dinilai) * 100) : 0;
                $persen_tidak    = $total_dinilai > 0 ? round(($total_tidak / $total_dinilai) * 100) : 0;
            ?>
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between gap-4">
                <div class="pt-2">
                    <h3 class="text-base font-bold text-slate-900">Proporsi Keputusan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Distribusi status kelayakan hasil evaluasi</p>
                </div>

                <div class="relative h-60 flex items-center justify-center">
                    <canvas id="chartKelayakan"></canvas>
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-2.5 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span> Layak
                        </span>
                        <span class="font-semibold text-slate-900"><?= $total_layak ?> KK <span class="text-xs font-normal text-slate-400">(<?= $persen_layak ?>%)</span></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Dipertimbangkan
                        </span>
                        <span class="font-semibold text-slate-900"><?= $total_cadangan ?> KK <span class="text-xs font-normal text-slate-400">(<?= $persen_cadangan ?>%)</span></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Tidak Layak
                        </span>
                        <span class="font-semibold text-slate-900"><?= $total_tidak ?> KK <span class="text-xs font-normal text-slate-400">(<?= $persen_tidak ?>%)</span></span>
                    </div>
                </div>
            </div>

            <!-- Card Tabel Peringkat Prioritas -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden lg:col-span-2">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Peringkat Prioritas Penerima</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Diurutkan berdasarkan nilai crisp akhir (Centroid) tertinggi</p>
                    </div>
                    <a href="hasil_ranking.php" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-3.5 py-2 rounded-xl transition">
                        Detail Perhitungan →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50/80 border-b border-slate-200/80 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <tr>
                                <th class="py-2 px-5">#</th>
                                <th class="py-2 px-4">Nama Calon</th>
                                <th class="py-2 px-4">Pendapatan</th>
                                <th class="py-2 px-4">Tanggungan</th>
                                <th class="py-2 px-4">Skor Akhir</th>
                                <th class="py-2 px-5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php if (mysqli_num_rows($q_ranking) > 0): ?>
                                <?php $rank = 1; while ($row = mysqli_fetch_assoc($q_ranking)):
                                    if ($row['kategori'] == 'Layak') {
                                        $badgeClass = 'bg-emerald-50 text-emerald-700 border border-emerald-200/80';
                                    } elseif ($row['kategori'] == 'Dipertimbangkan') {
                                        $badgeClass = 'bg-amber-50 text-amber-700 border border-amber-200/80';
                                    } else {
                                        $badgeClass = 'bg-rose-50 text-rose-700 border border-rose-200/80';
                                    }
                                ?>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-2.5 px-5 font-bold text-slate-500"><?= $rank++ ?></td>
                                        <td class="py-2.5 px-4 font-semibold text-slate-900"><?= htmlspecialchars($row['nama_calon']) ?></td>
                                        <td class="py-2.5 px-4 text-slate-600">Rp <?= number_format($row['pendapatan'], 0, ',', '.') ?></td>
                                        <td class="py-2.5 px-4 text-slate-600"><?= $row['tanggungan'] ?> orang</td>
                                        <td class="py-2.5 px-4 font-bold text-slate-900"><?= number_format($row['skor_akhir'], 2) ?></td>
                                        <td class="py-2.5 px-5">
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold <?= $badgeClass ?>">
                                                <?= htmlspecialchars($row['kategori']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-10 px-6 text-center text-sm text-slate-400">
                                        Data penilaian belum tersedia. Klik <strong class="text-slate-600">"Isi Data Sampel"</strong> lalu <strong class="text-emerald-700">"Hitung & Sinkronkan"</strong>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </main>

    <script>
        const ctx = document.getElementById('chartKelayakan').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Layak', 'Dipertimbangkan', 'Tidak Layak'],
                datasets: [{
                    data: [<?= $total_layak ?>, <?= $total_cadangan ?>, <?= $total_tidak ?>],
                    backgroundColor: ['#059669', '#F59E0B', '#F43F5E'],
                    borderWidth: 3,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        const alertBox = document.getElementById('alert');
        if (alertBox) setTimeout(() => alertBox.style.display = 'none', 4000);
    </script>
</body>
</html>