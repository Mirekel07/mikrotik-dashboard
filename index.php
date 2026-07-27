<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'config/database.php';

// --- LOGIKA DATA DASHBOARD ---
$total_aset = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM devices"))['c'];
$ready = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM devices WHERE availability_status='In_Stock'"))['c'];
$deployed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM devices WHERE availability_status='Deployed'"))['c'];
$maintenance = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM devices WHERE availability_status='Maintenance'"))['c'];

$recent_data = mysqli_query($conn, "SELECT * FROM devices ORDER BY id_device DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Telkom Reg 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans flex h-screen overflow-hidden">

    <?php include 'layout/sidebar.php'; ?>

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <?php include 'layout/topbar.php'; ?>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <a href="devices.php" class="block transform hover:scale-105 transition duration-300">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 flex items-center justify-between cursor-pointer">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase mb-1">Total Aset</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= $total_aset ?></h3>
            </div>
            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500">
                <i class="fas fa-database"></i>
            </div>
        </div>
    </a>

    <a href="devices.php?cond=&status=Ready Stock" class="block transform hover:scale-105 transition duration-300">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 flex items-center justify-between cursor-pointer">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase mb-1">Ready Stock</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= $ready ?></h3>
            </div>
            <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-500">
                <i class="fas fa-box"></i>
            </div>
        </div>
    </a>

    <a href="devices.php?cond=&status=Terpasang" class="block transform hover:scale-105 transition duration-300">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 flex items-center justify-between cursor-pointer">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase mb-1">Terpasang</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= $deployed ?></h3>
            </div>
            <div class="h-10 w-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-500">
                <i class="fas fa-network-wired"></i>
            </div>
        </div>
    </a>

    <a href="devices.php?cond=&status=Maintenance" class="block transform hover:scale-105 transition duration-300">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 flex items-center justify-between cursor-pointer">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase mb-1">Maintenance</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= $maintenance ?></h3>
            </div>
            <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-500">
                <i class="fas fa-tools"></i>
            </div>
        </div>
    </a>

</div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <h3 class="font-bold text-gray-700">Aktivitas Aset Terbaru</h3>
                    <a href="devices.php" class="text-sm text-red-600 font-medium hover:underline">Lihat Semua Data &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                            <tr>
                                <th class="px-6 py-3">MAC Address</th>
                                <th class="px-6 py-3">Kondisi</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($d = mysqli_fetch_assoc($recent_data)): ?>
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-mono font-medium text-gray-900"><?= $d['mac_address'] ?></td>
                                <td class="px-6 py-4"><?= $d['condition_status'] ?></td>
                                <td class="px-6 py-4">
                                    <?php if($d['availability_status']=='In_Stock'): ?>
                                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Gudang</span>
                                    <?php else: ?>
                                        <span class="bg-orange-100 text-orange-800 text-xs font-medium px-2.5 py-0.5 rounded">Dipakai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</body>
</html>