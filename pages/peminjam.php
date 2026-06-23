<?php
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // IMPORT CSV
    if (isset($_POST['import_csv'])) {
        if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == 0) {
            $file = fopen($_FILES['csv_file']['tmp_name'], "r");
            $is_header = true;
            $sukses = 0;
            $gagal = 0;
            
            while (($data = fgetcsv($file, 1000, ",")) !== FALSE) {
                if ($is_header) { $is_header = false; continue; }
                
                $nama = trim($data[0] ?? '');
                $team_id = (int)($data[1] ?? 0);
                $role = strtolower(trim($data[2] ?? 'anggota'));
                if (!in_array($role, ['leader', 'anggota'])) $role = 'anggota';

                if (!empty($nama) && $team_id > 0) {
                    $valid = true;
                    if ($role == 'leader') {
                        $stmt_check = $conn->prepare("SELECT id FROM peminjam WHERE team_id = ? AND role = 'leader'");
                        $stmt_check->bind_param("i", $team_id);
                        $stmt_check->execute();
                        if ($stmt_check->get_result()->num_rows > 0) {
                            $valid = false; // Sudah ada leader
                            $gagal++;
                        }
                    }

                    if ($valid) {
                        $stmt = $conn->prepare("INSERT INTO peminjam (nama, team_id, role) VALUES (?, ?, ?)");
                        $stmt->bind_param("sis", $nama, $team_id, $role);
                        if ($stmt->execute()) {
                            $sukses++;
                        } else {
                            $gagal++;
                        }
                    }
                } else {
                    $gagal++;
                }
            }
            fclose($file);
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg'>Import selesai. Sukses: $sukses baris, Gagal/Dilewati: $gagal baris.</div>";
        }
        echo "<script>window.location='?page=peminjam';</script>";
        exit;
    }

    // ADD PEMINJAM
    if (isset($_POST['add_peminjam'])) {
        $nama = trim($_POST['nama']);
        $team_id = (int)$_POST['team_id'];
        $role = $_POST['role'];
        
        $valid = true;
        if ($role == 'leader') {
            $stmt_check = $conn->prepare("SELECT id FROM peminjam WHERE team_id = ? AND role = 'leader'");
            $stmt_check->bind_param("i", $team_id);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) {
                $valid = false;
                $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-lg flex items-center'><i class='fas fa-exclamation-triangle mr-2'></i> Gagal! Team tersebut sudah memiliki seorang Leader.</div>";
            }
        }
        
        if ($valid && !empty($nama) && $team_id > 0) {
            $stmt = $conn->prepare("INSERT INTO peminjam (nama, team_id, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sis", $nama, $team_id, $role);
            $stmt->execute();
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg flex items-center'><i class='fas fa-check-circle mr-2'></i> Anggota Peminjam berhasil didaftarkan!</div>";
        }
        echo "<script>window.location='?page=peminjam';</script>";
        exit;
    }

    if (isset($_POST['edit_peminjam'])) {
        $id = (int)$_POST['id'];
        $nama = trim($_POST['nama']);
        $team_id = (int)$_POST['team_id'];
        $role = $_POST['role'];

        $valid = true;
        if ($role == 'leader') {
            $stmt_check = $conn->prepare("SELECT id FROM peminjam WHERE team_id = ? AND role = 'leader' AND id != ?");
            $stmt_check->bind_param("ii", $team_id, $id);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) {
                $valid = false;
                $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-lg flex items-center'><i class='fas fa-exclamation-triangle mr-2'></i> Gagal! Team tersebut sudah memiliki seorang Leader.</div>";
            }
        }

        if ($valid && !empty($nama) && $team_id > 0) {
            $stmt = $conn->prepare("UPDATE peminjam SET nama = ?, team_id = ?, role = ? WHERE id = ?");
            $stmt->bind_param("sisi", $nama, $team_id, $role, $id);
            $stmt->execute();
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg flex items-center'><i class='fas fa-check-circle mr-2'></i> Data peminjam berhasil diperbarui!</div>";
        }
        echo "<script>window.location='?page=peminjam';</script>";
        exit;
    }
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM peminjam WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-lg flex items-center'><i class='fas fa-trash-alt mr-2'></i> Data peminjam berhasil dihapus dari sistem.</div>";
    echo "<script>window.location='?page=peminjam';</script>";
    exit;
}

if ($action == 'edit' && isset($_GET['id'])):
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM peminjam WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $peminjam = $stmt->get_result()->fetch_assoc();
    $teams = $conn->query("SELECT * FROM teams ORDER BY nama_team ASC");
?>
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-lg">
    <h3 class="font-bold text-lg text-slate-800 mb-4 border-b border-slate-100 pb-2">Edit Data Peminjam</h3>
    <form method="POST" class="space-y-4">
        <input type="hidden" name="id" value="<?= $peminjam['id'] ?>">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($peminjam['nama']) ?>" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih Team</label>
            <select name="team_id" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <?php while($t = $teams->fetch_assoc()): ?>
                    <option value="<?= $t['id'] ?>" <?= $t['id'] == $peminjam['team_id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['nama_team']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Role / Jabatan</label>
            <select name="role" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="anggota" <?= $peminjam['role'] == 'anggota' ? 'selected' : '' ?>>Anggota</option>
                <option value="leader" <?= $peminjam['role'] == 'leader' ? 'selected' : '' ?>>Leader Team</option>
            </select>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="?page=peminjam" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl text-sm transition">Batal</a>
            <button type="submit" name="edit_peminjam" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition shadow-sm">Simpan</button>
        </div>
    </form>
</div>

<?php else:
    $peminjam_list = $conn->query("
        SELECT p.*, t.nama_team 
        FROM peminjam p 
        JOIN teams t ON p.team_id = t.id 
        ORDER BY p.id DESC
    ");
    $teams = $conn->query("SELECT * FROM teams ORDER BY nama_team ASC");
?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="space-y-6">
        <!-- Form Tambah Manual -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-lg text-slate-800 mb-4 border-b border-slate-100 pb-2">Registrasi Peminjam</h3>
            <?php if($teams->num_rows == 0): ?>
                <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg text-sm">
                    <i class="fas fa-info-circle mr-1"></i> Tambahkan data <strong>Team</strong> terlebih dahulu.
                </div>
            <?php else: ?>
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Contoh: Rizki Maulana" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Pilih Team</label>
                    <select name="team_id" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        <?php 
                        $teams->data_seek(0);
                        while($t = $teams->fetch_assoc()): ?>
                            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nama_team']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Role / Jabatan</label>
                    <select name="role" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        <option value="anggota">Anggota</option>
                        <option value="leader">Leader Team</option>
                    </select>
                </div>
                <button type="submit" name="add_peminjam" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl transition shadow-sm">
                    <i class="fas fa-user-plus mr-1 text-sm"></i> Daftarkan Peminjam
                </button>
            </form>
            <?php endif; ?>
        </div>

        <!-- Form Upload CSV -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-lg text-slate-800 mb-2 border-b border-slate-100 pb-2"><i class="fas fa-file-csv text-emerald-600 mr-1"></i> Import CSV Anggota</h3>
            <p class="text-xs text-slate-500 mb-3">Format kolom CSV (tanpa header):<br><strong>Nama, ID_Team, Role (anggota/leader)</strong></p>
            <form method="POST" enctype="multipart/form-data" class="space-y-3">
                <input type="file" name="csv_file" accept=".csv" required class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                <button type="submit" name="import_csv" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 rounded-xl transition shadow-sm text-sm">
                    Upload & Import
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel List -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden lg:col-span-2">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-slate-500 uppercase text-xs font-bold bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-6">Nama</th>
                        <th class="py-3 px-6">Team</th>
                        <th class="py-3 px-6">Role</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600 text-sm divide-y divide-slate-100">
                    <?php if($peminjam_list->num_rows == 0): ?>
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400 italic">Belum ada daftar anggota peminjam.</td>
                        </tr>
                    <?php else: ?>
                        <?php while($row = $peminjam_list->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-semibold text-slate-800"><?= htmlspecialchars($row['nama']) ?></td>
                            <td class="py-4 px-6 font-medium text-slate-600"><?= htmlspecialchars($row['nama_team']) ?></td>
                            <td class="py-4 px-6">
                                <?php if($row['role'] == 'leader'): ?>
                                    <span class="bg-amber-100 border border-amber-200 text-amber-800 font-bold px-2.5 py-0.5 rounded-full text-xs">
                                        <i class="fas fa-crown mr-1"></i>Leader
                                    </span>
                                <?php else: ?>
                                    <span class="bg-slate-100 border border-slate-200 text-slate-600 px-2.5 py-0.5 rounded-full text-xs">
                                        Anggota
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6 text-center whitespace-nowrap space-x-2">
                                <a href="?page=peminjam&action=edit&id=<?= $row['id'] ?>" class="text-blue-600 hover:text-blue-800 text-xs bg-blue-50 border border-blue-100 px-2 py-1 rounded" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="?page=peminjam&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data peminjam ini?')" class="text-rose-600 hover:text-rose-800 text-xs bg-rose-50 border border-rose-100 px-2 py-1 rounded" title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
