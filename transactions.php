<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'config/database.php';

// Ambil list devices yang READY (Gudang)
$ready_devices = mysqli_query($conn, "SELECT * FROM devices WHERE availability_status = 'In_Stock' ORDER BY mac_address ASC");

// Ambil list devices yang DEPLOYED (Terpasang)
$deployed_devices = mysqli_query($conn, "SELECT * FROM devices WHERE availability_status = 'Deployed' ORDER BY mac_address ASC");

// Ambil Riwayat Transaksi
$history = mysqli_query($conn, "
    SELECT t.*, d.mac_address, u.full_name 
    FROM transactions t 
    JOIN devices d ON t.id_device = d.id_device 
    JOIN users u ON t.id_user = u.id_user 
    ORDER BY t.created_at DESC LIMIT 50
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Transaksi - Telkom Reg 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans flex h-screen overflow-hidden">
    <?php include 'layout/sidebar.php'; ?>
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <?php include 'layout/topbar.php'; ?>
        
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 md:col-span-2">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2 flex justify-between items-center">
                        <span><i class="fas fa-sign-out-alt text-red-500 mr-2"></i> Input Barang Keluar (Bulk)</span>
                        <span class="text-xs font-normal bg-red-100 text-red-600 px-2 py-1 rounded">Mode Banyak Item</span>
                    </h3>
                    
                    <form id="formCheckout" action="transaction_action.php" method="POST">
                        <input type="hidden" name="type" value="Check_Out">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex flex-col">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tujuan / Lokasi Pemasangan</label>
                                
                                <select id="lokasiSelect" class="w-full rounded-md border-gray-300 shadow-sm p-2.5 border bg-white focus:ring-red-500 focus:border-red-500 mb-3" onchange="toggleManualInput()">
                                    <option value="" disabled selected>-- Pilih Lokasi --</option>
                                    <option value="Gudang Pusat">Gudang Pusat</option>
                                    <option value="STO SUKARAMAI">STO SUKARAMAI</option>
                                    <option value="STO BANDAR MERIAH">STO BANDAR MERIAH</option>
                                    <option value="Telkom Regional 1">Telkom Regional 1</option>
                                    <option value="Telkom Gaharu">Telkom Gaharu</option>
                                    <option value="Mini Olt">Mini Olt</option>
                                    <option value="manual" class="font-bold text-blue-600">+ Input Manual / Lainnya...</option>
                                </select>

                                <div id="manualInputDiv" class="hidden">
                                    <input type="text" id="lokasiManual" class="w-full rounded-md border-blue-300 shadow-sm p-2.5 border focus:ring-blue-500 focus:border-blue-500 bg-blue-50" placeholder="Ketik nama lokasi spesifik...">
                                </div>
                                
                                <input type="hidden" name="notes" id="finalNotes">

                                <div class="mt-auto pt-6">
                                    <div class="p-4 bg-yellow-50 rounded border border-yellow-200 text-sm text-yellow-800 mb-4">
                                        <i class="fas fa-info-circle mr-1"></i> Centang perangkat di daftar kanan.
                                    </div>
                                    <button type="submit" class="w-full bg-red-600 text-white py-3 px-4 rounded hover:bg-red-700 transition font-bold shadow-lg flex justify-center items-center gap-2">
                                        <i class="fas fa-paper-plane"></i> Proses Transaksi Keluar
                                    </button>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-2">
                                    <label class="block text-sm font-medium text-gray-700">Pilih Perangkat (Ready Stock)</label>
                                    <span class="text-xs text-gray-500">Total: <span id="countSelected" class="font-bold text-red-600">0</span> Item</span>
                                </div>
                                
                                <div class="border rounded-md h-72 overflow-y-auto p-2 bg-gray-50 shadow-inner">
                                    <?php if(mysqli_num_rows($ready_devices) > 0): ?>
                                        <?php while($r = mysqli_fetch_assoc($ready_devices)): ?>
                                        <label class="flex items-center space-x-3 p-2 hover:bg-white rounded cursor-pointer border-b border-gray-100 transition group">
                                            <input type="checkbox" name="device_ids[]" value="<?= $r['id_device'] ?>" 
                                                   data-mac="<?= $r['mac_address'] ?>" 
                                                   class="form-checkbox h-5 w-5 text-red-600 rounded focus:ring-red-500 border-gray-300 transition cursor-pointer">
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 font-mono text-sm font-bold group-hover:text-red-600 transition">
                                                    <?= $r['mac_address'] ?>
                                                </span>
                                                <span class="text-xs text-gray-500"><?= $r['condition_status'] ?></span>
                                            </div>
                                        </label>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <div class="flex flex-col items-center justify-center h-full text-gray-400">
                                            <i class="fas fa-box-open text-3xl mb-2"></i>
                                            <p>Stok Kosong</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 md:col-span-2 mt-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-sign-in-alt text-green-500 mr-2"></i> Input Barang Kembali (Check In)
                    </h3>
                    <form action="transaction_action.php" method="POST" class="flex gap-4 items-end">
                        <input type="hidden" name="type" value="Check_In">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Perangkat (Terpasang)</label>
                            <select name="id_device" class="w-full rounded-md border-gray-300 shadow-sm p-2 border" required>
                                <option value="">-- Pilih MAC --</option>
                                <?php while($d = mysqli_fetch_assoc($deployed_devices)): ?>
                                    <option value="<?= $d['id_device'] ?>"><?= $d['mac_address'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="w-1/4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
                            <select name="condition_status" class="w-full rounded-md border-gray-300 shadow-sm p-2 border">
                                <option value="Normal">Normal</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-green-600 text-white py-2 px-6 rounded hover:bg-green-700 h-10 mb-0.5">
                            Proses Masuk
                        </button>
                    </form>
                </div>
            </div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-100 font-bold text-gray-700">
                    <i class="fas fa-history mr-2"></i> Riwayat Log Transaksi Terakhir
                </div>
                
                <div class="overflow-x-auto overflow-y-auto max-h-96">
                    <table class="w-full text-sm text-left text-gray-500 relative border-collapse">
                        
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 sticky top-0 z-10 shadow-sm">
                            <tr>
                                <th class="px-6 py-3 border-b">Tanggal</th>
                                <th class="px-6 py-3 border-b">Tipe</th>
                                <th class="px-6 py-3 border-b">MAC Address</th>
                                <th class="px-6 py-3 border-b">Keterangan</th>
                                <th class="px-6 py-3 border-b">Admin</th>
                            </tr>
                        </thead>
                        
                        <tbody class="bg-white divide-y divide-gray-100">
                            <?php while($h = mysqli_fetch_assoc($history)): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?= date('d/m/y H:i', strtotime($h['transaction_date'])) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($h['transaction_type'] == 'Check_Out'): ?>
                                        <span class="text-red-600 font-bold bg-red-100 px-2 py-1 rounded text-xs border border-red-200">KELUAR</span>
                                    <?php else: ?>
                                        <span class="text-green-600 font-bold bg-green-100 px-2 py-1 rounded text-xs border border-green-200">MASUK</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 font-mono text-gray-700 font-medium">
                                    <?= htmlspecialchars($h['mac_address']) ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    <?= htmlspecialchars($h['notes']) ?>
                                </td>
                                <td class="px-6 py-4 text-xs font-semibold text-gray-800">
                                    <?= htmlspecialchars($h['full_name']) ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>

                            <?php if(mysqli_num_rows($history) == 0): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-gray-400">Belum ada transaksi tercatat.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

    <script>
        // 1. Logic Toggle Input Manual
        function toggleManualInput() {
            const select = document.getElementById('lokasiSelect');
            const manualDiv = document.getElementById('manualInputDiv');
            const manualInput = document.getElementById('lokasiManual');
            
            if (select.value === 'manual') {
                manualDiv.classList.remove('hidden');
                manualInput.focus();
            } else {
                manualDiv.classList.add('hidden');
            }
        }

        // 2. Counter Checkbox
        const checkboxes = document.querySelectorAll('input[name="device_ids[]"]');
        const counterDisplay = document.getElementById('countSelected');

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const count = document.querySelectorAll('input[name="device_ids[]"]:checked').length;
                counterDisplay.innerText = count;
            });
        });

        // 3. SweetAlert Submit Logic (YANG PENTING DI SINI)
        document.getElementById('formCheckout').addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            // A. Siapkan Nilai Notes (Lokasi)
            const select = document.getElementById('lokasiSelect');
            const manualInput = document.getElementById('lokasiManual');
            const finalNotes = document.getElementById('finalNotes');
            
            let lokasiText = "";
            if (select.value === 'manual') {
                lokasiText = manualInput.value.trim();
            } else {
                lokasiText = select.value;
            }

            // Validasi Lokasi Kosong
            if (!lokasiText) {
                Swal.fire({ icon: 'warning', title: 'Lokasi Kosong', text: 'Silakan pilih atau isi lokasi tujuan!' });
                return;
            }
            finalNotes.value = lokasiText; // Set ke hidden input

            // B. Siapkan List Perangkat yg Dipilih
            const checkedBoxes = document.querySelectorAll('input[name="device_ids[]"]:checked');
            
            if (checkedBoxes.length === 0) {
                Swal.fire({ icon: 'warning', title: 'Belum Ada Barang', text: 'Pilih minimal satu perangkat dari daftar!' });
                return;
            }

            // Buat List HTML untuk di dalam Alert
            let listHTML = '<ul class="text-left text-sm text-gray-600 bg-gray-100 p-3 rounded mb-2 max-h-40 overflow-y-auto">';
            checkedBoxes.forEach(cb => {
                // Ambil data-mac dari atribut checkbox
                let mac = cb.getAttribute('data-mac'); 
                listHTML += `<li class="border-b border-gray-200 py-1 flex items-center"><i class="fas fa-check text-green-500 mr-2 text-xs"></i> ${mac}</li>`;
            });
            listHTML += '</ul>';

            // C. Tampilkan SweetAlert Konfirmasi
            Swal.fire({
                title: 'Konfirmasi Pengiriman',
                html: `
                    <div class="mb-2">Anda akan mengirim <b>${checkedBoxes.length} perangkat</b> ke:</div>
                    <div class="text-lg font-bold text-blue-600 mb-3 uppercase border p-1 rounded bg-blue-50">${lokasiText}</div>
                    <div class="text-xs text-gray-500 mb-1 text-left">Daftar Barang:</div>
                    ${listHTML}
                    <div class="text-xs text-red-500 mt-2">Pastikan data fisik sesuai dengan sistem!</div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Kirim Sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit(); // Kirim form
                }
            });
        });

        // Feedback Session PHP
        <?php if(isset($_SESSION['swal_icon'])): ?>
            Swal.fire({
                icon: '<?= $_SESSION['swal_icon'] ?>',
                title: '<?= $_SESSION['swal_title'] ?>',
                text: '<?= $_SESSION['swal_text'] ?>',
                timer: 3000,
                showConfirmButton: false
            });
            <?php unset($_SESSION['swal_icon']); unset($_SESSION['swal_title']); unset($_SESSION['swal_text']); ?>
        <?php endif; ?>
    </script>
</body>
</html>