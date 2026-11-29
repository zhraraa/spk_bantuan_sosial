<?php

require_once __DIR__ . '/../config/koneksi.php';

// cek apakah halaman sedang dalam mode EDIT (ada parameter ?edit_id=... di URL)
$mode_edit = false;
$data_edit = [
    'id'         => '',
    'nama_warga' => '',
    'pendapatan' => '',
    'tanggungan' => '',
    'dinding'    => '',
    'lantai'     => '',
    'atap'       => '',
    'bekerja'    => ''
];

if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];
    $stmt_edit = mysqli_prepare($conn, "SELECT * FROM input_kriteria WHERE id = ?");
    mysqli_stmt_bind_param($stmt_edit, "i", $edit_id);
    mysqli_stmt_execute($stmt_edit);
    $result_edit = mysqli_stmt_get_result($stmt_edit);

    if ($row_edit = mysqli_fetch_assoc($result_edit)) {
        $mode_edit = true;
        $data_edit = $row_edit;
    }
    mysqli_stmt_close($stmt_edit);
}

// 3. Ambil seluruh data warga dari database untuk ditampilkan di tabel bawah
$query_semua = "SELECT * FROM input_kriteria ORDER BY id DESC";
$result_semua = mysqli_query($conn, $query_semua);

// helper function kecil untuk mengubah skor pekerjaan di DB menjadi label teks di tabel
function labelPekerjaan($skor) {
    if ($skor <= 30) return "Tidak Tetap ($skor)";
    if ($skor < 70)  return "Kontrak / Informal ($skor)";
    return "Tetap ($skor)";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Calon Penerima Bansos - SPK Fuzzy Mamdani</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-50 text-slate-800 font-sans antialiased">

    <!-- NAVBAR NAVIGASI ANTAR HALAMAN -->
    <nav class="bg-white border-b border-stone-200 shadow-sm sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap justify-between items-center gap-4">
            <div class="font-bold text-lg text-emerald-700 tracking-tight">
                SPK Bansos <span class="text-slate-500 font-normal text-sm">| Fuzzy Mamdani</span>
            </div>
            <div class="flex gap-2 text-sm font-medium">
                <a href="dashboard.php" class="px-3 py-2 rounded-xl text-slate-600 hover:bg-stone-100 transition">Dashboard</a>
                <a href="data_penerima.php" class="px-3 py-2 rounded-xl bg-emerald-50 text-emerald-700 font-semibold">Data Penerima</a>
                <a href="hasil_ranking.php" class="px-3 py-2 rounded-xl text-slate-600 hover:bg-stone-100 transition">Hasil & Ranking</a>
                <a href="knowledge_base.php" class="px-3 py-2 rounded-xl text-slate-600 hover:bg-stone-100 transition">Knowledge Base</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-8">

        <!-- NOTIFIKASI STATUS AKSI CRUD -->
        <?php if (isset($_GET['status'])): ?>
            <?php
                $pesan = '';
                $warna = 'bg-emerald-50 border-emerald-200 text-emerald-800';
                switch ($_GET['status']) {
                    case 'sukses_tambah':
                        $pesan = 'Data calon penerima berhasil ditambahkan ke sistem.';
                        break;
                    case 'sukses_edit':
                        $pesan = 'Perubahan data calon penerima berhasil disimpan.';
                        break;
                    case 'sukses_hapus':
                        $pesan = 'Data calon penerima berhasil dihapus.';
                        break;
                    default:
                        $pesan = 'Terjadi kesalahan atau data form belum lengkap.';
                        $warna = 'bg-rose-50 border-rose-200 text-rose-800';
                        break;
                }
            ?>
            <div class="p-4 rounded-2xl border <?= $warna ?> flex justify-between items-center text-sm font-medium">
                <span><?= $pesan ?></span>
                <a href="data_penerima.php" class="underline text-xs opacity-75 hover:opacity-100">Tutup</a>
            </div>
        <?php endif; ?>

        <!-- FORM INPUT / EDIT DATA WARGA -->
        <section class="bg-white p-6 md:p-8 rounded-2xl border border-stone-200 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">
                        <?= $mode_edit ? 'Edit Data Calon Penerima' : 'Input Data Calon Penerima Bansos' ?>
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Masukkan kriteria ekonomi dan kondisi fisik tempat tinggal warga secara objektif.
                    </p>
                </div>
                <?php if ($mode_edit): ?>
                    <a href="data_penerima.php" class="px-4 py-2 text-xs font-semibold rounded-xl bg-stone-100 text-slate-600 hover:bg-stone-200 transition">
                        Batal Edit
                    </a>
                <?php endif; ?>
            </div>

            <!-- form mengarah ke proses/edit_data.php jika mode edit, atau proses/tambah_data.php jika baru -->
            <form action="../proses/<?= $mode_edit ? 'edit_data.php' : 'tambah_data.php' ?>" method="POST" class="space-y-6">
                
                <!-- input tersembunyi khusus menyimpan ID saat mode Edit -->
                <?php if ($mode_edit): ?>
                    <input type="hidden" name="id" value="<?= htmlspecialchars($data_edit['id']) ?>">
                <?php endif; ?>

                <!-- nama, pendapatan, tanggungan -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap Warga</label>
                        <input type="text" name="nama_warga" required
                               placeholder="Contoh: Siti Aminah"
                               value="<?= htmlspecialchars($data_edit['nama_warga']) ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Pendapatan Bulanan (Rp)</label>
                        <input type="number" name="pendapatan" required min="0" max="20000000" step="50000"
                               placeholder="Contoh: 1500000"
                               value="<?= htmlspecialchars($data_edit['pendapatan']) ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                        <span class="text-xs text-slate-400 mt-1 block">Rentang kurva: Rp0 – Rp6.000.000</span>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah Tanggungan (Orang)</label>
                        <input type="number" name="tanggungan" required min="0" max="15"
                               placeholder="Contoh: 4"
                               value="<?= htmlspecialchars($data_edit['tanggungan']) ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                        <span class="text-xs text-slate-400 mt-1 block">Anggota keluarga yang ditanggung (0–10)</span>
                    </div>
                </div>

                <!-- kondisi fisik rumah -->
                <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-4">
                    <div class="text-sm font-semibold text-slate-700">
                        Kondisi Fisik Rumah <span class="font-normal text-slate-500">(Otomatis dijumlahkan menjadi skor 30–100)</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- dropdown dinding -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">1. Jenis Dinding (Maks. 40 Poin)</label>
                            <select name="dinding" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                                <option value="">-- Pilih Jenis Dinding --</option>
                                <option value="10" <?= $data_edit['dinding'] == 10 ? 'selected' : '' ?>>Bilik Bambu / Kayu Lapuk (10)</option>
                                <option value="25" <?= $data_edit['dinding'] == 25 ? 'selected' : '' ?>>Semi Permanen / Papan (25)</option>
                                <option value="40" <?= $data_edit['dinding'] == 40 ? 'selected' : '' ?>>Tembok Permanen / Plester (40)</option>
                            </select>
                        </div>

                        <!-- dropdown lantai -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">2. Jenis Lantai (Maks. 30 Poin)</label>
                            <select name="lantai" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                                <option value="">-- Pilih Jenis Lantai --</option>
                                <option value="10" <?= $data_edit['lantai'] == 10 ? 'selected' : '' ?>>Tanah (10)</option>
                                <option value="20" <?= $data_edit['lantai'] == 20 ? 'selected' : '' ?>>Semen / Plester Kasar / Papan (20)</option>
                                <option value="30" <?= $data_edit['lantai'] == 30 ? 'selected' : '' ?>>Keramik / Granit (30)</option>
                            </select>
                        </div>

                        <!-- dropdown atap -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">3. Jenis Atap (Maks. 30 Poin)</label>
                            <select name="atap" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                                <option value="">-- Pilih Jenis Atap --</option>
                                <option value="10" <?= $data_edit['atap'] == 10 ? 'selected' : '' ?>>Rumbia / Ijuk / Seng Bocor (10)</option>
                                <option value="20" <?= $data_edit['atap'] == 20 ? 'selected' : '' ?>>Asbes / Seng Biasa (20)</option>
                                <option value="30" <?= $data_edit['atap'] == 30 ? 'selected' : '' ?>>Genteng / Dak Beton (30)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- status pekerjaan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-end">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status & Kestabilan Pekerjaan</label>
                        <select name="bekerja" required class="w-full px-4 py-2.5 rounded-xl border border-stone-300 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                            <option value="">-- Pilih Kategori Pekerjaan --</option>
                            <option value="15" <?= $data_edit['bekerja'] == 15 ? 'selected' : '' ?>>Tidak Bekerja / Pengangguran (Skor: 15 - Tidak Tetap)</option>
                            <option value="30" <?= $data_edit['bekerja'] == 30 ? 'selected' : '' ?>>Buruh Harian Lepas / Serabutan (Skor: 30 - Tidak Tetap)</option>
                            <option value="40" <?= $data_edit['bekerja'] == 40 ? 'selected' : '' ?>>Pedagang Kecil / Ojol / Informal (Skor: 40 - Irisan)</option>
                            <option value="50" <?= $data_edit['bekerja'] == 50 ? 'selected' : '' ?>>Karyawan Kontrak (PKWT) / Honorer (Skor: 50 - Kontrak)</option>
                            <option value="60" <?= $data_edit['bekerja'] == 60 ? 'selected' : '' ?>>Wiraswasta / Karyawan Swasta (Skor: 60 - Irisan)</option>
                            <option value="85" <?= $data_edit['bekerja'] == 85 ? 'selected' : '' ?>>PNS / TNI / Polri / Karyawan Tetap BUMN (Skor: 85 - Tetap)</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="w-full md:w-auto px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow-sm transition">
                            <?= $mode_edit ? 'Simpan Perubahan Data' : 'Simpan Data Warga' ?>
                        </button>
                    </div>
                </div>

            </form>
        </section>

        <!-- TABEL DAFTAR WARGA TERDAFTAR -->
        <section class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-stone-200 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Daftar Calon Penerima Terdaftar</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Total data masuk: <?= mysqli_num_rows($result_semua) ?> warga</p>
                </div>
                <a href="hasil_ranking.php" class="px-4 py-2 rounded-xl bg-amber-100 text-amber-800 hover:bg-amber-200 font-semibold text-xs transition">
                    Lihat Hasil Perhitungan Fuzzy →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-stone-50 border-b border-stone-200 text-slate-600 text-xs uppercase">
                            <th class="py-3.5 px-4">No</th>
                            <th class="py-3.5 px-4">Nama Warga</th>
                            <th class="py-3.5 px-4">Pendapatan</th>
                            <th class="py-3.5 px-4 text-center">Tanggungan</th>
                            <th class="py-3.5 px-4 text-center">Skor Rumah</th>
                            <th class="py-3.5 px-4">Status Pekerjaan</th>
                            <th class="py-3.5 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <?php if (mysqli_num_rows($result_semua) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result_semua)): ?>
                                <tr class="hover:bg-stone-50/80 transition">
                                    <td class="py-3.5 px-4 text-slate-500"><?= $no++ ?></td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-800"><?= htmlspecialchars($row['nama_warga']) ?></td>
                                    <td class="py-3.5 px-4">Rp <?= number_format($row['pendapatan'], 0, ',', '.') ?></td>
                                    <td class="py-3.5 px-4 text-center"><?= $row['tanggungan'] ?> orang</td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="px-2.5 py-1 rounded-lg bg-stone-100 font-semibold text-xs text-slate-700">
                                            <?= $row['total_kelayakan_rumah'] ?> / 100
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600"><?= labelPekerjaan($row['bekerja']) ?></td>
                                    <td class="py-3.5 px-4 text-center space-x-2">
                                        <a href="data_penerima.php?edit_id=<?= $row['id'] ?>" 
                                           class="inline-block px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <a href="../proses/hapus_data.php?id=<?= $row['id'] ?>" 
                                           onclick="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($row['nama_warga']) ?>?')"
                                           class="inline-block px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold transition">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 text-sm">
                                    Belum ada data warga yang diinput. Silakan tambahkan data melalui form di atas.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</body>
</html>