<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once '../fuzzy/knowledge_based.php';
require_once __DIR__ . '/../views/navbar.php';


// Mengambil array aturan (menyesuaikan jika nama variabel di knowledge_based.php adalah $rules atau $daftar_aturan)
$list_aturan = $daftar_aturan ?? ($rules ?? []);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basis Pengetahuan & Kurva Fuzzy - SPK Bansos</title>
    <!-- Tailwind CSS & Chart.js CDN -->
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

    <!-- Navbar Sederhana -->
    

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <!-- Header Halaman -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Basis Pengetahuan & Fungsi Keanggotaan Fuzzy</h1>
                <p class="text-sm text-slate-500 mt-1">Visualisasi kurva himpunan fuzzy (4 kriteria input & 1 output) beserta <?= count($list_aturan) ?> basis aturan inferensi Mamdani.</p>
            </div>
            <a href="data_penerima.php" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 text-sm font-semibold transition">
                ← Kembali ke Input Data
            </a>
        </div>

        <!-- BAGIAN 1: VISUALISASI 5 KURVA FUNGSI KEANGGOTAAN -->
        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">1. Grafik Fungsi Keanggotaan (Membership Functions)</h2>
                <span class="text-xs font-medium px-3 py-1 rounded-full bg-slate-200/70 text-slate-600">5 Variabel Semesta</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kurva 1: Pendapatan -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <div class="mb-3">
                        <h3 class="font-bold text-slate-800">Variabel Input 1: Pendapatan Bulanan</h3>
                        <p class="text-xs text-slate-500">Semesta: [0 – 7.000.000] Rupiah | Rendah, Sedang, Tinggi</p>
                    </div>
                    <div class="h-60">
                        <canvas id="chartPendapatan"></canvas>
                    </div>
                </div>

                <!-- Kurva 2: Tanggungan -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <div class="mb-3">
                        <h3 class="font-bold text-slate-800">Variabel Input 2: Jumlah Tanggungan</h3>
                        <p class="text-xs text-slate-500">Semesta: [0 – 8] Orang | Sedikit, Sedang, Banyak</p>
                    </div>
                    <div class="h-60">
                        <canvas id="chartTanggungan"></canvas>
                    </div>
                </div>

                <!-- Kurva 3: Kondisi Rumah -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <div class="mb-3">
                        <h3 class="font-bold text-slate-800">Variabel Input 3: Kondisi Fisik Rumah</h3>
                        <p class="text-xs text-slate-500">Semesta: [30 – 100] Poin | Buruk, Sedang, Baik</p>
                    </div>
                    <div class="h-60">
                        <canvas id="chartRumah"></canvas>
                    </div>
                </div>

                <!-- Kurva 4: Status Pekerjaan -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <div class="mb-3">
                        <h3 class="font-bold text-slate-800">Variabel Input 4: Status Pekerjaan</h3>
                        <p class="text-xs text-slate-500">Semesta: [15 – 85] Poin | Tidak Tetap, Kontrak, Tetap</p>
                    </div>
                    <div class="h-60">
                        <canvas id="chartPekerjaan"></canvas>
                    </div>
                </div>

                <!-- Kurva 5: Output Kelayakan (Full Width) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm md:col-span-2">
                    <div class="mb-3">
                        <h3 class="font-bold text-slate-800">Variabel Output: Kelayakan Bantuan Sosial</h3>
                        <p class="text-xs text-slate-500">Semesta: [0 – 100] Skor Akhir | Tidak Layak, Dipertimbangkan, Layak</p>
                    </div>
                    <div class="h-64">
                        <canvas id="chartOutput"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <!-- BAGIAN 2: TABEL BASIS ATURAN -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">2. Basis Aturan Inferensi (Rule Base)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kombinasi lengkap 3 × 3 × 3 × 3 = <?= count($list_aturan) ?> aturan logika IF-THEN</p>
                </div>
                <input type="text" id="searchRule" placeholder="Cari aturan (misal: Layak, Rendah)..."
                    class="w-full sm:w-64 px-3.5 py-2 text-sm rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-300">
            </div>

            <div class="overflow-x-auto max-h-[520px] overflow-y-auto">
                <table class="w-full text-left border-collapse" id="tableRules">
                    <thead class="bg-slate-50 sticky top-0 z-10 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="py-3.5 px-5">Kode</th>
                            <th class="py-3.5 px-4">Pendapatan</th>
                            <th class="py-3.5 px-4">Tanggungan</th>
                            <th class="py-3.5 px-4">Kondisi Rumah</th>
                            <th class="py-3.5 px-4">Status Pekerjaan</th>
                            <th class="py-3.5 px-5">Keputusan (Output)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if (!empty($list_aturan)): ?>
                            <?php foreach ($list_aturan as $index => $r): ?>
                                <?php
                                    $kode       = $r['kode'] ?? ('R' . ($index + 1));
                                    $pendapatan = $r['pendapatan'] ?? '-';
                                    $tanggungan = $r['tanggungan'] ?? '-';
                                    $rumah      = $r['rumah'] ?? '-';
                                    $pekerjaan  = $r['pekerjaan'] ?? '-';
                                    $keputusan  = $r['keputusan'] ?? ($r['output'] ?? '-');

                                    $badgeClass = 'bg-slate-100 text-slate-700';
                                    if (stripos($keputusan, 'Tidak') !== false) {
                                        $badgeClass = 'bg-rose-50 text-rose-700 border border-rose-200/70';
                                    } elseif (stripos($keputusan, 'Dipertimbangkan') !== false) {
                                        $badgeClass = 'bg-amber-50 text-amber-800 border border-amber-200/70';
                                    } elseif (stripos($keputusan, 'Layak') !== false) {
                                        $badgeClass = 'bg-emerald-50 text-emerald-700 border border-emerald-200/70';
                                    }
                                ?>
                                <tr class="hover:bg-slate-50/80 transition rule-row">
                                    <td class="py-3 px-5 font-bold text-slate-700"><?= htmlspecialchars($kode) ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($pendapatan) ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($tanggungan) ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($rumah) ?></td>
                                    <td class="py-3 px-4"><?= htmlspecialchars($pekerjaan) ?></td>
                                    <td class="py-3 px-5">
                                        <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-semibold <?= $badgeClass ?>">
                                            <?= htmlspecialchars($keputusan) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    Data aturan belum terbaca. Pastikan variabel array di <code>fuzzy/knowledge_based.php</code> sesuai.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- Script Grafik Kurva Fuzzy (Chart.js) -->
    <script>
        function buatKurvaFuzzy(canvasId, xMin, xMax, datasets, xLabel) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: { datasets: datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'nearest', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Plus Jakarta Sans', size: 12 } }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: x = ${context.parsed.x.toLocaleString('id-ID')}, μ = ${context.parsed.y}`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            type: 'linear',
                            min: xMin,
                            max: xMax,
                            title: { display: true, text: xLabel, font: { size: 11, weight: '600' } },
                            ticks: {
                                font: { size: 11 },
                                callback: function(value) { return value.toLocaleString('id-ID'); }
                            },
                            grid: { color: '#F1F5F9' }
                        },
                        y: {
                            min: 0,
                            max: 1.1,
                            ticks: { stepSize: 0.25, font: { size: 11 } },
                            title: { display: true, text: 'Derajat (μ)', font: { size: 11, weight: '600' } },
                            grid: { color: '#F1F5F9' }
                        }
                    }
                }
            });
        }

        // 1. Grafik Pendapatan [0 - 7.000.000] (Sesuai fuzzifikasiPendapatan: 1,5jt - 3,5jt - 5,5jt)
        buatKurvaFuzzy('chartPendapatan', 0, 7000000, [
            {
                label: 'Rendah',
                data: [{x: 0, y: 1}, {x: 1500000, y: 1}, {x: 3500000, y: 0}, {x: 7000000, y: 0}],
                borderColor: '#EF4444', backgroundColor: 'rgba(239, 68, 68, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Sedang',
                data: [{x: 0, y: 0}, {x: 1500000, y: 0}, {x: 3500000, y: 1}, {x: 5500000, y: 0}, {x: 7000000, y: 0}],
                borderColor: '#F59E0B', backgroundColor: 'rgba(245, 158, 11, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Tinggi',
                data: [{x: 0, y: 0}, {x: 3500000, y: 0}, {x: 5500000, y: 1}, {x: 7000000, y: 1}],
                borderColor: '#10B981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0
            }
        ], 'Pendapatan (Rupiah)');

        // 2. Grafik Jumlah Tanggungan [0 - 8] (titik 2 - 4 - 6)
        buatKurvaFuzzy('chartTanggungan', 0, 8, [
            {
                label: 'Sedikit',
                data: [{x: 0, y: 1}, {x: 2, y: 1}, {x: 4, y: 0}, {x: 8, y: 0}],
                borderColor: '#10B981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Sedang',
                data: [{x: 0, y: 0}, {x: 2, y: 0}, {x: 4, y: 1}, {x: 6, y: 0}, {x: 8, y: 0}],
                borderColor: '#F59E0B', backgroundColor: 'rgba(245, 158, 11, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Banyak',
                data: [{x: 0, y: 0}, {x: 4, y: 0}, {x: 6, y: 1}, {x: 8, y: 1}],
                borderColor: '#EF4444', backgroundColor: 'rgba(239, 68, 68, 0.1)', fill: true, tension: 0
            }
        ], 'Jumlah Anggota Rumah Tangga (Orang)');

        // 3. Grafik Kondisi Fisik Rumah [30 - 100] (titik 40 - 65 - 90)
        buatKurvaFuzzy('chartRumah', 30, 100, [
            {
                label: 'Buruk',
                data: [{x: 30, y: 1}, {x: 40, y: 1}, {x: 65, y: 0}, {x: 100, y: 0}],
                borderColor: '#EF4444', backgroundColor: 'rgba(239, 68, 68, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Sedang',
                data: [{x: 30, y: 0}, {x: 40, y: 0}, {x: 65, y: 1}, {x: 90, y: 0}, {x: 100, y: 0}],
                borderColor: '#F59E0B', backgroundColor: 'rgba(245, 158, 11, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Baik',
                data: [{x: 30, y: 0}, {x: 65, y: 0}, {x: 90, y: 1}, {x: 100, y: 1}],
                borderColor: '#10B981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0
            }
        ], 'Skor Kondisi Rumah');

        // 4. Grafik Status Pekerjaan [15 - 85] (titik 30 - 50 - 70)
        buatKurvaFuzzy('chartPekerjaan', 15, 85, [
            {
                label: 'Tidak Tetap',
                data: [{x: 15, y: 1}, {x: 30, y: 1}, {x: 50, y: 0}, {x: 85, y: 0}],
                borderColor: '#EF4444', backgroundColor: 'rgba(239, 68, 68, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Kontrak',
                data: [{x: 15, y: 0}, {x: 30, y: 0}, {x: 50, y: 1}, {x: 70, y: 0}, {x: 85, y: 0}],
                borderColor: '#F59E0B', backgroundColor: 'rgba(245, 158, 11, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Tetap',
                data: [{x: 15, y: 0}, {x: 50, y: 0}, {x: 70, y: 1}, {x: 85, y: 1}],
                borderColor: '#10B981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0
            }
        ], 'Skor Kestabilan Pekerjaan');

        // 5. Grafik Output Kelayakan Bansos [0 - 100]
        buatKurvaFuzzy('chartOutput', 0, 100, [
            {
                label: 'Tidak Layak',
                data: [{x: 0, y: 1}, {x: 20, y: 1}, {x: 45, y: 0}, {x: 100, y: 0}],
                borderColor: '#2563EB', backgroundColor: 'rgba(37, 99, 235, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Dipertimbangkan',
                data: [{x: 0, y: 0}, {x: 25, y: 0}, {x: 50, y: 1}, {x: 75, y: 0}, {x: 100, y: 0}],
                borderColor: '#EA7A0C', backgroundColor: 'rgba(234, 122, 12, 0.1)', fill: true, tension: 0
            },
            {
                label: 'Layak',
                data: [{x: 0, y: 0}, {x: 55, y: 0}, {x: 80, y: 1}, {x: 100, y: 1}],
                borderColor: '#16A34A', backgroundColor: 'rgba(22, 163, 74, 0.1)', fill: true, tension: 0
            }
        ], 'Skor Akhir Kelayakan (0 - 100)');

        // Fitur pencarian cepat pada tabel aturan
        document.getElementById('searchRule').addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.rule-row').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
</body>
</html>