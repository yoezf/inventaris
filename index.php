<?php
session_start();
require_once 'config/database.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$allowed_pages = ['dashboard', 'teams', 'peminjam', 'barang', 'peminjaman', 'laporan'];
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>
<!DOCTYPE html>
<style>
.ts-dropdown .option {
    padding: 10px;
}

.ts-dropdown .option:hover {
    background-color: #d1fae5 !important;
    color: #065f46 !important;
}

.ts-dropdown .active {
    background-color: #a7f3d0 !important;
    color: #065f46 !important;
}
</style>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCI - Inventaris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Include Alpine.js for simple modals -->
     <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-slate-100 text-slate-800 font-sans flex h-screen overflow-hidden">

    <!-- Sidebar Left -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col hidden md:flex shrink-0">
        <div class="h-16 flex items-center justify-center border-b border-slate-800 bg-slate-950">
            <i class="fas fa-boxes text-blue-500 text-xl mr-2"></i>
            <h1 class="text-lg font-bold text-white tracking-wide">CCI - Inventaris</h1>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <a href="?page=dashboard" class="flex items-center px-4 py-2.5 rounded transition font-medium <?= $page == 'dashboard' ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' ?>">
                <i class="fas fa-chart-pie w-6 text-sm"></i> Dashboard
            </a>
            <a href="?page=teams" class="flex items-center px-4 py-2.5 rounded transition font-medium <?= $page == 'teams' ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' ?>">
                <i class="fas fa-users w-6 text-sm"></i> Manajemen Team
            </a>
            <a href="?page=peminjam" class="flex items-center px-4 py-2.5 rounded transition font-medium <?= $page == 'peminjam' ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' ?>">
                <i class="fas fa-user-shield w-6 text-sm"></i> Daftar Anggota
            </a>
            <a href="?page=barang" class="flex items-center px-4 py-2.5 rounded transition font-medium <?= $page == 'barang' ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' ?>">
                <i class="fas fa-box-open w-6 text-sm"></i> Data Barang
            </a>
            <a href="?page=peminjaman" class="flex items-center px-4 py-2.5 rounded transition font-medium <?= $page == 'peminjaman' ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' ?>">
                <i class="fas fa-exchange-alt w-6 text-sm"></i> Peminjaman & Return
            </a>
            <a href="?page=laporan" class="flex items-center px-4 py-2.5 rounded transition font-medium <?= $page == 'laporan' ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' ?>">
                <i class="fas fa-file-invoice w-6 text-sm"></i> Laporan Mutasi
            </a>
        </nav>
        <div class="p-4 border-t border-slate-800 text-xs text-slate-500 text-center bg-slate-950">
            &copy; 2026 CCI - Inventaris
        </div>
    </aside>

    <!-- Content Container -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Top Navbar -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0 shadow-sm z-10">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-slate-600 hover:text-slate-900"><i class="fas fa-bars text-xl"></i></button>
                <h2 class="text-xl font-bold text-slate-800 capitalize"><?= str_replace('_', ' ', $page) ?></h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-slate-800">Administrator</p>
                    <p class="text-xs text-slate-500">admin@cci.com</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-600 font-bold shadow-inner">
                    AD
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
            <?php
            if (isset($_SESSION['flash_msg'])) {
                echo $_SESSION['flash_msg'];
                unset($_SESSION['flash_msg']);
            }
            include "pages/{$page}.php";
            ?>
        </main>
    </div>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
</body>

</html>