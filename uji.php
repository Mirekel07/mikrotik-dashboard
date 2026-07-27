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