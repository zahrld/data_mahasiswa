<?php
include 'koneksi.php';
$nim = $_GET['nim'];
$nim = mysqli_real_escape_string($conn, $nim);
$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$d = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f0f2f5] min-h-screen flex items-center justify-center p-6">

    <div class="bg-white w-full max-w-[500px] rounded-[24px] shadow-2xl overflow-hidden">
        
        <div class="px-8 pt-8 pb-4 flex justify-between items-center">
            <h2 class="text-xl font-bold text-[#1e293b]">Edit Data Mahasiswa</h2>
            <a href="admin.php" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </a>
        </div>

        <form action="update.php" method="POST" class="px-8 pb-8 space-y-5">
            <input type="hidden" name="nim_lama" value="<?php echo $d['nim']; ?>">

            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1 ml-1">NIM (Tidak dapat diubah)</label>
                <input type="text" name="nim" value="<?php echo $d['nim']; ?>" readonly 
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-gray-400 font-medium focus:outline-none cursor-not-allowed">
            </div>

            <div>
                <input type="text" name="nama" value="<?php echo htmlspecialchars($d['nama']); ?>" 
                    placeholder="Nama Lengkap"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition-all placeholder:text-gray-300">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <select name="gender" class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition-all appearance-none text-gray-700">
                        <option value="Laki-laki" <?php echo ($d['gender'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php echo ($d['gender'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div>
                    <input type="number" name="usia" value="<?php echo $d['usia']; ?>" 
                        placeholder="Usia"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition-all placeholder:text-gray-300">
                </div>
            </div>

            <div>
                <input type="date" name="tanggal_lahir" value="<?php echo $d['tanggal_lahir']; ?>" 
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition-all text-gray-700">
            </div>

            <div>
                <textarea name="alamat" rows="3" placeholder="Alamat Lengkap"
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition-all placeholder:text-gray-300"><?php echo $d['alamat']; ?></textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-[#2563eb] text-white py-4 rounded-xl font-semibold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 active:scale-[0.98]">
                    Simpan Perubahan
                </button>
                <a href="admin.php" class="block text-center text-gray-400 mt-4 text-sm font-medium hover:text-gray-600 transition-colors">Batal</a>
            </div>
        </form>
    </div>

</body>
</html>