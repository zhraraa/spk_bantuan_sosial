<?php
require_once __DIR__ . '/../config/koneksi.php';

// FUNGSI BANTU
function escRanking($value) {
    return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
}

function labelPekerjaanRanking($skor) {
    $daftarPekerjaan = [
        15 => 'Tidak bekerja / pengangguran',
        30 => 'Buruh harian lepas / serabutan',
        40 => 'Pedagang kecil / ojol / pekerja informal',
        50 => 'Karyawan kontrak / honorer',
        60 => 'Wiraswasta / karyawan swasta',
        85 => 'PNS / TNI / Polri / karyawan tetap BUMN'
    ];

    $skor = (int) $skor;
    return $daftarPekerjaan[$skor] ?? 'Skor pekerjaan ' . $skor;
}

function warnaKategoriRanking($kategori) {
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

// MENGAMBIL HASIL PENILAIAN TERBARU SETIAP CALON
$sqlRanking = "
    SELECT
        h.id AS id_hasil,
        h.id_calon,
        h.nama_calon,
        h.skor_akhir,
        h.kategori,
        h.metode_centroid,
        h.agregasi_json,
        h.detail_json,
        h.created_at,
        i.pendapatan,
        i.tanggungan,
        i.dinding,
        i.lantai,
        i.atap,
        i.total_kelayakan_rumah,
        i.bekerja
    FROM hasil_penilaian h
    INNER JOIN (
        SELECT id_calon, MAX(id) AS id_terbaru
        FROM hasil_penilaian
        GROUP BY id_calon
    ) terbaru ON h.id = terbaru.id_terbaru
    LEFT JOIN input_kriteria i ON h.id_calon = i.id
    ORDER BY
        (h.skor_akhir IS NULL) ASC,
        h.skor_akhir DESC,
        h.id ASC
";

$queryRanking = mysqli_query($conn, $sqlRanking);
$dataRanking = [];
$pesanError = '';

if (!$queryRanking) {
    error_log('Gagal mengambil ranking: ' . mysqli_error($conn));
    $pesanError = 'Data ranking gagal dimuat. Periksa koneksi dan struktur database.';
} else {
    while ($row = mysqli_fetch_assoc($queryRanking)) {
        // Mengambil detail JSON.
        $detail = json_decode($row['detail_json'] ?? '', true);
        if (!is_array($detail)) {
            $detail = [];
        }

        // Mengambil data agregasi.
        $agregasi = json_decode($row['agregasi_json'] ?? '', true);
        if (!is_array($agregasi)) {
            $agregasi = $detail['agregasi'] ?? [];
        }

        // Mendukung format detail lama maupun baru.
        $aturanAktif = [];
        if (isset($detail['aturan_aktif']) && is_array($detail['aturan_aktif'])) {
            $aturanAktif = $detail['aturan_aktif'];
        } elseif (!empty($detail) && isset($detail[0]) && is_array($detail[0])) {
            $aturanAktif = $detail;
        }

        $derajat = $detail['derajat_keanggotaan'] ?? [];
        $input = $detail['input'] ?? [];

        // Menghitung skor kondisi rumah dari database.
        $skorRumah = (int) ($row['total_kelayakan_rumah'] ?? 0);
        if ($skorRumah === 0) {
            $skorRumah = (int) ($row['dinding'] ?? 0)
                       + (int) ($row['lantai'] ?? 0)
                       + (int) ($row['atap'] ?? 0);
        }

        $row['skor_rumah'] = $skorRumah;
        $row['detail'] = $detail;
        $row['input_detail'] = $input;
        $row['derajat_detail'] = $derajat;
        $row['aturan_aktif'] = $aturanAktif;
        $row['agregasi'] = $agregasi;

        $dataRanking[] = $row;
    }
}

// MENGHITUNG STATISTIK
$totalDinilai = count($dataRanking);
$totalLayak = 0;
$totalDipertimbangkan = 0;
$totalTidakLayak = 0;
$totalBelumDinilai = 0;

foreach ($dataRanking as $row) {
    switch ($row['kategori']) {
        case 'Layak':
            $totalLayak++;
            break;
        case 'Dipertimbangkan':
            $totalDipertimbangkan++;
            break;
        case 'Tidak Layak':
            $totalTidakLayak++;
            break;
        default:
            $totalBelumDinilai++;
            break;
    }
}

// LABEL VARIABEL
$namaVariabel = [
    'pendapatan' => 'Pendapatan',
    'tanggungan' => 'Jumlah Tanggungan',
    'rumah' => 'Kondisi Rumah',
    'pekerjaan' => 'Status Pekerjaan'
];

$labelOutput = ['Layak', 'Dipertimbangkan', 'Tidak Layak'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Ranking - SPK Bansos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FAFC;
        }

        .detail-content {
            animation: muncul 0.2s ease-in-out;
        }

        @keyframes muncul {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="text-slate-800 antialiased">
    <?php require_once __DIR__ . '/navbar.php'; ?>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- HEADER -->
        <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">
                        Sistem Pendukung Keputusan
                    </p>
                    <h1 class="text-2xl font-bold text-slate-900 mt-2">
                        Hasil Ranking Calon Penerima Bansos
                    </h1>
                    <p class="text-sm text-slate-500 mt-2">
                        Daftar hasil penilaian berdasarkan skor akhir Fuzzy Mamdani.
                    </p>
                </div>
                <a href="dashboard.php" class="inline-flex justify-center items-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-sm font-semibold text-slate-700 transition">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </section>

        <!-- PESAN ERROR -->
        <?php if ($pesanError): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl px-5 py-4 text-sm">
                <?= escRanking($pesanError) ?>
            </div>
        <?php endif; ?>

        <!-- STATISTIK -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-slate-500">Total Calon Dinilai</p>
                <p class="text-3xl font-bold text-slate-900 mt-3"><?= $totalDinilai ?></p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-emerald-700">Layak</p>
                <p class="text-3xl font-bold text-emerald-700 mt-3"><?= $totalLayak ?></p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-amber-700">Dipertimbangkan</p>
                <p class="text-3xl font-bold text-amber-600 mt-3"><?= $totalDipertimbangkan ?></p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-bold uppercase text-rose-700">Tidak Layak</p>
                <p class="text-3xl font-bold text-rose-600 mt-3"><?= $totalTidakLayak ?></p>
            </div>
        </section>

        <!-- TABEL RANKING -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Daftar Peringkat Prioritas</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Setiap calon ditampilkan satu kali berdasarkan hasil penilaian terbaru.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 font-bold border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-4">Peringkat</th>
                            <th class="px-5 py-4">Nama Calon</th>
                            <th class="px-5 py-4">Pendapatan</th>
                            <th class="px-5 py-4">Tanggungan</th>
                            <th class="px-5 py-4">Skor Akhir</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Detail</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if (empty($dataRanking)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-14 px-5">
                                    <p class="font-semibold text-slate-600">Belum ada hasil penilaian.</p>
                                    <p class="text-sm text-slate-400 mt-2">
                                        Silakan lakukan proses perhitungan melalui dashboard.
                                    </p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php
                            $peringkat = 1;
                            foreach ($dataRanking as $row):
                                $skor = $row['skor_akhir'];
                                $sudahDinilai = $skor !== null;
                                $nomorPeringkat = $sudahDinilai ? $peringkat++ : '-';

                                $inputDetail = $row['input_detail'];
                                $derajatDetail = $row['derajat_detail'];
                                $aturanAktif = $row['aturan_aktif'];
                                $agregasi = $row['agregasi'];

                                $metode = $row['metode_centroid'];
                                $namaMetode = ($metode === 'kurva_mamdani')
                                    ? 'Centroid Geometris'
                                    : 'Titik Tengah Berbobot';

                                $waktu = !empty($row['created_at'])
                                    ? date('d-m-Y H:i:s', strtotime($row['created_at']))
                                    : '-';

                                $pendapatan = $row['pendapatan'] ?? $inputDetail['pendapatan'] ?? 0;
                                $tanggungan = $row['tanggungan'] ?? $inputDetail['tanggungan'] ?? 0;
                                $skorPekerjaan = $row['bekerja'] ?? $inputDetail['skor_pekerjaan'] ?? 0;
                                $skorRumah = $row['skor_rumah'];
                                $badgeKategori = warnaKategoriRanking($row['kategori']);
                            ?>

                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-5 py-4 font-bold text-slate-500">
                                        <?= escRanking($nomorPeringkat) ?>
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-900">
                                            <?= escRanking($row['nama_calon']) ?>
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            ID Calon: <?= (int) $row['id_calon'] ?>
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        Rp <?= number_format((float) $pendapatan, 0, ',', '.') ?>
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        <?= escRanking($tanggungan) ?> orang
                                    </td>

                                    <td class="px-5 py-4 font-bold text-slate-900">
                                        <?= $sudahDinilai
                                            ? number_format((float) $skor, 2, ',', '.')
                                            : '-' ?>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex px-3 py-1 rounded-full border text-xs font-semibold <?= escRanking($badgeKategori) ?>">
                                            <?= escRanking($row['kategori']) ?>
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <button type="button"
                                            onclick="toggleDetail('detail-<?= (int) $row['id_hasil'] ?>', this)"
                                            class="px-3 py-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold transition">
                                            Lihat Detail ↓
                                        </button>
                                    </td>
                                </tr>

                                <!-- DETAIL PERHITUNGAN -->
                                <tr id="detail-<?= (int) $row['id_hasil'] ?>" class="hidden">
                                    <td colspan="7" class="bg-slate-50 p-5">
                                        <div class="detail-content space-y-5">

                                            <!-- 1. DATA INPUT -->
                                            <div class="bg-white border border-slate-200 rounded-xl p-5">
                                                <h3 class="font-bold text-slate-900 mb-4">
                                                    1. Data Masukan Calon Penerima
                                                </h3>

                                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                                    <div class="bg-slate-50 rounded-lg p-4">
                                                        <p class="text-xs text-slate-500">Pendapatan</p>
                                                        <p class="font-bold mt-2">
                                                            Rp <?= number_format((float) $pendapatan, 0, ',', '.') ?>
                                                        </p>
                                                    </div>

                                                    <div class="bg-slate-50 rounded-lg p-4">
                                                        <p class="text-xs text-slate-500">Jumlah Tanggungan</p>
                                                        <p class="font-bold mt-2"><?= escRanking($tanggungan) ?> orang</p>
                                                    </div>

                                                    <div class="bg-slate-50 rounded-lg p-4">
                                                        <p class="text-xs text-slate-500">Kondisi Fisik Rumah</p>
                                                        <p class="font-bold mt-2"><?= $skorRumah ?> poin</p>
                                                        <p class="text-xs text-slate-400 mt-1">
                                                            Dinding: <?= escRanking($row['dinding']) ?> |
                                                            Lantai: <?= escRanking($row['lantai']) ?> |
                                                            Atap: <?= escRanking($row['atap']) ?>
                                                        </p>
                                                    </div>

                                                    <div class="bg-slate-50 rounded-lg p-4">
                                                        <p class="text-xs text-slate-500">Status Pekerjaan</p>
                                                        <p class="font-semibold mt-2 text-sm">
                                                            <?= escRanking(labelPekerjaanRanking($skorPekerjaan)) ?>
                                                        </p>
                                                        <p class="text-xs text-slate-400 mt-1">
                                                            Skor: <?= escRanking($skorPekerjaan) ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- 2. FUZZIFIKASI -->
                                            <div class="bg-white border border-slate-200 rounded-xl p-5">
                                                <h3 class="font-bold text-slate-900 mb-4">2. Hasil Fuzzifikasi</h3>

                                                <?php if (!empty($derajatDetail)): ?>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                        <?php foreach ($derajatDetail as $variabel => $himpunan): ?>
                                                            <div class="border border-slate-200 rounded-lg p-4">
                                                                <h4 class="font-semibold text-sm text-slate-700 mb-3">
                                                                    <?= escRanking($namaVariabel[$variabel] ?? ucfirst($variabel)) ?>
                                                                </h4>

                                                                <?php if (is_array($himpunan)): ?>
                                                                    <?php foreach ($himpunan as $label => $nilai): ?>
                                                                        <div class="flex justify-between py-1.5 text-sm">
                                                                            <span class="text-slate-500">
                                                                                <?= escRanking($label) ?>
                                                                            </span>
                                                                            <span class="font-bold text-slate-800">
                                                                                <?= number_format((float) $nilai, 4, ',', '.') ?>
                                                                            </span>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <p class="text-sm text-slate-400">
                                                        Detail derajat keanggotaan tidak tersedia pada data penilaian ini.
                                                    </p>
                                                <?php endif; ?>
                                            </div>

                                            <!-- 3. ATURAN AKTIF -->
                                            <div class="bg-white border border-slate-200 rounded-xl p-5">
                                                <div class="flex justify-between items-center mb-4">
                                                    <h3 class="font-bold text-slate-900">
                                                        3. Aturan IF-THEN yang Aktif
                                                    </h3>
                                                    <span class="text-xs bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full">
                                                        <?= count($aturanAktif) ?> aturan aktif
                                                    </span>
                                                </div>

                                                <?php if (!empty($aturanAktif)): ?>
                                                    <div class="overflow-x-auto">
                                                        <table class="w-full text-left text-sm">
                                                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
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
                                                                        <td class="px-3 py-3 font-bold">
                                                                            <?= escRanking($aturan['kode'] ?? '-') ?>
                                                                        </td>
                                                                        <td class="px-3 py-3 text-slate-600">
                                                                            <?= escRanking(implode(' AND ', $bagianKondisi)) ?>
                                                                        </td>
                                                                        <td class="px-3 py-3">
                                                                            <?= escRanking($aturan['keputusan'] ?? '-') ?>
                                                                        </td>
                                                                        <td class="px-3 py-3 font-bold text-emerald-700">
                                                                            <?= number_format((float) ($aturan['kekuatan'] ?? 0), 4, ',', '.') ?>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                <?php else: ?>
                                                    <p class="text-sm text-slate-400">
                                                        Detail aturan aktif tidak tersedia.
                                                    </p>
                                                <?php endif; ?>
                                            </div>

                                            <!-- 4. AGREGASI -->
                                            <div class="bg-white border border-slate-200 rounded-xl p-5">
                                                <h3 class="font-bold text-slate-900 mb-4">4. Hasil Agregasi</h3>
                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                                    <?php foreach ($labelOutput as $label): ?>
                                                        <div class="bg-slate-50 rounded-lg p-4">
                                                            <p class="text-sm text-slate-500">
                                                                <?= escRanking($label) ?>
                                                            </p>
                                                            <p class="text-xl font-bold text-slate-900 mt-2">
                                                                <?= number_format((float) ($agregasi[$label] ?? 0), 4, ',', '.') ?>
                                                            </p>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>

                                            <!-- 5. DEFUZZIFIKASI -->
                                            <div class="bg-white border border-slate-200 rounded-xl p-5">
                                                <h3 class="font-bold text-slate-900 mb-4">
                                                    5. Hasil Defuzzifikasi dan Keputusan
                                                </h3>

                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                                    <div class="bg-slate-50 rounded-lg p-4">
                                                        <p class="text-xs text-slate-500">Metode</p>
                                                        <p class="font-bold mt-2">
                                                            <?= escRanking($namaMetode) ?>
                                                        </p>
                                                    </div>

                                                    <div class="bg-slate-50 rounded-lg p-4">
                                                        <p class="text-xs text-slate-500">Skor Akhir</p>
                                                        <p class="text-2xl font-bold text-emerald-700 mt-2">
                                                            <?= $sudahDinilai
                                                                ? number_format((float) $skor, 2, ',', '.')
                                                                : 'Belum dinilai' ?>
                                                        </p>
                                                    </div>

                                                    <div class="bg-slate-50 rounded-lg p-4">
                                                        <p class="text-xs text-slate-500">Kategori Kelayakan</p>
                                                        <p class="font-bold mt-2">
                                                            <?= escRanking($row['kategori']) ?>
                                                        </p>
                                                    </div>
                                                </div>

                                                <p class="text-xs text-slate-400 mt-4">
                                                    Waktu penilaian: <?= escRanking($waktu) ?>
                                                </p>
                                            </div>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        function toggleDetail(id, tombol) {
            const bagian = document.getElementById(id);
            if (!bagian) return;

            const tersembunyi = bagian.classList.contains('hidden');

            if (tersembunyi) {
                bagian.classList.remove('hidden');
                tombol.textContent = 'Tutup Detail ↑';
            } else {
                bagian.classList.add('hidden');
                tombol.textContent = 'Lihat Detail ↓';
            }
        }
    </script>
</body>
</html>
