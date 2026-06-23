<?php
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // IMPORT CSV
    if (isset($_POST['import_csv'])) {
        if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
            $file = fopen($_FILES['csv_file']['tmp_name'], "r");
            $is_header = true;
            $sukses = 0;
            
            while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
                if ($is_header) { $is_header = false; continue; }
                $nama_barang = trim($data[0] ?? '');
                $stok = (int)($data[1] ?? 0);
                
                if (!empty($nama_barang) && $stok >= 0) {
                    $stmt = $conn->prepare("INSERT INTO barang (nama_barang, stok) VALUES (?, ?)");
                    $stmt->bind_param("si", $nama_barang, $stok);
                    if ($stmt->execute()) {
                        $sukses++;
                    }
                }
            }
            fclose($file);
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg'>Berhasil mengimport $sukses barang dari CSV.</div>";
        }
        echo "<script>window.location='?page=barang';</script>";
        exit;
    }

    // ADD BARANG
    if (isset($_POST['add_barang'])) {
        $nama_barang = trim($_POST['nama_barang']);
        $stok = (int)$_POST['stok'];
        
        if (!empty($nama_barang) && $stok >= 0) {
            $stmt = $conn->prepare("INSERT INTO barang (nama_barang, stok) VALUES (?, ?)");
            $stmt->bind_param("si", $nama_barang, $stok);
            $stmt->execute();
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg flex items-center'><i class='fas fa-check-circle mr-2'></i> Barang baru berhasil ditambahkan!</div>";
        }
        echo "<script>window.location='?page=barang';</script>";
        exit;
    }

    // EDIT BARANG
    if (isset($_POST['edit_barang'])) {
        $id = (int)$_POST['id'];
        $nama_barang = trim($_POST['nama_barang']);
        $stok = (int)$_POST['stok'];
        
        if (!empty($nama_barang) && $stok >= 0) {
            $stmt = $conn->prepare("UPDATE barang SET nama_barang = ?, stok = ? WHERE id = ?");
            $stmt->bind_param("sii", $nama_barang, $stok, $id);
            $stmt->execute();
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg flex items-center'><i class='fas fa-check-circle mr-2'></i> Data logistik barang berhasil diupdate!</div>";
        }
        echo "<script>window.location='?page=barang';</script>";
        exit;
    }
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM barang WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-lg flex items-center'><i class='fas fa-trash-alt mr-2'></i> Barang berhasil dihapus dari katalog logistik.</div>";
    echo "<script>window.location='?page=barang';</script>";
    exit;
}

if ($action == 'edit' && isset($_GET['id'])):
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM barang WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $barang = $stmt->get_result()->fetch_assoc();
?>
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-lg">
    <h3 class="font-bold text-lg text-slate-800 mb-4 border-b border-slate-100 pb-2">Edit Informasi Barang</h3>
    <form method="POST" class="space-y-4">
        <input type="hidden" name="id" value="<?= $barang['id'] ?>">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Barang Logistik</label>
            <input type="text" name="nama_barang" value="<?= htmlspecialchars($barang['nama_barang']) ?>" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Kuantitas Stok Sekarang</label>
            <input type="number" name="stok" min="0" value="<?= $barang['stok'] ?>" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="?page=barang" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl text-sm transition">Batal</a>
            <button type="submit" name="edit_barang" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition shadow-sm">Simpan</button>
        </div>
    </form>
</div>

<?php else:
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $limit = 5; 
    $page_num = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
    $offset = ($page_num - 1) * $limit;

    if ($search !== '') {
        $search_param = "%{$search}%";
        $stmt_count = $conn->prepare("SELECT COUNT(id) AS total FROM barang WHERE nama_barang LIKE ?");
        $stmt_count->bind_param("s", $search_param);
        $stmt_count->execute();
        $total_rows = $stmt_count->get_result()->fetch_assoc()['total'];
        
        $stmt_rows = $conn->prepare("SELECT * FROM barang WHERE nama_barang LIKE ? ORDER BY nama_barang ASC LIMIT ? OFFSET ?");
        $stmt_rows->bind_param("sii", $search_param, $limit, $offset);
        $stmt_rows->execute();
        $barang_list = $stmt_rows->get_result();
    } else {
        $total_rows = $conn->query("SELECT COUNT(id) AS total FROM barang")->fetch_assoc()['total'];
        $barang_list = $conn->query("SELECT * FROM barang ORDER BY id DESC LIMIT {$limit} OFFSET {$offset}");
    }
    
    $total_pages = ceil($total_rows / $limit);
?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-lg text-slate-800 mb-4 border-b border-slate-100 pb-2">Tambah Barang Baru</h3>
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Barang</label>
                    <input type="text" name="nama_barang" placeholder="Contoh: Kardus" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Kuantitas Awal</label>
                    <input type="number" name="stok" min="0" value="0" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" name="add_barang" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl transition shadow-sm">
                    <i class="fas fa-plus mr-1 text-sm"></i> Tambah Barang
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-lg text-slate-800 mb-2 border-b border-slate-100 pb-2"><i class="fas fa-file-csv text-emerald-600 mr-1"></i> Import CSV Barang</h3>
            <p class="text-xs text-slate-500 mb-3">Format kolom CSV (tanpa header):<br><strong>Nama_Barang, Stok</strong></p>
            <form method="POST" enctype="multipart/form-data" class="space-y-3">
                <input type="file" name="csv_file" accept=".csv" required class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                <button type="submit" name="import_csv" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 rounded-xl transition shadow-sm text-sm">
                    Upload & Import
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel List dengan Pencarian & Pagination -->
    <div class="space-y-4 lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <form method="GET" class="flex gap-2">
                <input type="hidden" name="page" value="barang">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama barang..." class="flex-1 border border-slate-300 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-xl transition"><i class="fas fa-search mr-1"></i> Cari</button>
                <?php if ($search !== ''): ?>
                    <a href="?page=barang" class="bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 rounded-xl flex items-center justify-center transition hover:bg-slate-300">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-slate-500 uppercase text-xs font-bold bg-slate-50 border-b border-slate-200">
                            <th class="py-3 px-6">Nama Barang</th>
                            <th class="py-3 px-6">Ketersediaan Stok</th>
                            <th class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-600 text-sm divide-y divide-slate-100">
                        <?php if($barang_list->num_rows == 0): ?>
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-400 italic">Barang tidak ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php while($row = $barang_list->fetch_assoc()): ?>
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-6 font-semibold text-slate-800"><?= htmlspecialchars($row['nama_barang']) ?></td>
                                <td class="py-4 px-6 font-medium">
                                    <?php if($row['stok'] > 0): ?>
                                        <span class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-2.5 py-0.5 rounded-full text-xs font-bold"><?= $row['stok'] ?> Unit</span>
                                    <?php else: ?>
                                        <span class="bg-rose-50 border border-rose-200 text-rose-700 px-2.5 py-0.5 rounded-full text-xs font-bold">Stok Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-center whitespace-nowrap space-x-2">
                                    <a href="?page=barang&action=edit&id=<?= $row['id'] ?>" class="text-blue-600 hover:text-blue-800 text-xs bg-blue-50 border border-blue-100 px-2 py-1 rounded" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="?page=barang&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')" class="text-rose-600 hover:text-rose-800 text-xs bg-rose-50 border border-rose-100 px-2 py-1 rounded" title="Hapus"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if($total_pages > 1): ?>
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                <div>Menampilkan <?= $barang_list->num_rows ?> data dari total <?= $total_rows ?> item</div>
                <div class="flex gap-1">
                    <?php for($i=1; $i<=$total_pages; $i++): ?>
                        <a href="?page=barang&p=<?= $i ?>&search=<?= urlencode($search) ?>" class="px-2.5 py-1 rounded border <?= $i == $page_num ? 'bg-blue-600 border-blue-600 text-white' : 'bg-white border-slate-200 hover:bg-slate-100 text-slate-600' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>
