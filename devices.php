<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'config/database.php';
// --- LOGIKA FILTER ---
$where_clauses = [];
if (!empty($_GET['cond'])) {
    $c = $_GET['cond'];
    $where_clauses[] = "condition_status = '$c'";
}
if (!empty($_GET['status'])) {
    $s = $_GET['status'];
    $where_clauses[] = "availability_status = '$s'";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(' AND ', $where_clauses);
}

$query = "SELECT * FROM devices $where_sql ORDER BY id_device DESC";
$data = mysqli_query($conn, $query);
?>   

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Perangkat - Telkom Reg 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans flex h-screen overflow-hidden">

    <?php include 'layout/sidebar.php'; ?>

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <?php include 'layout/topbar.php'; ?>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            
            <?php if(isset($_SESSION['flash_success'])): ?>
                <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-200 dark:text-green-800" role="alert">
                    <span class="font-medium">Sukses!</span> <?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
                </div>
            <?php endif; ?>
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <h2 class="text-2xl font-bold text-gray-700">Master Data</h2>
        
        <form method="GET" class="flex gap-2 bg-white p-2 rounded shadow-sm">
            <select name="cond" class="border rounded text-sm p-1">
                <option value="">- Semua Fisik -</option>
                <option value="Baru" <?= ($_GET['cond']??'')=='Baru'?'selected':'' ?>>Baru</option>
                <option value="Refurbish" <?= ($_GET['cond']??'')=='Refurbish'?'selected':'' ?>>Refurbish</option>
                <option value="Repair" <?= ($_GET['cond']??'')=='Repair'?'selected':'' ?>>Repair</option>
            </select>
            <select name="status" class="border rounded text-sm p-1">
                <option value="">- Semua Status -</option>
                <option value="In_Stock" <?= ($_GET['status']??'')=='In_Stock'?'selected':'' ?>>Gudang</option>
                <option value="Deployed" <?= ($_GET['status']??'')=='Deployed'?'selected':'' ?>>Terpasang</option>
                <option value="Maintenance" <?= ($_GET['status']??'')=='Maintenance'?'selected':'' ?>>Maintenance</option>
            </select>
            <button type="submit" class="bg-blue-500 text-white px-3 rounded text-sm hover:bg-blue-600"><i class="fas fa-filter"></i></button>
            <a href="devices.php" class="bg-gray-300 text-gray-700 px-3 py-1 rounded text-sm hover:bg-gray-400" title="Reset"><i class="fas fa-sync"></i></a>
        </form>

        <?php if($_SESSION['role'] == 'admin'): ?>
        <button onclick="openModal('modalTambah')" class="bg-red-600 text-white px-4 py-2 rounded shadow hover:bg-red-700 text-sm">
            <i class="fas fa-plus"></i> Tambah
        </button>
        <?php endif; ?>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                <tr>
                    <th class="px-6 py-3">MAC Address</th>
                    <th class="px-6 py-3">Status</th>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                    <th class="px-6 py-3 text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($data)): ?>
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4 font-mono font-bold text-gray-800">
                        <?= $row['mac_address'] ?>
                        <div class="text-xs text-gray-400 font-normal">
                            Pass: <?= $row['device_password'] ?> | Key: <?= $row['wifi_key'] ?>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded bg-gray-200"><?= $row['condition_status'] ?></span>
                        <span class="px-2 py-1 text-xs rounded <?= $row['availability_status']=='In_Stock'?'bg-green-100 text-green-800':'bg-orange-100 text-orange-800' ?>">
                            <?= $row['availability_status'] ?>
                        </span>
                    </td>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                    <td class="px-6 py-4 text-center">
                        <button onclick='editDevice(<?= json_encode($row) ?>)' class="text-blue-600 hover:underline mr-2">
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="#" onclick="confirmDelete(<?= $row['id_device'] ?>, '<?= $row['mac_address'] ?>')" class="text-red-600 hover:underline">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div id="modalEdit" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 flex justify-center items-center">
        <div class="bg-white p-6 rounded shadow-lg w-96">
            <h3 class="text-lg font-bold mb-4">Edit Perangkat</h3>
            <form action="device_action.php" method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id_device" id="edit_id">
                
                <div class="mb-3">
                    <label class="text-sm">MAC Address</label>
                    <input type="text" name="mac_address" id="edit_mac" class="w-full border p-2 rounded bg-gray-100" readonly>
                </div>
                <div class="mb-3">
                    <label class="text-sm">Password</label>
                    <input type="text" name="device_password" id="edit_pass" class="w-full border p-2 rounded">
                </div>
                <div class="grid grid-cols-2 gap-2 mb-4">
                    <select name="condition_status" id="edit_cond" class="border p-2 rounded text-sm">
                        <option value="Baru">Baru</option>
                        <option value="Refurbish">Refurbish</option>
                        <option value="Repair">Repair</option>
                        <option value="Dismantle">Dismantle</option>
                    </select>
                    <select name="availability_status" id="edit_status" class="border p-2 rounded text-sm">
                        <option value="In_Stock">Gudang</option>
                        <option value="Deployed">Terpasang</option>
                        <option value="Maintenance">Maintenance</option>
                    </select>
                </div>
                
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="bg-gray-300 px-3 py-1 rounded">Batal</button>
                    <button type="button" onclick="submitEditWithReason()" class="bg-blue-600 text-white px-3 py-1 rounded">Update</button>
                    <button type="submit" id="btnRealSubmit" class="hidden"></button>
                </div>
            </form>
        </div>
    </div>

            
            <div id="modalTambah" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Input Mikrotik Baru</h3>
                <form action="device_action.php" method="POST" class="mt-2 text-left">
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">MAC Address</label>
                        <input type="text" name="mac_address" id="macInput" maxlength="17" placeholder="XX:XX:XX:XX:XX:XX" 
                               class="w-full px-3 py-2 border rounded font-mono uppercase focus:ring-blue-500 focus:border-blue-500" required>
                        <p class="text-xs text-gray-500 mt-1">*Format otomatis terisi saat mengetik</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Password Login</label>
                        <input type="text" name="device_password" class="w-full px-3 py-2 border rounded" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">WiFi Key</label>
                        <input type="text" name="wifi_key" class="w-full px-3 py-2 border rounded" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kondisi</label>
                            <select name="condition_status" class="w-full px-3 py-2 border rounded">
                                <option value="Baru">Baru</option>
                                <option value="Refurbish">Refurbish</option>
                                <option value="Repair">Repair</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                            <select name="availability_status" class="w-full px-3 py-2 border rounded">
                                <option value="In_Stock">Gudang</option>
                                <option value="Deployed">Terpasang</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="bg-gray-300 px-4 py-2 rounded text-gray-800">Batal</button>
                        <button type="submit" name="simpan" class="bg-blue-600 px-4 py-2 rounded text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
        </main>
    </div>
<script>
        const macInput = document.getElementById('macInput');
        
        macInput.addEventListener('keyup', function(e) {
            let value = this.value.replace(/[^0-9A-Fa-f]/g, '').toUpperCase(); // Hapus karakter selain Hex
            let formatted = '';
            
            for(let i = 0; i < value.length; i++) {
                if(i > 0 && i % 2 === 0 && i < 12) {
                    formatted += ':';
                }
                formatted += value[i];
            }
            this.value = formatted;
        });

        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }

    // Logic Edit: Isi Form Modal dengan data JSON dari PHP
    function editDevice(data) {
        document.getElementById('edit_id').value = data.id_device;
        document.getElementById('edit_mac').value = data.mac_address;
        document.getElementById('edit_pass').value = data.device_password;
        document.getElementById('edit_cond').value = data.condition_status;
        document.getElementById('edit_status').value = data.availability_status;
        
        document.getElementById('modalEdit').classList.remove('hidden');
    }

    // FITUR PROMPT() & CONFIRM() & ALERT()
    function confirmDelete(id, mac) {
        Swal.fire({
            title: 'Hapus Perangkat?',
            text: "Data MAC " + mac + " akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "device_action.php?delete_id=" + id;
            }
        })
    }

function submitEditWithReason() {
        Swal.fire({
            title: 'Simpan Perubahan?',
            input: 'text',
            inputLabel: 'Catatan Perubahan (Opsional)',
            inputPlaceholder: 'Contoh: Update status maintenance...',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            showLoaderOnConfirm: true,
            preConfirm: (reason) => {
                // Disini kita bisa kirim 'reason' ke input hidden jika database support
                // document.getElementById('reason_input').value = reason; 
                return true; 
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('btnRealSubmit').click();
            }
        })
    }
    <?php if(isset($_SESSION['flash_success'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>',
            timer: 2000,
            showConfirmButton: false
        });
    <?php endif; ?>
</script>
</body>
</html>