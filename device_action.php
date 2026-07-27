<?php
session_start();
include 'config/database.php';

// ----------------------------------------------------------------------
// 1. FUNGSI PENCATAT LOG (HELPER)
// ----------------------------------------------------------------------
// Sebaiknya fungsi ini ada di config/database.php, tapi saya taruh sini 
// agar file ini bisa langsung jalan tanpa error.
if (!function_exists('catatLog')) {
    function catatLog($conn, $user_id, $device_id, $action, $description) {
        $stmt = $conn->prepare("INSERT INTO logs (user_id, device_id, action, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $device_id, $action, $description);
        $stmt->execute();
        $stmt->close();
    }
}

// ----------------------------------------------------------------------
// 2. CEK AKSES
// ----------------------------------------------------------------------
// Pastikan user login. Jika Anda ingin teknisi juga bisa edit, 
// hapus bagian "&& $_SESSION['role'] !== 'admin'"
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$id_user_pelaku = $_SESSION['user_id']; // ID User yang sedang login

// Fungsi Validasi MAC Address
function isValidMac($mac) {
    return preg_match('/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/', $mac);
}

// ----------------------------------------------------------------------
// 3. ACTION: UPDATE DATA
// ----------------------------------------------------------------------
if (isset($_POST['action']) && $_POST['action'] == 'update') {
    $id     = $_POST['id_device'];
    $pass   = $_POST['device_password'];
    $cond   = $_POST['condition_status'];
    $stat   = $_POST['availability_status'];

    // [A] Ambil MAC Address dulu sebelum update (untuk keperluan Log)
    $q_cek = mysqli_query($conn, "SELECT mac_address FROM devices WHERE id_device='$id'");
    $data_lama = mysqli_fetch_assoc($q_cek);
    $mac_target = $data_lama['mac_address'] ?? 'Unknown Device';

    // [B] Lakukan Update (Pakai Prepared Statement agar aman)
    $stmt = $conn->prepare("UPDATE devices SET device_password=?, condition_status=?, availability_status=? WHERE id_device=?");
    $stmt->bind_param("sssi", $pass, $cond, $stat, $id);
    
    if ($stmt->execute()) {
        // [C] Catat ke Log
        $detail_log = "Update status ketersediaan: $stat, Kondisi: $cond";
        catatLog($conn, $id_user_pelaku, $mac_target, 'Edit Perangkat', $detail_log);

        $_SESSION['flash_success'] = "Data berhasil diupdate!";
    } else {
        $_SESSION['flash_error'] = "Gagal Update: " . $conn->error;
    }
    
    header("Location: devices.php");
    exit;
}

// ----------------------------------------------------------------------
// 4. ACTION: TAMBAH DATA (CREATE)
// ----------------------------------------------------------------------
if (isset($_POST['simpan'])) {
    $mac    = strtoupper(trim($_POST['mac_address']));
    $pass   = $_POST['device_password'];
    $key    = $_POST['wifi_key'];
    $cond   = $_POST['condition_status'];
    $status = $_POST['availability_status'];

    // Validasi MAC
    if (!isValidMac($mac)) {
        $_SESSION['flash_error'] = "Format MAC Address salah! (Gunakan format XX:XX:XX:XX:XX:XX)";
        header("Location: devices.php");
        exit;
    }

    // Cek Duplikat
    $cek = mysqli_query($conn, "SELECT id_device FROM devices WHERE mac_address = '$mac'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['flash_error'] = "MAC Address $mac sudah terdaftar!";
        header("Location: devices.php");
        exit;
    }

    // Insert Data
    $stmt = $conn->prepare("INSERT INTO devices (mac_address, device_password, wifi_key, condition_status, availability_status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $mac, $pass, $key, $cond, $status);

    if ($stmt->execute()) {
        // [C] Catat ke Log
        catatLog($conn, $id_user_pelaku, $mac, 'Tambah Perangkat', "Menambahkan perangkat baru ($status)");

        $_SESSION['flash_success'] = "Data berhasil disimpan!";
    } else {
        $_SESSION['flash_error'] = "Gagal menyimpan: " . $conn->error;
    }
    header("Location: devices.php");
    exit;
}

// ----------------------------------------------------------------------
// 5. ACTION: HAPUS DATA (DELETE)
// ----------------------------------------------------------------------
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    // [A] Ambil MAC Address dulu sebelum dihapus (agar tahu apa yang dihapus)
    $q_cek = mysqli_query($conn, "SELECT mac_address FROM devices WHERE id_device='$id'");
    $data_hapus = mysqli_fetch_assoc($q_cek);
    $mac_deleted = $data_hapus['mac_address'] ?? 'Unknown ID';

    // [B] Hapus Data
    $stmt = $conn->prepare("DELETE FROM devices WHERE id_device = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // [C] Catat ke Log
        catatLog($conn, $id_user_pelaku, $mac_deleted, 'Hapus Perangkat', "Menghapus perangkat dari database permanen");

        $_SESSION['flash_success'] = "Data berhasil dihapus!";
    } else {
        $_SESSION['flash_error'] = "Gagal menghapus!";
    }
    
    header("Location: devices.php");
    exit;
}
?>