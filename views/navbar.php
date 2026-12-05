<?php
$halaman_aktif = basename($_SERVER['PHP_SELF']);

$style_aktif    = "px-3 py-2 rounded-xl bg-emerald-50 text-emerald-700 font-semibold";
$style_nonaktif = "px-3 py-2 rounded-xl text-slate-600 hover:bg-stone-100 transition";
?>

<!-- NAVBAR NAVIGASI ANTAR HALAMAN -->
<nav class="bg-white border-b border-stone-200 shadow-sm sticky top-0 z-10">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap justify-between items-center gap-4">
        <div class="font-bold text-lg text-emerald-700 tracking-tight">
            SPK Bansos <span class="text-slate-500 font-normal text-sm">| Fuzzy Mamdani</span>
        </div>
        <div class="flex gap-2 text-sm font-medium">
            <a href="dashboard.php" class="<?= $halaman_aktif == 'dashboard.php' ? $style_aktif : $style_nonaktif ?>">
                Dashboard
            </a>
            <a href="data_penerima.php" class="<?= $halaman_aktif == 'data_penerima.php' ? $style_aktif : $style_nonaktif ?>">
                Data Penerima
            </a>
            <a href="hasil_ranking.php" class="<?= $halaman_aktif == 'hasil_ranking.php' ? $style_aktif : $style_nonaktif ?>">
                Hasil & Ranking
            </a>
             <a href="riwayat_penilaian.php" class="<?= $halaman_aktif == 'riwayat_penilaian.php' ? $style_aktif : $style_nonaktif ?>">
                Riwayat
            </a>
            <a href="knowledge_base.php" class="<?= $halaman_aktif == 'knowledge_base.php' ? $style_aktif : $style_nonaktif ?>">
                Knowledge Base
            </a>
        </div>
    </div>
</nav>