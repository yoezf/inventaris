<?php
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_team'])) {
        $nama_team = trim($_POST['nama_team']);
        if (!empty($nama_team)) {
            $stmt = $conn->prepare("INSERT INTO teams (nama_team) VALUES (?)");
            $stmt->bind_param("s", $nama_team);
            $stmt->execute();
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg flex items-center'><i class='fas fa-check-circle mr-2'></i> Team berhasil ditambahkan!</div>";
        }
        echo "<script>window.location='?page=teams';</script>";
        exit;
    }
    
    if (isset($_POST['edit_team'])) {
        $id = (int)$_POST['id'];
        $nama_team = trim($_POST['nama_team']);
        if (!empty($nama_team)) {
            $stmt = $conn->prepare("UPDATE teams SET nama_team = ? WHERE id = ?");
            $stmt->bind_param("si", $nama_team, $id);
            $stmt->execute();
            $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg flex items-center'><i class='fas fa-check-circle mr-2'></i> Nama team berhasil diperbarui!</div>";
        }
        echo "<script>window.location='?page=teams';</script>";
        exit;
    }
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM teams WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['flash_msg'] = "<div class='p-4 mb-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-lg flex items-center'><i class='fas fa-trash-alt mr-2'></i> Team berhasil dihapus!</div>";
    echo "<script>window.location='?page=teams';</script>";
    exit;
}

if ($action == 'detail' && isset($_GET['id'])):
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM teams WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $team = $stmt->get_result()->fetch_assoc();

    $stmt_l = $conn->prepare("SELECT nama FROM peminjam WHERE team_id = ? AND role = 'leader' LIMIT 1");
    $stmt_l->bind_param("i", $id);
    $stmt_l->execute();
    $leader_res = $stmt_l->get_result()->fetch_assoc();
    $leader_name = $leader_res ? $leader_res['nama'] : '<span class="text-rose-500 italic font-normal">Belum ditentukan</span>';

    $stmt_m = $conn->prepare("SELECT nama FROM peminjam WHERE team_id = ? AND role = 'anggota' ORDER BY nama ASC");
    $stmt_m->bind_param("i", $id);
    $stmt_m->execute();
    $members = $stmt_m->get_result();
?>
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
            <div>
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full uppercase tracking-wider">Detail Team</span>
                <h3 class="text-xl font-bold text-slate-800 mt-2">Team: <?= htmlspecialchars($team['nama_team']) ?></h3>
            </div>
            <a href="?page=teams" class="text-slate-500 hover:text-slate-800 text-sm font-medium"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-slate-50 rounded-xl p-5 border border-slate-200/60">
                <p class="text-xs font-bold uppercase text-slate-400 tracking-wider">Leader Utama</p>
                <p class="text-lg font-bold text-slate-800 mt-2 flex items-center"><i class="fas fa-crown text-amber-500 mr-2"></i> <?= $leader_name ?></p>
            </div>
            <div class="bg-slate-50 rounded-xl p-5 border border-slate-200/60 md:col-span-2">
                <p class="text-xs font-bold uppercase text-slate-400 tracking-wider mb-3">Daftar Anggota Anggota Team (Total: <?= $members->num_rows ?>)</p>
                <?php if($members->num_rows == 0): ?>
                    <p class="text-sm text-slate-400 italic">Belum ada anggota yang terdaftar di dalam team ini.</p>
                <?php else: ?>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <?php while($m = $members->fetch_assoc()): ?>
                            <li class="bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-700 font-medium shadow-sm flex items-center">
                                <i class="fas fa-user text-slate-400 mr-2 text-xs"></i> <?= htmlspecialchars($m['nama']) ?>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php elseif ($action == 'edit' && isset($_GET['id'])):
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM teams WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $team = $stmt->get_result()->fetch_assoc();
?>
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 max-w-lg">
    <h3 class="font-bold text-lg text-slate-800 mb-4 border-b border-slate-100 pb-2">Edit Nama Team</h3>
    <form method="POST" class="space-y-4">
        <input type="hidden" name="id" value="<?= $team['id'] ?>">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Team</label>
            <input type="text" name="nama_team" value="<?= htmlspecialchars($team['nama_team']) ?>" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="?page=teams" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-xl text-sm transition">Batal</a>
            <button type="submit" name="edit_team" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl text-sm transition shadow-sm">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php else: 
    $teams = $conn->query("
        SELECT t.*, 
        (SELECT COUNT(id) FROM peminjam WHERE team_id = t.id) as total_member,
        (SELECT nama FROM peminjam WHERE team_id = t.id AND role = 'leader' LIMIT 1) as leader_name
        FROM teams t ORDER BY t.id DESC
    ");
?>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h3 class="font-bold text-lg text-slate-800 mb-4 border-b border-slate-100 pb-2">Tambah Team Baru</h3>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Team</label>
                <input type="text" name="nama_team" placeholder="Contoh: Team Alpha" required class="w-full border border-slate-300 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" name="add_team" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl transition shadow-sm">
                <i class="fas fa-plus mr-1 text-sm"></i> Tambah Team
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden lg:col-span-2">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-slate-500 uppercase text-xs font-bold bg-slate-50 border-b border-slate-200">
                        <th class="py-3 px-6">Nama Team</th>
                        <th class="py-3 px-6">Leader</th>
                        <th class="py-3 px-6">Anggota</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600 text-sm divide-y divide-slate-100">
                    <?php if($teams->num_rows == 0): ?>
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400 italic">Belum ada data team.</td>
                        </tr>
                    <?php else: ?>
                        <?php while($row = $teams->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-semibold text-slate-800"><?= htmlspecialchars($row['nama_team']) ?></td>
                            <td class="py-4 px-6 font-medium text-slate-700">
                                <?= $row['leader_name'] ? '<i class="fas fa-crown text-amber-500 text-xs mr-1"></i> '.htmlspecialchars($row['leader_name']) : '<span class="text-slate-400 italic font-normal text-xs">Belum ada</span>' ?>
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-50 text-blue-700 font-semibold px-2.5 py-0.5 rounded-full text-xs border border-blue-100"><?= $row['total_member'] ?> Orang</span>
                            </td>
                            <td class="py-4 px-6 text-center whitespace-nowrap space-x-2">
                                <a href="?page=teams&action=detail&id=<?= $row['id'] ?>" class="text-emerald-600 hover:text-emerald-800 text-xs bg-emerald-50 border border-emerald-100 px-2 py-1 rounded" title="Detail"><i class="fas fa-eye"></i> Detail</a>
                                <a href="?page=teams&action=edit&id=<?= $row['id'] ?>" class="text-blue-600 hover:text-blue-800 text-xs bg-blue-50 border border-blue-100 px-2 py-1 rounded" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <a href="?page=teams&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus team ini beserta seluruh peminjam didalamnya?')" class="text-rose-600 hover:text-rose-800 text-xs bg-rose-50 border border-rose-100 px-2 py-1 rounded" title="Hapus"><i class="fas fa-trash"></i></a>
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
