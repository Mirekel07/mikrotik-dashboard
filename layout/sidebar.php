    <?php
// Mendapatkan nama file saat ini (misal: index.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="w-64 bg-gray-900 text-white flex flex-col flex-shrink-0 transition-all duration-300">
    <div class="h-16 flex items-center justify-center border-b border-gray-800 bg-gray-900">
        <div class="text-center font-bold text-xl tracking-wider">
            INVENTARIS <span class="text-red-600">TELKOM</span>
        </div>
    </div>

    <nav class="flex-1 px-2 py-4 space-y-2 overflow-y-auto">
        <a href="index.php" class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 
           <?= $current_page == 'index.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-home w-6"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="devices.php" class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 
           <?= $current_page == 'devices.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-server w-6"></i>
            <span class="font-medium">Data Perangkat</span>
        </a>

        <a href="transactions.php" class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 
           <?= $current_page == 'transactions.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-exchange-alt w-6"></i>
            <span class="font-medium">Transaksi</span>
        </a>

        <a href="reports.php" class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 
           <?= $current_page == 'reports.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <i class="fas fa-file-csv w-6"></i>
            <span class="font-medium">Laporan</span>
        </a>

        <a href="profile.php" class="flex items-center px-4 py-3 rounded-lg transition-colors duration-200 
            <?= $current_page == 'profile.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
                <i class="fas fa-user-cog w-6"></i>
                <span class="font-medium">Profile & Akun</span>
        </a>
    </nav>

    <div class="p-4 border-t border-gray-800">
        <a href="logout.php" class="flex items-center px-4 py-2 text-gray-400 hover:text-white hover:bg-red-700 rounded transition-colors duration-200">
            <i class="fas fa-sign-out-alt w-6"></i>
            <span class="font-medium">Logout</span>
        </a>
    </div>
</div>