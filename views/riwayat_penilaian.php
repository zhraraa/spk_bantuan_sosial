<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../fuzzy/hasil_penilaian.php';

// FUNGSI BANTU
function escapeRiwayat($value) {
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function rupiahRiwayat($nilai) {
    return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
}

function warnaKategoriRiwayat($kategori) {
    switch ($kategori) {
        case 'Layak':
            return 'bg-emerald-50 text-emerald-700 border-emerald-200';
        case 'Dipertimbangkan':
            return 'bg-amber-50 text-amber-700 border-amber-200';
        case 'Tidak Layak':
            return 'bg-rose-50 text-rose-700 border-rose-200';
        default:
            return 'bg-slate-100 text-slate-600 border-slate-200';
    }
}

function namaMetodeRiwayat($metode) {
    switch ($metode) {
        case 'titik_tengah':
            return 'Titik Tengah Berbobot';
        case 'kurva_mamdani':
            return 'Centroid Luas Kurva';
        default:
            return $metode;
    }
}

// PENGAMBILAN DATA RIWAYAT
$riwayat = [];
$detail = null;
$pesanError = '';

try {
    if (isset($_GET['detail'])) {
        $idRiwayat = filter_var($_GET['detail'], FILTER_VALIDATE_INT);

        if (!$idRiwayat || $idRiwayat <= 0) {
            throw new InvalidArgumentException('ID riwayat tidak valid.');
        }

        $detail = ambilDetailRiwayatPenilaian($conn, $idRiwayat);

        if (!$detail) {
            $pesanError = 'Data riwayat tidak ditemukan.';
        }
    } else {
        $riwayat = ambilRiwayatHasilPenilaian($conn);
    }
} catch (Throwable $e) {
    error_log('Kesalahan riwayat penilaian: ' . $e->getMessage());
    $pesanError = 'Terjadi kesalahan saat mengambil data riwayat.';
}

// MENYIAPKAN DETAIL JSON
$dataDetail = [];
$inputDetail = [];
$derajatDetail = [];
$aturanAktif = [];
$agregasiDetail = [];

if ($detail) {
    $dataDetail = is_array($detail['detail_json'] ?? null) ? $detail['detail_json'] : [];
    $inputDetail = $dataDetail['input'] ?? [];
    $derajatDetail = $dataDetail['derajat_keanggotaan'] ?? [];
    $aturanAktif = $dataDetail['aturan_aktif'] ?? [];
    $agregasiDetail = is_array($detail['agregasi_json'] ?? null)
        ? $detail['agregasi_json']
        : ($dataDetail['agregasi'] ?? []);

    // Mendukung format riwayat lama.
    if (empty($aturanAktif) && isset($dataDetail[0]['kode'])) {
        $aturanAktif = $dataDetail;
    }
}

// LABEL VARIABEL
$namaVariabel = [
    'pendapatan' => 'Pendapatan',
    'tanggungan' => 'Jumlah Tanggungan',
    'rumah' => 'Kondisi Fisik Rumah',
    'pekerjaan' => 'Status Pekerjaan'
];

$labelOutput = ['Layak', 'Dipertimbangkan', 'Tidak Layak'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penilaian - SPK Bansos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
    </style>
</head>

<body class="text-slate-800 antialiased">
<?php require_once __DIR__ . '/navbar.php'; ?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- HEADER -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Sistem Pendukung Keputusan</p>
                <h1 class="text-xl font-bold text-slate-900 mt-1">Riwayat Penilaian Penerima Bansos</h1>
                <p class="text-sm text-slate-500 mt-1">Rekam jejak hasil penilaian calon penerima menggunakan metode Fuzzy Mamdani.</p>
            </div>
            <a href="dashboard.php" class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700">
                ← Kembali ke Dashboard
            </a>
        </div>
    </section>

    <!-- PESAN ERROR -->
    <?php if ($pesanError): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl p-4 text-sm">
            <?= escapeRiwayat($pesanError) ?>
        </div>
    <?php endif; ?>

    <!-- DAFTAR RIWAYAT -->
    <?php if (!$detail && !$pesanError): ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="font-bold text-slate-900">Daftar Riwayat Penilaian</h2>
                <p class="text-xs text-slate-500 mt-1">Setiap proses perhitungan disimpan sebagai satu rekam penilaian.</p>
                <p class="text-sm text-emerald-700 font-semibold mt-3">Total riwayat: <?= count($riwayat) ?> penilaian</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Calon</th>
                            <th class="px-5 py-4">Skor Akhir</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Metode</th>
                            <th class="px-5 py-4">Waktu Penilaian</th>
                            <th class="px-5 py-4">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if (!empty($riwayat)): ?>
                            <?php foreach ($riwayat as $index => $row): ?>
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-5 py-4 font-semibold text-slate-500"><?= $index + 1 ?></td>
                                    <td class="px-5 py-4 font-semibold text-slate-900"><?= escapeRiwayat($row['nama_calon']) ?></td>
                                    <td class="px-5 py-4 font-bold text-slate-900">
                                        <?= $row['skor_akhir'] !== null ? number_format((float) $row['skor_akhir'], 2, ',', '.') : '-' ?>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-block px-3 py-1 rounded-full border text-xs font-semibold <?= warnaKategoriRiwayat($row['kategori']) ?>">
                                            <?= escapeRiwayat($row['kategori']) ?>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600"><?= escapeRiwayat(namaMetodeRiwayat($row['metode_centroid'])) ?></td>
                                    <td class="px-5 py-4 text-slate-500 whitespace-nowrap">
                                        <?= escapeRiwayat(date('d-m-Y H:i:s', strtotime($row['created_at']))) ?>
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="riwayat_penilaian.php?detail=<?= (int) $row['id'] ?>" class="inline-block px-3 py-2 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold">
                                            Lihat Detail →
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="px-5 py-14 text-center text-slate-400">
                                    Belum terdapat riwayat penilaian.
                                    <p class="mt-2 text-xs">Lakukan proses perhitungan melalui dashboard untuk menyimpan hasil penilaian.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    <!-- DETAIL RIWAYAT -->
    <?php elseif ($detail): ?>
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
            <div class="flex justify-between items-center gap-3">
                <h2 class="text-lg font-bold text-slate-900">Detail Riwayat Penilaian</h2>
                <a href="riwayat_penilaian.php" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                    ← Kembali ke Riwayat
                </a>
            </div>

            <!-- IDENTITAS DAN HASIL -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-xs text-slate-500">Nama Calon</p>
                    <p class="font-bold text-slate-900 mt-2"><?= escapeRiwayat($detail['nama_calon']) ?></p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-xs text-slate-500">Skor Akhir</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-2">
                        <?= $detail['skor_akhir'] !== null ? number_format((float) $detail['skor_akhir'], 2, ',', '.') : '-' ?>
                    </p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-xs text-slate-500">Kategori Kelayakan</p>
                    <span class="inline-block mt-2 px-3 py-1 rounded-full border text-xs font-semibold <?= warnaKategoriRiwayat($detail['kategori']) ?>">
                        <?= escapeRiwayat($detail['kategori']) ?>
                    </span>
                </div>
            </div>

            <!-- 1. DATA MASUKAN -->
            <div class="border border-slate-200 rounded-xl p-5">
                <h3 class="font-bold text-slate-900 mb-4">1. Data Masukan Calon Penerima</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs text-slate-500">Pendapatan</p>
                        <p class="font-bold mt-2"><?= rupiahRiwayat($inputDetail['pendapatan'] ?? 0) ?></p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs text-slate-500">Jumlah Tanggungan</p>
                        <p class="font-bold mt-2"><?= (int) ($inputDetail['tanggungan'] ?? 0) ?> orang</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs text-slate-500">Kondisi Fisik Rumah</p>
                        <p class="font-bold mt-2"><?= (int) ($inputDetail['skor_rumah'] ?? 0) ?> poin</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs text-slate-500">Status Pekerjaan</p>
                        <p class="font-bold mt-2"><?= (int) ($inputDetail['skor_pekerjaan'] ?? 0) ?> poin</p>
                    </div>
                </div>
            </div>

            <!-- 2. HASIL FUZZIFIKASI -->
            <div class="border border-slate-200 rounded-xl p-5">
                <h3 class="font-bold text-slate-900 mb-4">2. Hasil Fuzzifikasi</h3>
                <?php if (!empty($derajatDetail)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($derajatDetail as $variabel => $himpunan): ?>
                            <div class="border border-slate-200 rounded-lg p-4">
                                <h4 class="font-semibold text-sm text-slate-800 mb-3">
                                    <?= escapeRiwayat($namaVariabel[$variabel] ?? ucfirst($variabel)) ?>
                                </h4>
                                <?php foreach ($himpunan as $label => $nilai): ?>
                                    <div class="flex justify-between py-2 text-sm border-b border-slate-50">
                                        <span class="text-slate-500"><?= escapeRiwayat($label) ?></span>
                                        <span class="font-bold text-slate-800"><?= number_format((float) $nilai, 4, ',', '.') ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-slate-400">Data fuzzifikasi tidak tersedia pada riwayat ini.</p>
                <?php endif; ?>
            </div>

            <!-- 3. ATURAN AKTIF -->
            <div class="border border-slate-200 rounded-xl p-5">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-slate-900">3. Aturan IF-THEN yang Aktif</h3>
                    <span class="text-xs px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        <?= count($aturanAktif) ?> aturan aktif
                    </span>
                </div>

                <?php if (!empty($aturanAktif)): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                                <tr>
                                    <th class="px-3 py-3">Kode</th>
                                    <th class="px-3 py-3">Kondisi IF</th>
                                    <th class="px-3 py-3">Keputusan THEN</th>
                                    <th class="px-3 py-3">Kekuatan (α)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($aturanAktif as $aturan): ?>
                                    <?php
                                    $kondisi = $aturan['kondisi'] ?? [];
                                    $bagianKondisi = [];
                                    foreach ($kondisi as $key => $nilai) {
                                        $label = $namaVariabel[$key] ?? ucfirst($key);
                                        $bagianKondisi[] = $label . ' = ' . $nilai;
                                    }
                                    ?>
                                    <tr>
                                        <td class="px-3 py-3 font-bold"><?= escapeRiwayat($aturan['kode'] ?? '-') ?></td>
                                        <td class="px-3 py-3 text-slate-600"><?= escapeRiwayat(implode(' AND ', $bagianKondisi)) ?></td>
                                        <td class="px-3 py-3"><?= escapeRiwayat($aturan['keputusan'] ?? '-') ?></td>
                                        <td class="px-3 py-3 font-bold text-emerald-700">
                                            <?= number_format((float) ($aturan['kekuatan'] ?? 0), 4, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-slate-400">Data aturan aktif tidak tersedia pada riwayat ini.</p>
                <?php endif; ?>
            </div>

            <!-- 4. HASIL AGREGASI -->
            <div class="border border-slate-200 rounded-xl p-5">
                <h3 class="font-bold text-slate-900 mb-4">4. Hasil Agregasi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <?php foreach ($labelOutput as $label): ?>
                        <div class="bg-slate-50 rounded-lg p-4">
                            <p class="text-sm text-slate-500"><?= escapeRiwayat($label) ?></p>
                            <p class="text-xl font-bold text-slate-900 mt-2">
                                <?= number_format((float) ($agregasiDetail[$label] ?? 0), 4, ',', '.') ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 5. HASIL DEFUZZIFIKASI -->
            <div class="border border-slate-200 rounded-xl p-5">
                <h3 class="font-bold text-slate-900 mb-4">5. Hasil Defuzzifikasi dan Keputusan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs text-slate-500">Metode Defuzzifikasi</p>
                        <p class="font-bold mt-2"><?= escapeRiwayat(namaMetodeRiwayat($detail['metode_centroid'])) ?></p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs text-slate-500">Skor Akhir</p>
                        <p class="text-2xl font-bold text-emerald-700 mt-2">
                            <?= $detail['skor_akhir'] !== null ? number_format((float) $detail['skor_akhir'], 2, ',', '.') : '-' ?>
                        </p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-4">
                        <p class="text-xs text-slate-500">Kategori Kelayakan</p>
                        <p class="font-bold mt-2"><?= escapeRiwayat($detail['kategori']) ?></p>
                    </div>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <p class="text-xs text-slate-500">Waktu Penilaian</p>
                    <p class="text-sm font-semibold mt-1">
                        <?= escapeRiwayat(date('d-m-Y H:i:s', strtotime($detail['created_at']))) ?>
                    </p>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
