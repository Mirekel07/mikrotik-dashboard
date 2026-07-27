<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'config/database.php';

$id_user = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'"));

// --- PROSES UPDATE PROFILE ---
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']); 
    $query_pass = ""; // Query tambahan jika password berubah
    $query_avatar = ""; // Query tambahan jika avatar berubah

    // 1. LOGIKA UPLOAD FOTO
    if (isset($_FILES['avatar_image']['name']) && $_FILES['avatar_image']['name'] != "") {
        $fileName = $_FILES['avatar_image']['name'];
        $fileTmp = $_FILES['avatar_image']['tmp_name'];
        $fileSize = $_FILES['avatar_image']['size'];
        $fileErr = $_FILES['avatar_image']['error'];
        
        // Ambil ekstensi file
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png'];

        // Validasi
        if (in_array($fileExt, $allowedExt)) {
            if ($fileErr === 0) {
                if ($fileSize < 2097152) { // Maksimal 2MB (2 * 1024 * 1024)
                    // Buat nama file unik (avatar_IDUSER_TIMESTAMP.ext)
                    $newFileName = "avatar_" . $id_user . "_" . time() . "." . $fileExt;
                    $uploadDest = 'assets/uploads/avatars/' . $newFileName;

                    // Pindahkan file
                    if(move_uploaded_file($fileTmp, $uploadDest)) {
                        // HAPUS FOTO LAMA JIKA ADA (Agar server tidak penuh)
                        if ($user['avatar'] && file_exists('assets/uploads/avatars/' . $user['avatar'])) {
                            unlink('assets/uploads/avatars/' . $user['avatar']);
                        }
                        // Siapkan query update
                        $query_avatar = ", avatar='$newFileName'";
                        // Update session avatar biar langsung berubah di topbar
                        $_SESSION['avatar'] = $newFileName; 
                    } else {
                       $upload_error = "Gagal memindahkan file ke folder upload.";
                    }
                } else {
                    $upload_error = "Ukuran file terlalu besar! Maksimal 2MB.";
                }
            } else {
                $upload_error = "Terjadi error saat upload file.";
            }
        } else {
            $upload_error = "Format file tidak didukung! Gunakan JPG, JPEG, atau PNG.";
        }
    }

    // 2. LOGIKA PASSWORD
    $pass_updated = false;
    if (!empty($_POST['new_password'])) {
        $old_pass_input = md5($_POST['old_password']);
        $new_pass_input = $_POST['new_password'];
        $confirm_pass   = $_POST['confirm_password'];

        if ($old_pass_input !== $user['password']) {
            $upload_error = "Password lama salah.";
        } elseif ($new_pass_input !== $confirm_pass) {
            $upload_error = "Konfirmasi password tidak cocok.";
        } else {
            $new_pass_hash = md5($new_pass_input);
            $query_pass = ", password='$new_pass_hash'";
            $pass_updated = true;
        }
    }

    // 3. EKSEKUSI UPDATE DATABASE (Jika tidak ada error upload)
    if (!isset($upload_error)) {
        // Gabungkan semua query
        $main_query = "UPDATE users SET full_name='$name', username='$username' $query_pass $query_avatar WHERE id_user='$id_user'";
        
        if (mysqli_query($conn, $main_query)) {
            $_SESSION['name'] = $name;
            $_SESSION['swal_icon'] = "success";
            $_SESSION['swal_title'] = "Profil Diperbarui!";
            $_SESSION['swal_text'] = ($pass_updated || $query_avatar) ? "Data, Foto, atau Password berhasil diubah." : "Data profil berhasil disimpan.";
            header("Location: profile.php");
            exit;
        } else {
            $upload_error = "Database Error: " . mysqli_error($conn);
        }
    }

    // Jika ada error selama proses (upload/password/db), tampilkan alert
    if (isset($upload_error)) {
        $_SESSION['swal_icon'] = "error";
        $_SESSION['swal_title'] = "Gagal!";
        $_SESSION['swal_text'] = $upload_error;
        header("Location: profile.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Profile & Akun - Telkom Reg 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .gradient-avatar { background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%); }
        /* Hover effect untuk area upload */
        .avatar-upload-group:hover .avatar-overlay { opacity: 1; }
    </style>
</head>
<body class="bg-gray-100 font-sans flex h-screen overflow-hidden">
    
    <?php include 'layout/sidebar.php'; ?>

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <?php include 'layout/topbar.php'; ?>
        
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            <div class="max-w-6xl mx-auto">
                <form action="" method="POST" id="profileForm" enctype="multipart/form-data">
                    
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-800">Pengaturan Akun</h2>
                        <p class="text-gray-500 text-sm">Kelola informasi profil dan foto Anda.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        
                        <div class="md:col-span-1">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative">
                                <div class="h-24 bg-gray-800 w-full"></div>
                                <div class="px-6 pb-6 text-center relative -mt-12">
                                    
                                    <div class="avatar-upload-group relative inline-block cursor-pointer group">
                                        <input type="file" name="avatar_image" id="avatarInput" class="hidden" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(event)">
                                        
                                        <div class="w-32 h-32 rounded-full border-4 border-white shadow-lg overflow-hidden bg-gray-200 flex items-center justify-center">
                                            <?php if($user['avatar'] && file_exists('assets/uploads/avatars/' . $user['avatar'])): ?>
                                                <img src="assets/uploads/avatars/<?= $user['avatar'] ?>" id="avatarPreview" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <div id="avatarInitial" class="w-full h-full gradient-avatar flex items-center justify-center text-white text-5xl font-bold">
                                                    <?= substr($user['full_name'], 0, 1) ?>
                                                </div>
                                                <img id="avatarPreview" class="w-full h-full object-cover hidden">
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="avatar-overlay absolute inset-0 bg-black bg-opacity-50 rounded-full flex items-center justify-center opacity-0 transition-opacity duration-300 group-hover:opacity-100" onclick="document.getElementById('avatarInput').click()">
                                            <i class="fas fa-camera text-white text-2xl"></i>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-2">Klik gambar untuk mengubah</div>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800 mt-4"><?= $user['full_name'] ?></h3>
                                    <p class="text-sm text-gray-500 mb-3">@<?= $user['username'] ?></p>
                                    <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wide text-red-800 bg-red-100 rounded-full uppercase border border-red-200"><?= $user['role'] ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                                <h4 class="text-sm uppercase tracking-wide text-gray-500 font-bold mb-4 border-b pb-2">Informasi Dasar</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fas fa-user"></i></span>
                                            <input type="text" name="full_name" value="<?= $user['full_name'] ?>" class="pl-10 w-full rounded-lg border-gray-300 border p-2.5 focus:ring-red-500 focus:border-red-500" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Username / Login ID</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fas fa-at"></i></span>
                                            <input type="text" name="username" value="<?= $user['username'] ?>" class="pl-10 w-full rounded-lg border-gray-300 border p-2.5 bg-gray-50" required>
                                        </div>
                                    </div>
                                </div>

                                <h4 class="text-sm uppercase tracking-wide text-gray-500 font-bold mb-4 border-b pb-2 mt-8">Keamanan & Password</h4>
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 text-sm text-yellow-800 flex items-start">
                                    <i class="fas fa-info-circle mt-1 mr-2"></i><div>Kosongkan jika tidak ingin mengubah password.</div>
                                </div>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Lama</label>
                                        <div class="relative">
                                            <input type="password" name="old_password" id="oldPass" class="w-full rounded-lg border-gray-300 border p-2.5 pr-10 focus:ring-red-500 focus:border-red-500">
                                            <button type="button" onclick="togglePass('oldPass')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                                            <div class="relative">
                                                <input type="password" name="new_password" id="newPass" class="w-full rounded-lg border-gray-300 border p-2.5 pr-10 focus:ring-red-500 focus:border-red-500" placeholder="Min 6 karakter">
                                                <button type="button" onclick="togglePass('newPass')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"><i class="fas fa-eye"></i></button>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Ulangi Password Baru</label>
                                            <div class="relative">
                                                <input type="password" name="confirm_password" id="confirmPass" class="w-full rounded-lg border-gray-300 border p-2.5 pr-10 focus:ring-red-500 focus:border-red-500">
                                                <button type="button" onclick="togglePass('confirmPass')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"><i class="fas fa-eye"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-8 flex justify-end items-center gap-4">
                                    <button type="button" onclick="window.location.reload()" class="text-gray-500 hover:text-gray-700 font-medium text-sm">Batal</button>
                                    <button type="submit" name="update_profile" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 flex items-center">
                                        <i class="fas fa-save mr-2"></i> Simpan Semua Perubahan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // 1. FUNGSI PREVIEW GAMBAR SEBELUM UPLOAD
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const preview = document.getElementById('avatarPreview');
                const initial = document.getElementById('avatarInitial');
                
                preview.src = reader.result;
                preview.classList.remove('hidden'); // Tampilkan tag img
                if(initial) initial.classList.add('hidden'); // Sembunyikan div inisial
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        // 2. Toggle Password (Sama seperti sebelumnya)
        function togglePass(id) {
            const input = document.getElementById(id);
            const icon = input.nextElementSibling.querySelector('i');
            input.type = input.type === "password" ? "text" : "password";
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }

        // 3. Validasi Client Side (Sama seperti sebelumnya)
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            const newPass = document.getElementById('newPass').value;
            const confirmPass = document.getElementById('confirmPass').value;
            const oldPass = document.getElementById('oldPass').value;
            if (newPass) {
                if (!oldPass) { e.preventDefault(); Swal.fire({icon:'warning', title:'Perhatian', text:'Isi Password Lama untuk mengubah password!'}); return; }
                if (newPass.length < 6) { e.preventDefault(); Swal.fire({icon:'warning', title:'Password Lemah', text:'Password baru minimal 6 karakter!'}); return; }
                if (newPass !== confirmPass) { e.preventDefault(); Swal.fire({icon:'error', title:'Tidak Cocok', text:'Konfirmasi password tidak sama!'}); return; }
            }
        });

        // 4. Feedback SweetAlert dari PHP Session
        <?php if(isset($_SESSION['swal_icon'])): ?>
            Swal.fire({
                icon: '<?= $_SESSION['swal_icon'] ?>',
                title: '<?= $_SESSION['swal_title'] ?>',
                text: '<?= $_SESSION['swal_text'] ?>',
                showConfirmButton: true
            });
            <?php unset($_SESSION['swal_icon']); unset($_SESSION['swal_title']); unset($_SESSION['swal_text']); ?>
        <?php endif; ?>
    </script>
</body>
</html>
