<?php
$stat_teams = $conn->query("SELECT COUNT(id) AS total FROM teams")->fetch_assoc()['total'];
$stat_peminjam = $conn->query("SELECT COUNT(id) AS total FROM peminjam")->fetch_assoc()['total'];
$stat_barang = $conn->query("SELECT COUNT(id) AS total FROM barang")->fetch_assoc()['total'];
$stat_dipinjam = $conn->query("SELECT SUM(jumlah) AS total FROM peminjaman WHERE status='dipinjam'")->fetch_assoc()['total'] ?? 0;

$recent_loans = $conn->query("
    SELECT pm.tanggal_pinjam, p.nama AS peminjam, b.nama_barang, pm.jumlah, pm.status, p2.nama AS pengembali
    FROM peminjaman pm
    JOIN peminjam p ON pm.peminjam_id = p.id
    LEFT JOIN peminjam p2 ON pm.pengembali_id = p2.id
    JOIN barang b ON pm.barang_id = b.id
    ORDER BY pm.id DESC LIMIT 5
");
?>
<div class="space-y-6">
    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Team</p>
                <p class="text-3xl font-extrabold text-slate-800 mt-1"><?= $stat_teams ?></p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-sm border border-blue-100">
                <i class="fas fa-users text-xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Peminjam</p>
                <p class="text-3xl font-extrabold text-slate-800 mt-1"><?= $stat_peminjam ?></p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-sm border border-emerald-100">
                <i class="fas fa-user-shield text-xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Barang</p>
                <p class="text-3xl font-extrabold text-slate-800 mt-1"><?= $stat_barang ?></p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shadow-sm border border-amber-100">
                <i class="fas fa-box text-xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Barang Dipinjam</p>
                <p class="text-3xl font-extrabold text-slate-800 mt-1"><?= $stat_dipinjam ?></p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shadow-sm border border-rose-100">
                <i class="fas fa-hand-holding-heart text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Aktivitas Peminjaman Terbaru</h3>
            <span class="text-xs bg-blue-100 text-blue-700 font-semibold px-2.5 py-1 rounded-full">Realtime</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-slate-500 uppercase text-xs font-bold bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-6">Tanggal</th>
                        <th class="py-3 px-6">Peminjam</th>
                        <th class="py-3 px-6">Nama Barang</th>
                        <th class="py-3 px-6">Jumlah</th>
                        <th class="py-3 px-6">Status & Pengembali</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600 text-sm divide-y divide-slate-100">
                    <?php if($recent_loans->num_rows == 0): ?>
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400 italic">Belum ada riwayat transaksi peminjaman.</td>
                        </tr>
                    <?php else: ?>
                        <?php while($row = $recent_loans->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-6 whitespace-nowrap"><?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></td>
                            <td class="py-3.5 px-6 font-semibold text-slate-800"><?= htmlspecialchars($row['peminjam']) ?></td>
                            <td class="py-3.5 px-6"><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td class="py-3.5 px-6 font-medium"><?= $row['jumlah'] ?> pcs</td>
                            <td class="py-3.5 px-6">
                                <?php if($row['status'] == 'dipinjam'): ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                        Dipinjam
                                    </span>
                                <?php else: ?>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Dikembalikan
                                    </span>
                                    <div class="text-xs mt-1 text-slate-500">Oleh: <?= htmlspecialchars($row['pengembali']) ?></div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
