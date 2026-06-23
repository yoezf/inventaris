<?php
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
$team_id = isset($_GET['team_id']) ? (int)$_GET['team_id'] : 0;
$peminjam_id = isset($_GET['peminjam_id']) ? (int)$_GET['peminjam_id'] : 0;

$sql = "
    SELECT pm.*, p.nama AS peminjam, p2.nama AS pengembali, t.nama_team, b.nama_barang 
    FROM peminjaman pm
    JOIN peminjam p ON pm.peminjam_id = p.id
    LEFT JOIN peminjam p2 ON pm.pengembali_id = p2.id
    JOIN teams t ON p.team_id = t.id
    JOIN barang b ON pm.barang_id = b.id
    WHERE 1=1
";

$params = [];
$types = "";

if (!empty($start_date)) {
    $sql .= " AND pm.tanggal_pinjam >= ?";
    $params[] = $start_date;
    $types .= "s";
}
if (!empty($end_date)) {
    $sql .= " AND pm.tanggal_pinjam <= ?";
    $params[] = $end_date;
    $types .= "s";
}
if ($team_id > 0) {
    $sql .= " AND p.team_id = ?";
    $params[] = $team_id;
    $types .= "i";
}
if ($peminjam_id > 0) {
    $sql .= " AND pm.peminjam_id = ?";
    $params[] = $peminjam_id;
    $types .= "i";
}

$sql .= " ORDER BY pm.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$report_res = $stmt->get_result();

$team_opts = $conn->query("SELECT * FROM teams ORDER BY nama_team ASC");
$peminjam_opts = $conn->query("SELECT * FROM peminjam ORDER BY nama ASC");
?>
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h4 class="font-bold text-slate-800 text-base mb-3"><i class="fas fa-filter text-blue-500 mr-1"></i> Filter Pencarian Data Laporan</h4>
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end">
            <input type="hidden" name="page" value="laporan">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Tanggal Awal</label>
                <input type="date" name="start_date" value="<?= htmlspecialchars($start_date) ?>" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="<?= htmlspecialchars($end_date) ?>" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Filter Per-Team</label>
                <select name="team_id" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="0">-- Semua Team --</option>
                    <?php while($t = $team_opts->fetch_assoc()): ?>
                        <option value="<?= $t['id'] ?>" <?= $t['id'] == $team_id ? 'selected' : '' ?>><?= htmlspecialchars($t['nama_team']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Filter Per-Peminjam</label>
                <select name="peminjam_id" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="0">-- Semua Anggota --</option>
                    <?php while($p = $peminjam_opts->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>" <?= $p['id'] == $peminjam_id ? 'selected' : '' ?>><?= htmlspecialchars($p['nama']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="sm:col-span-2 md:col-span-4 flex justify-end gap-2 pt-2">
                <a href="?page=laporan" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm rounded-xl border border-slate-200 text-center transition">Reset Filter</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-xl shadow-sm flex items-center justify-center transition"><i class="fas fa-search mr-1.5"></i> Terapkan Filter</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Data Histori Mutasi Logistik</h3>
            <button onclick="window.print();" class="text-xs bg-white border border-slate-300 text-slate-700 font-semibold px-3 py-1.5 rounded-lg shadow-sm hover:bg-slate-50 transition"><i class="fas fa-print mr-1"></i> Print / Cetak</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-slate-500 uppercase text-xs font-bold bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-6">Tanggal</th>
                        <th class="py-3 px-6">Peminjam [Team]</th>
                        <th class="py-3 px-6">Nama Barang</th>
                        <th class="py-3 px-6">Jumlah</th>
                        <th class="py-3 px-6">Dikembalikan Oleh</th>
                        <th class="py-3 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600 text-sm divide-y divide-slate-100">
                    <?php if($report_res->num_rows == 0): ?>
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400 italic">Data mutasi tidak ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php while($row = $report_res->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 whitespace-nowrap"><?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></td>
                            <td class="py-4 px-6 font-semibold text-slate-800">
                                <?= htmlspecialchars($row['peminjam']) ?>
                                <span class="block text-xs font-normal text-slate-400">[<?= htmlspecialchars($row['nama_team']) ?>]</span>
                            </td>
                            <td class="py-4 px-6 font-medium"><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td class="py-4 px-6 font-medium"><?= $row['jumlah'] ?> Pcs</td>
                            <td class="py-4 px-6 font-semibold text-emerald-700">
                                <?= $row['pengembali'] ? '<i class="fas fa-user-check text-xs mr-1 text-emerald-500"></i> '.htmlspecialchars($row['pengembali']) : '<span class="text-slate-400 font-normal italic">-</span>' ?>
                            </td>
                            <td class="py-4 px-6">
                                <?php if($row['status'] == 'dipinjam'): ?>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border bg-amber-50 border-amber-200 text-amber-800">Dipinjam</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border bg-emerald-50 border-emerald-200 text-emerald-800">Dikembalikan</span>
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
