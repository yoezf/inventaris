<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'new_borrow') {
    $peminjam_id = (int)$_POST['peminjam_id'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];

    $barang_ids = $_POST['barang_id'] ?? [];
    $jumlahs = $_POST['jumlah'] ?? [];

    if (!empty($barang_ids)) {
        $conn->begin_transaction();
        try {
            $all_good = true;
            $error_msg = "";

            for ($i = 0; $i < count($barang_ids); $i++) {
                $b_id = (int)$barang_ids[$i];
                $qty = (int)$jumlahs[$i];

                if ($b_id == 0 || $qty <= 0) continue;

                $stmt_stock = $conn->prepare("SELECT stok, nama_barang FROM barang WHERE id = ? FOR UPDATE");
                $stmt_stock->bind_param("i", $b_id);
                $stmt_stock->execute();
                $res_stok = $stmt_stock->get_result()->fetch_assoc();

                if ($qty > $res_stok['stok']) {
                    $all_good = false;
                    $error_msg .= "Stok " . htmlspecialchars($res_stok['nama_barang']) . " kurang (Sisa: " . $res_stok['stok'] . "). ";
                    continue;
                }

                $stmt_ins = $conn->prepare("INSERT INTO peminjaman (peminjam_id, barang_id, jumlah, tanggal_pinjam, status) VALUES (?, ?, ?, ?, 'dipinjam')");
                $stmt_ins->bind_param("iiis", $peminjam_id, $b_id, $qty, $tanggal_pinjam);
                $stmt_ins->execute();

                $stmt_upd = $conn->prepare("UPDATE barang SET stok = stok - ? WHERE id = ?");
                $stmt_upd->bind_param("ii", $qty, $b_id);
                $stmt_upd->execute();
            }

            if ($all_good) {
                $conn->commit();
                $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg'><i class='fas fa-check-circle mr-1'></i> Transaksi peminjaman barang berhasil dicatat!</div>";
            } else {
                $conn->rollback();
                $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-lg'><i class='fas fa-exclamation-triangle mr-1'></i> Gagal! $error_msg</div>";
            }
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-lg'><i class='fas fa-bug mr-1'></i> Error sistem database.</div>";
        }
    }
    echo "<script>window.location='?page=peminjaman';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'return_item') {
    $loan_id = (int)$_POST['loan_id'];
    $pengembali_id = (int)$_POST['pengembali_id'];

    $stmt_get = $conn->prepare("SELECT barang_id, jumlah, status FROM peminjaman WHERE id = ?");
    $stmt_get->bind_param("i", $loan_id);
    $stmt_get->execute();
    $loan_data = $stmt_get->get_result()->fetch_assoc();

    if ($loan_data && $loan_data['status'] == 'dipinjam') {
        $conn->begin_transaction();
        try {
            $stmt_status = $conn->prepare("UPDATE peminjaman SET status = 'dikembalikan', pengembali_id = ? WHERE id = ?");
            $stmt_status->bind_param("ii", $pengembali_id, $loan_id);
            $stmt_status->execute();

            $stmt_restock = $conn->prepare("UPDATE barang SET stok = stok + ? WHERE id = ?");
            $stmt_restock->bind_param("ii", $loan_data['jumlah'], $loan_data['barang_id']);
            $stmt_restock->execute();

            $conn->commit();
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg'><i class='fas fa-check-circle mr-1'></i> Barang berhasil dikembalikan & stok telah dipulihkan!</div>";
        } catch (Exception $e) {
            $conn->rollback();
        }
    }
    echo "<script>window.location='?page=peminjaman';</script>";
    exit;
}

$peminjam_opt = $conn->query("SELECT p.id, p.nama, t.nama_team FROM peminjam p JOIN teams t ON p.team_id = t.id ORDER BY p.nama ASC");
$barang_opt = $conn->query("SELECT id, nama_barang, stok FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");

$active_loans = $conn->query("
    SELECT pm.*, p.nama, t.nama_team, b.nama_barang 
    FROM peminjaman pm
    JOIN peminjam p ON pm.peminjam_id = p.id
    JOIN teams t ON p.team_id = t.id
    JOIN barang b ON pm.barang_id = b.id
    WHERE pm.status = 'dipinjam'
    ORDER BY pm.id DESC
");
?>

<div x-data="{ showModal: false, activeLoanId: 0, loanItemName: '' }">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 xl:col-span-1">
            <h3 class="font-bold text-lg text-slate-800 mb-4 border-b border-slate-100 pb-2">Formulir Pinjam Barang</h3>
            <?php if ($peminjam_opt->num_rows == 0 || $barang_opt->num_rows == 0): ?>
                <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg text-xs space-y-1">
                    <i class="fas fa-info-circle mr-1"></i> Peminjaman tidak dapat dilakukan. Pastikan ada Anggota dan Barang tersedia.
                </div>
            <?php else: ?>
                <form method="POST" class="space-y-4" id="form-pinjam">
                    <input type="hidden" name="action" value="new_borrow">

                    <div class="p-4 rounded-2xl border border-blue-100 shadow-sm">
                        <label class="block text-sm font-semibold text-slate-800 mb-2">
                        Nama Peminjam / Tim Tujuan
                        </label>

                        <select id="peminjam_select" name="peminjam_id" required>
                            <?php
                            $peminjam_opt->data_seek(0);
                            while ($p = $peminjam_opt->fetch_assoc()):

                                // warna badge berdasarkan nama team (simple hashing)
                                $team = strtolower($p['nama_team']);
                                $colors = [
                                    'bg-blue-100 text-blue-700',
                                    'bg-green-100 text-green-700',
                                    'bg-purple-100 text-purple-700',
                                    'bg-yellow-100 text-yellow-700',
                                    'bg-pink-100 text-pink-700',
                                    'bg-indigo-100 text-indigo-700'
                                ];
                                $colorClass = $colors[crc32($team) % count($colors)];
                            ?>
                                <option
                                    value="<?= $p['id'] ?>"
                                    data-color="<?= $colorClass ?>">
                                    <?= htmlspecialchars($p['nama']) ?> — <?= htmlspecialchars($p['nama_team']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Peminjaman</label>
                        <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    </div>

                    <div class="border border-slate-200 rounded-xl p-4 bg-slate-50">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-semibold text-slate-700">Daftar Barang (Bisa > 1)</label>
                            <button type="button" onclick="addItemRow()" class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded font-medium hover:bg-emerald-200">+ Tambah Baris</button>
                        </div>

                        <div id="items-container" class="space-y-3">
                            <div class="flex items-start gap-2 item-row">
                                <div class="flex-1">
                                    <select name="barang_id[]" required class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                        <option value="">-- Pilih Barang --</option>
                                        <?php
                                        $barang_opt->data_seek(0);
                                        while ($b = $barang_opt->fetch_assoc()): ?>
                                            <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['nama_barang']) ?> (Stok: <?= $b['stok'] ?>)</option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="w-20">
                                    <input type="number" name="jumlah[]" min="1" value="1" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" placeholder="Qty">
                                </div>
                                <button type="button" onclick="removeRow(this)" class="mt-1 text-slate-400 hover:text-rose-500 p-1 hidden remove-btn"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl transition shadow-sm mt-4">
                        <i class="fas fa-hand-holding-box mr-1 text-sm"></i> Konfirmasi Peminjaman
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden xl:col-span-2">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/70">
                <h3 class="font-bold text-slate-800">Daftar Transaksi Aktif (Belum Dikembalikan)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-slate-500 uppercase text-xs font-bold bg-slate-50 border-b border-slate-200">
                            <th class="py-3 px-6">Peminjam [Team]</th>
                            <th class="py-3 px-6">Nama Barang</th>
                            <th class="py-3 px-6">Jumlah</th>
                            <th class="py-3 px-6">Tgl Pinjam</th>
                            <th class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600 text-sm divide-y divide-slate-100">
                        <?php if ($active_loans->num_rows == 0): ?>
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400 italic">Tidak ada barang yang sedang dipinjam saat ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = $active_loans->fetch_assoc()): ?>
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-4 px-6 font-semibold text-slate-800">
                                        <?= htmlspecialchars($row['nama']) ?>
                                        <span class="block text-xs text-slate-400 font-normal">[<?= htmlspecialchars($row['nama_team']) ?>]</span>
                                    </td>
                                    <td class="py-4 px-6 font-medium"><?= htmlspecialchars($row['nama_barang']) ?></td>
                                    <td class="py-4 px-6"><?= $row['jumlah'] ?> Unit</td>
                                    <td class="py-4 px-6 whitespace-nowrap"><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?></td>
                                    <td class="py-4 px-6 text-center">
                                        <button type="button" @click="showModal = true; activeLoanId = <?= $row['id'] ?>; loanItemName = '<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES) ?>';" class="bg-red-600 hover:bg-red-700 text-white font-semibold text-xs px-3 py-1.5 rounded-lg border border-slate-900 shadow-sm transition">
                                            <i class="fas fa-undo mr-1"></i> Return
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Return -->
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-slate-900 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showModal" x-transition.scale class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form method="POST">
                    <input type="hidden" name="action" value="return_item">
                    <input type="hidden" name="loan_id" x-model="activeLoanId">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-bold text-slate-900 border-b pb-2 mb-4">Pengembalian Barang</h3>
                                <p class="text-sm text-slate-500 mb-4">Item: <strong x-text="loanItemName" class="text-slate-800"></strong>. Siapa yang mengembalikan barang ini?</p>

                                <label class="block text-sm font-semibold text-slate-700 mb-1">Dikembalikan Oleh:</label>
                                <select name="pengembali_id" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                    <option value="">-- Pilih Anggota / Tim --</option>
                                    <?php
                                    $peminjam_opt->data_seek(0);
                                    while ($p = $peminjam_opt->fetch_assoc()): ?>
                                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?> [<?= htmlspecialchars($p['nama_team']) ?>]</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-slate-200">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 sm:ml-3 sm:w-auto sm:text-sm">
                            Konfirmasi Pengembalian
                        </button>
                        <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function addItemRow() {
        const container = document.getElementById('items-container');
        const firstRow = container.children[0];
        const newRow = firstRow.cloneNode(true);
        newRow.querySelector('select').value = '';
        newRow.querySelector('input[type="number"]').value = '1';
        newRow.querySelector('.remove-btn').classList.remove('hidden');
        container.appendChild(newRow);
    }

    function removeRow(btn) {
        const container = document.getElementById('items-container');
        if (container.children.length > 1) {
            btn.parentElement.remove();
        }
    }
</script>

<script>
new TomSelect("#peminjam_select", {
    create: false,
    sortField: { field: "text", direction: "asc" },

    render: {
        option: function(data, escape) {
            const color = data.$option?.dataset?.color || 'text-slate-700';

            // split nama — team
            const parts = data.text.split(' — ');
            const nama = parts[0] || data.text;
            const team = parts[1] || '';

            return `
                <div class="flex flex-col py-1">
                    <span class="${color} font-semibold text-sm">
                        ${escape(nama)}
                    </span>
                    <span class="text-xs text-slate-400">
                        ${escape(team)}
                    </span>
                </div>
            `;
        },

        item: function(data, escape) {
            const color = data.$option?.dataset?.color || 'text-slate-700';

            const parts = data.text.split(' — ');
            const nama = parts[0] || data.text;

            return `
                <div class="${color} font-semibold">
                    ${escape(nama)}
                </div>
            `;
        }
    }
});
</script>