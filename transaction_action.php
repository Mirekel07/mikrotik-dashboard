<?php
session_start();
include 'config/database.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];
$type = $_POST['type'] ?? '';
$date = date('Y-m-d H:i:s'); // Pakai H:i:s agar jam tercatat akurat

// =================================================================================
// 1. LOGIKA BARANG KELUAR (CHECK OUT / DEPLOY)
// =================================================================================
if ($type == 'Check_Out') {
    $device_ids = $_POST['device_ids'] ?? []; 
    $notes = $_POST['notes'];

    // Validasi jika kosong
    if (empty($device_ids)) {
        $_SESSION['swal_icon'] = "error";
        $_SESSION['swal_title'] = "Gagal!";
        $_SESSION['swal_text'] = "Anda belum memilih perangkat satupun.";
        header("Location: transactions.php");
        exit;
    }

    $success_count = 0;
    foreach ($device_ids as $id_device) {
        // A. Insert ke Tabel Transaksi (History Perpindahan)
        $query = "INSERT INTO transactions (id_user, id_device, transaction_type, transaction_date, notes) 
                  VALUES ('$user_id', '$id_device', 'Check_Out', '$date', '$notes')";
        
        if(mysqli_query($conn, $query)) {
            // B. Update Status Device menjadi 'Terpasang'
            // Kita set availability_status jadi 'Terpasang' (sesuai Dashboard Anda)
            mysqli_query($conn, "UPDATE devices SET availability_status = 'Terpasang' WHERE id_device = '$id_device'");
            $success_count++;
        }
    }
    
    // Feedback
    $_SESSION['swal_icon'] = "success";
    $_SESSION['swal_title'] = "Berhasil!";
    $_SESSION['swal_text'] = "$success_count perangkat berhasil dikirim ke: $notes";
} 

// =================================================================================
// 2. LOGIKA BARANG MASUK (CHECK IN / KEMBALI) - BAGIAN INI DIPERBAIKI
// =================================================================================
else if ($type == 'Check_In') {
    $id_device = $_POST['id_device'];
    $input_kondisi = $_POST['condition_status']; // Menerima 'Normal' atau 'Rusak'
    
    // --- LOGIKA MAPPING STATUS (PENTING) ---
    if ($input_kondisi == 'Normal') {
        // Jika Normal -> Masuk antrean Refurbish (Fisik Good)
        $status_avail = 'Refurbish';
        $status_fisik = 'Good';
        $catatan_transaksi = "Barang Kembali (Normal) - Masuk QC Refurbish";
    } 
    else {
        // Jika Rusak -> Masuk Maintenance (Fisik Repair)
        // INI YANG MEMBUAT ANGKA MAINTENANCE DI DASHBOARD JADI BENAR (4)
        $status_avail = 'Maintenance';
        $status_fisik = 'Repair';
        $catatan_transaksi = "Barang Kembali (Rusak) - Perlu Perbaikan";
    }

    // A. Insert ke Tabel Transaksi
    $query = "INSERT INTO transactions (id_user, id_device, transaction_type, transaction_date, notes) 
              VALUES ('$user_id', '$id_device', 'Check_In', '$date', '$catatan_transaksi')";
    
    if(mysqli_query($conn, $query)) {
        // B. Update Status Device Sesuai Logika di atas
        $update_sql = "UPDATE devices SET 
                       availability_status = '$status_avail', 
                       condition_status = '$status_fisik' 
                       WHERE id_device = '$id_device'";
                       
        mysqli_query($conn, $update_sql);

        $_SESSION['swal_icon'] = "success";
        $_SESSION['swal_title'] = "Selesai!";
        $_SESSION['swal_text'] = "Perangkat masuk kategori: $status_avail";
    } else {
        $_SESSION['swal_icon'] = "error";
        $_SESSION['swal_title'] = "Error";
        $_SESSION['swal_text'] = "Gagal memproses database.";
    }
}

header("Location: transactions.php");
?>