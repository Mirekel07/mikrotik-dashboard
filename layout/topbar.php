<?php
// Pastikan sesi dimulai jika belum (biasanya sudah di header/index, tapi untuk jaga-jaga)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. AMBIL ID USER DARI SESSION
// Cek: Apakah di file login.php Anda menyimpan session sebagai 'user_id', 'id_user', atau 'id'?
// Kode ini mencoba menebak. Jika masih error, ganti baris ini sesuai session login Anda.
$id_user_login = $_SESSION['user_id'] ?? $_SESSION['id_user'] ?? $_SESSION['id'] ?? 0;

// 2. QUERY KE DATABASE (Sesuai kolom di Screenshot: full_name, avatar, role)
// Kita gunakan id_user sebagai kunci pencarian
$query_user_topbar = mysqli_query($conn, "SELECT full_name, avatar, role FROM users WHERE id_user = '$id_user_login'");
$data_user_topbar = mysqli_fetch_assoc($query_user_topbar);

// 3. SIAPKAN VARIABEL TAMPILAN
// Ambil dari database. Jika kosong, ambil dari session. Jika kosong juga, pakai default.
$nama_tampil = $data_user_topbar['full_name'] ?? $_SESSION['name'] ?? 'Administrator';
$role_tampil = $data_user_topbar['role'] ?? 'User';
$foto_tampil = $data_user_topbar['avatar'] ?? ''; // Nama file foto (misal: avatar_1_xyz.jpg)

// Path folder upload (Sesuaikan jika folder Anda bukan 'uploads/')
$path_foto = 'uploads/' . $foto_tampil;
?>

<header class="flex justify-between items-center py-4 px-6 bg-white border-b-4 border-red-600 shadow-sm">
    <div class="flex items-center">
        <button class="text-gray-500 focus:outline-none lg:hidden">
            <i class="fas fa-bars"></i>
        </button>
        
        <h2 class="text-xl font-semibold text-gray-800 ml-4">
            <?php 
                if($current_page == 'index.php') echo "Dashboard Overview";
                elseif($current_page == 'devices.php') echo "Master Data Perangkat";
                elseif($current_page == 'transactions.php') echo "Riwayat Transaksi";
                elseif($current_page == 'reports.php') echo "Laporan & Export Data";
                elseif($current_page == 'profile.php') echo "Profil Saya";
                else echo "Panel Admin";
            ?>
        </h2>
    </div>

    <div class="flex items-center gap-4">
        <div class="text-right">
            <div class="text-sm font-bold text-gray-800"><?= htmlspecialchars($nama_tampil); ?></div>
            <div class="text-xs text-gray-500 uppercase tracking-wider"><?= htmlspecialchars($role_tampil); ?></div>
        </div>

        <?php 
            // Cek apakah ada file foto di database DAN file fisiknya ada di folder
            if (!empty($foto_tampil) && file_exists($path_foto)) : 
        ?>
            <img src="<?= $path_foto ?>" alt="Profile" class="h-10 w-10 rounded-full object-cover border border-gray-300">
        
        <?php else : ?>
            
            <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold border border-gray-300">
                <?= substr($nama_tampil, 0, 1); ?>
            </div>

        <?php endif; ?>
    </div>
</header>           