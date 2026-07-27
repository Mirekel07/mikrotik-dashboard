<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'config/database.php';

//Ambil Riwayat Download Laporan
$logs = mysqli_query($conn, "
    SELECT r.*, u.full_name 
    FROM report_logs r 
    JOIN users u ON r.id_user = u.id_user 
    ORDER BY r.download_date DESC LIMIT 20
");

// Ambil Riwayat Export (Tanpa Detail JSON)
$logs_export = mysqli_query($conn, "SELECT r.*, u.full_name FROM report_logs r JOIN users u ON r.id_user = u.id_user WHERE r.details IS NULL ORDER BY r.download_date DESC LIMIT 10");

// Ambil Riwayat Import (Yang Punya Detail JSON)
$logs_import = mysqli_query($conn, "SELECT r.*, u.full_name FROM report_logs r JOIN users u ON r.id_user = u.id_user WHERE r.details IS NOT NULL ORDER BY r.download_date DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan - Telkom Reg 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans flex h-screen overflow-hidden">
    <?php include 'layout/sidebar.php'; ?>
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <?php include 'layout/topbar.php'; ?>
        
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            
            <?php if(isset($_SESSION['flash_msg'])): ?>
                <?php 
                    $bg_color = (isset($_SESSION['msg_type']) && $_SESSION['msg_type'] == 'error') ? 'bg-red-100 border-red-400 text-red-700' : 'bg-blue-100 border-blue-400 text-blue-700';
                ?>
                <div class="<?= $bg_color ?> border px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Info:</strong>
                    <span class="block sm:inline"><?= $_SESSION['flash_msg']; ?></span>
                    
                    <?php 
                        unset($_SESSION['flash_msg']); 
                        unset($_SESSION['msg_type']); 
                    ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-download text-green-600 mr-2"></i> Export Data (Excel/CSV)
                    </h3>
                    <p class="text-sm text-gray-500 mb-4">Unduh data terbaru untuk keperluan pelaporan manajemen.</p>
                    
                    <div class="space-y-3">
                        <a href="report_action.php?type=devices" class="flex items-center justify-between p-3 border rounded hover:bg-green-50 hover:border-green-300 transition group">
                            <div class="flex items-center">
                                <div class="bg-green-100 p-2 rounded text-green-600 mr-3"><i class="fas fa-server"></i></div>
                                <div>
                                    <div class="font-bold text-gray-700 group-hover:text-green-700">Data Master Aset</div>
                                    <div class="text-xs text-gray-500">Semua status (Gudang & Terpasang)</div>
                                </div>
                            </div>
                            <i class="fas fa-file-csv text-gray-400 group-hover:text-green-600"></i>
                        </a>

                        <a href="report_action.php?type=transactions" class="flex items-center justify-between p-3 border rounded hover:bg-blue-50 hover:border-blue-300 transition group">
                            <div class="flex items-center">
                                <div class="bg-blue-100 p-2 rounded text-blue-600 mr-3"><i class="fas fa-history"></i></div>
                                <div>
                                    <div class="font-bold text-gray-700 group-hover:text-blue-700">Riwayat Transaksi</div>
                                    <div class="text-xs text-gray-500">Log keluar masuk barang</div>
                                </div>
                            </div>
                            <i class="fas fa-file-csv text-gray-400 group-hover:text-blue-600"></i>
                        </a>
                    </div>
                </div>

                <!-- <?php //if($_SESSION['role'] == 'admin'): ?> -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-upload text-red-600 mr-2"></i> Import Data Aset
                    </h3>
                    <p class="text-sm text-gray-500 mb-4">Upload file CSV untuk memasukkan banyak data sekaligus.</p>

                    <form action="import_process.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition relative">
                            <input type="file" name="file_csv" accept=".csv" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required onchange="document.getElementById('fileName').innerText = this.files[0].name">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                            <p class="text-sm text-gray-600">Klik untuk upload file (.csv)</p>
                            <p id="fileName" class="text-xs text-red-500 font-bold mt-2"></p>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <a href="template_assets.csv" download class="text-xs text-blue-500 underline">Download Template CSV</a>
                            <button type="submit" name="import" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 shadow">
                                Proses Import
                            </button>
                        </div>
                    </form>
                </div>
                <!-- <?php //endif; ?> -->

            </div>

             <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 flex flex-col h-full">
        <div class="px-6 py-4 border-b border-gray-100 bg-green-50 rounded-t-lg">
            <h3 class="font-bold text-green-800"><i class="fas fa-file-export mr-2"></i> Riwayat Export (Keluar)</h3>
        </div>

        <div class="overflow-x-auto overflow-y-auto max-h-80">
            <table class="w-full text-sm text-left text-gray-500 relative border-collapse">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 sticky top-0 z-10 shadow-sm">
                    <tr>
                        <th class="px-4 py-3 border-b">Tanggal</th>
                        <th class="px-4 py-3 border-b">User</th>
                        <th class="px-4 py-3 border-b">Tipe</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php while($exp = mysqli_fetch_assoc($logs_export)): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= date('d/m/y H:i', strtotime($exp['download_date'])) ?>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            <?= htmlspecialchars($exp['full_name']) ?>
                        </td>
                        <td class="px-4 py-3">
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded border border-green-200">
                                <?= htmlspecialchars($exp['report_type']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($logs_export) == 0): ?>
                        <tr><td colspan="3" class="text-center py-8 text-gray-400 text-xs">Belum ada riwayat export.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 flex flex-col h-full">
        <div class="px-6 py-4 border-b border-gray-100 bg-red-50 rounded-t-lg">
            <h3 class="font-bold text-red-800"><i class="fas fa-file-import mr-2"></i> Riwayat Import (Masuk)</h3>
        </div>

        <div class="overflow-x-auto overflow-y-auto max-h-80">
            <table class="w-full text-sm text-left text-gray-500 relative border-collapse">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 sticky top-0 z-10 shadow-sm">
                    <tr>
                        <th class="px-4 py-3 border-b">Tanggal</th>
                        <th class="px-4 py-3 border-b">Oleh</th>
                        <th class="px-4 py-3 border-b text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php while($imp = mysqli_fetch_assoc($logs_import)): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <?= date('d/m/y H:i', strtotime($imp['download_date'])) ?>
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            <?= htmlspecialchars($imp['full_name']) ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button onclick='showImportDetails(<?= $imp['details'] ?>)' class="bg-blue-50 text-blue-600 px-3 py-1 rounded text-xs hover:bg-blue-100 font-bold border border-blue-200 transition">
                                <i class="fas fa-eye mr-1"></i> Cek
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>

                    <?php if(mysqli_num_rows($logs_import) == 0): ?>
                        <tr><td colspan="3" class="text-center py-8 text-gray-400 text-xs">Belum ada riwayat import.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
        </main>
        <div id="modalDetailImport" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden z-50 flex justify-center items-center backdrop-blur-sm p-4">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl h-3/4 flex flex-col">
                <div class="flex justify-between items-center p-6 border-b">
                    <h3 class="text-xl font-bold text-gray-800">Detail Proses Import</h3>
                    <button onclick="document.getElementById('modalDetailImport').classList.add('hidden')" class="text-gray-400 hover:text-red-500 text-2xl">&times;</button>
                </div>
                
                <div class="flex-1 overflow-y-auto p-6 bg-gray-50">
                    
                    <div class="flex gap-4 mb-6">
                        <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg text-center flex-1">
                            <div class="text-2xl font-bold" id="countSuccess">0</div>
                            <div class="text-xs uppercase font-bold">Berhasil Masuk</div>
                        </div>
                        <div class="bg-red-100 text-red-800 px-4 py-2 rounded-lg text-center flex-1">
                            <div class="text-2xl font-bold" id="countFailed">0</div>
                            <div class="text-xs uppercase font-bold">Ditolak / Gagal</div>
                        </div>
                    </div>

                    <h4 class="font-bold text-red-600 mb-2 text-sm"><i class="fas fa-exclamation-triangle"></i> Data Ditolak (Perlu Perbaikan)</h4>
                    <div class="bg-white border rounded shadow-sm overflow-hidden mb-6">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-red-50 text-red-800 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-2">MAC Address</th>
                                    <th class="px-4 py-2">Alasan Penolakan</th>
                                </tr>
                            </thead>
                            <tbody id="tableFailedBody" class="divide-y divide-gray-100">
                                </tbody>
                        </table>
                        <p id="msgNoFailed" class="text-center p-4 text-gray-400 text-xs hidden">Tidak ada data yang gagal. Semua sukses!</p>
                    </div>

                    <h4 class="font-bold text-green-600 mb-2 text-sm"><i class="fas fa-check-circle"></i> Data Berhasil Masuk</h4>
                    <div class="bg-white border rounded shadow-sm overflow-hidden">
                        <div id="listSuccess" class="p-4 text-xs font-mono text-gray-600 break-all">
                            </div>
                    </div>

                </div>
                
                <div class="p-4 border-t bg-gray-100 text-right">
                    <button onclick="document.getElementById('modalDetailImport').classList.add('hidden')" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">Tutup</button>
                </div>
            </div>
        </div>

    </div>
</body>
<script>
    function showImportDetails(data) {
        // Data dikirim dari PHP berupa Object JSON
        const successList = data.success || [];
        const failedList = data.failed || [];

        // 1. Update Counter
        document.getElementById('countSuccess').innerText = successList.length;
        document.getElementById('countFailed').innerText = failedList.length;

        // 2. Render Tabel Gagal
        const tbody = document.getElementById('tableFailedBody');
        tbody.innerHTML = ''; // Reset isi

        if (failedList.length > 0) {
            document.getElementById('msgNoFailed').classList.add('hidden');
            failedList.forEach(item => {
                let row = `
                    <tr class="hover:bg-red-50 transition">
                        <td class="px-4 py-2 font-mono font-bold text-gray-700">${item.mac}</td>
                        <td class="px-4 py-2 text-red-600 text-xs">${item.reason}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        } else {
            document.getElementById('msgNoFailed').classList.remove('hidden');
        }

        // 3. Render List Sukses (Gabung koma biar hemat tempat)
        document.getElementById('listSuccess').innerText = successList.length > 0 ? successList.join(', ') : 'Tidak ada data sukses.';

        // 4. Buka Modal
        document.getElementById('modalDetailImport').classList.remove('hidden');
    }
</script>
</html>