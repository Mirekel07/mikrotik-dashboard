<?php
session_start();
include 'config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: reports.php"); exit; 
}

if (isset($_POST['import'])) {
    
    $fileName = $_FILES['file_csv']['tmp_name'];

    if ($_FILES['file_csv']['size'] > 0) {
        
        $file = fopen($fileName, "r");
        
        // ARRAY UNTUK MENAMPUNG LOG DETAIL
        $log_details = [
            'success' => [], // Data yang berhasil masuk
            'failed' => []   // Data gagal beserta alasannya
        ];
        
        fgetcsv($file); // Skip Header

        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            
            // CLEANING
            $mac_raw = strtoupper($column[0]);
            $mac = str_replace(' ', '', $mac_raw);
            $pass = !empty($column[1]) ? $column[1] : 'admin';
            $key  = !empty($column[2]) ? $column[2] : '-';

            // Kondisi & Status Logic
            $input_cond = isset($column[3]) ? ucfirst(strtolower(trim($column[3]))) : 'Baru';
            $valid_conditions = ['Baru', 'Refurbish', 'Repair', 'Dismantle'];
            $condition = in_array($input_cond, $valid_conditions) ? $input_cond : 'Baru';

            $input_status = isset($column[4]) ? strtolower(trim($column[4])) : 'in_stock';
            if ($input_status == 'terpasang' || $input_status == 'deployed') $status = 'Deployed';
            elseif ($input_status == 'maintenance' || $input_status == 'mtc') $status = 'Maintenance';
            else $status = 'In_Stock';
            
            // VALIDASI & INSERT
            if (preg_match('/^([0-9A-F]{2}:){5}[0-9A-F]{2}$/', $mac)) {
                try {
                    // 1. Insert Device
                    $sql = "INSERT INTO devices (mac_address, device_password, wifi_key, condition_status, availability_status) 
                            VALUES ('$mac', '$pass', '$key', '$condition', '$status')";
                    mysqli_query($conn, $sql);

                    // 2. Insert Transaction Log (Initial Import)
                    $new_id = mysqli_insert_id($conn);
                    $uid = $_SESSION['user_id'];
                    $t_date = date('Y-m-d');
                    mysqli_query($conn, "INSERT INTO transactions (id_user, id_device, transaction_type, transaction_date, notes) VALUES ('$uid', '$new_id', 'Check_In', '$t_date', 'Import CSV')");
                    
                    // CATAT KE LOG SUKSES
                    $log_details['success'][] = $mac;
                    
                } catch (mysqli_sql_exception $e) {
                    // CATAT KE LOG GAGAL
                    $reason = ($e->getCode() == 1062) ? "Duplikat (Sudah Ada)" : "Error Database";
                    $log_details['failed'][] = ['mac' => $mac, 'reason' => $reason];
                }
            } else {
                // CATAT LOG GAGAL FORMAT
                $log_details['failed'][] = ['mac' => $mac_raw, 'reason' => "Format MAC Salah"];
            }
        }
        fclose($file);

        // --- SIMPAN RIWAYAT IMPORT KE DATABASE (JSON) ---
        $json_details = mysqli_real_escape_string($conn, json_encode($log_details));
        $user_id = $_SESSION['user_id'];
        $type_text = "Import Aset CSV";
        
        // Simpan ke report_logs dengan detail JSON
        mysqli_query($conn, "INSERT INTO report_logs (id_user, report_type, details) VALUES ('$user_id', '$type_text', '$json_details')");

        // --- FEEDBACK USER ---
        $count_ok = count($log_details['success']);
        $count_fail = count($log_details['failed']);

        if ($count_ok > 0) {
            $_SESSION['swal_icon'] = "success";
            $_SESSION['swal_title'] = "Import Selesai";
            $_SESSION['swal_text'] = "Berhasil: $count_ok data. Gagal: $count_fail data. Cek riwayat untuk detail.";
        } else {
            $_SESSION['swal_icon'] = "error";
            $_SESSION['swal_title'] = "Gagal Total";
            $_SESSION['swal_text'] = "Tidak ada data yang masuk. Cek format CSV Anda.";
        }

    } else {
        $_SESSION['swal_icon'] = "warning";
        $_SESSION['swal_title'] = "File Kosong";
        $_SESSION['swal_text'] = "Silakan upload file CSV yang valid.";
    }
}

header("Location: reports.php");
?>