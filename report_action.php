<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$type = $_GET['type'] ?? '';
$user_id = $_SESSION['user_id'];
$date = date('Y-m-d_H-i');

// 1. LOGIKA EXPORT TRANSAKSI
if ($type == 'transactions') {
    $filename = "Laporan_Transaksi_$date.csv";
    
    // Catat Log
    mysqli_query($conn, "INSERT INTO report_logs (id_user, report_type) VALUES ('$user_id', 'Riwayat Transaksi')");

    // Set Header Browser untuk Download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');
    
    // Header Kolom CSV
    fputcsv($output, array('No', 'Tanggal', 'User', 'Tipe', 'MAC Address', 'Keterangan'));

    // Ambil Data
    $query = "SELECT t.transaction_date, u.full_name, t.transaction_type, d.mac_address, t.notes 
              FROM transactions t 
              JOIN users u ON t.id_user = u.id_user 
              JOIN devices d ON t.id_device = d.id_device 
              ORDER BY t.transaction_date DESC";
    $result = mysqli_query($conn, $query);

    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array(
            $no++, 
            $row['transaction_date'], 
            $row['full_name'], 
            $row['transaction_type'], 
            $row['mac_address'], 
            $row['notes']
        ));
    }
    fclose($output);
    exit;
}

// 2. LOGIKA EXPORT ASET (DEVICES)
if ($type == 'devices') {
    $filename = "Data_Master_Aset_$date.csv";
    
    mysqli_query($conn, "INSERT INTO report_logs (id_user, report_type) VALUES ('$user_id', 'Data Aset Mikrotik')");

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $output = fopen('php://output', 'w');
    
    // Header Kolom (Sesuai Struktur Excel Anda)
    fputcsv($output, array('MAC Address', 'Password', 'Wifi Key', 'Tipe', 'Kondisi', 'Status'));

    $query = "SELECT * FROM devices ORDER BY id_device DESC";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array(
            $row['mac_address'],
            $row['device_password'],
            $row['wifi_key'],
            $row['device_type'],
            $row['condition_status'],
            $row['availability_status']
        ));
    }
    fclose($output);
    exit;
}
?>