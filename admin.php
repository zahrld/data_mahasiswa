<?php 
include 'koneksi.php'; 
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Manajemen Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <header class="bg-white border-b border-slate-200 py-6 mb-8">
        <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <div class="bg-blue-600 p-2 rounded-lg shadow-blue-200 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold tracking-tight text-slate-800">Manajemen Data Mahasiswa</h1>
            </div>
            <a href="index.php" class="flex items-center gap-2 text-blue-600 hover:text-blue-700 font-semibold text-sm transition-colors">
                <span>Lihat Data Publik</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-4 pb-12">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <form action="" method="GET" class="relative w-full md:w-[600px]"> 
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                        autocomplete="off" placeholder="Cari NIM/Nama..." 
                        class="w-full pl-12 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all shadow-sm">
                    
                    <span class="absolute left-4 top-3 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                </form>

                <button onclick="toggleModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-blue-100 transition-all flex items-center gap-2 whitespace-nowrap">
                    <span class="text-xl">+</span> Tambah
                </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr class="text-slate-500 uppercase text-[11px] font-bold tracking-widest">
                            <th class="p-5">Identitas</th>
                            <th class="p-5 text-center">Gender</th>
                            <th class="p-5">Usia</th>
                            <th class="p-5">Alamat</th>
                            <th class="p-5">Tanggal Lahir</th>
                            <th class="p-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim LIKE '%$search%' OR nama LIKE '%$search%' ORDER BY nim DESC");
                        if(mysqli_num_rows($query) > 0) {
                            while($d = mysqli_fetch_array($query)) {
                        ?>
                        <tr class="hover:bg-slate-50/50 transition-all">
                            <td class="p-5">
                                <div class="font-bold text-slate-900"><?php echo $d['nama']; ?></div>
                                <div class="text-xs text-slate-400 font-mono mt-1 uppercase tracking-tighter"><?php echo $d['nim']; ?></div>
                            </td>
                            <td class="p-5 text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase <?php echo ($d['gender'] == 'L' || $d['gender'] == 'Laki-laki') ? 'bg-indigo-50 text-indigo-600' : 'bg-pink-50 text-pink-600'; ?>">
                                    <?php echo ($d['gender'] == 'L' || $d['gender'] == 'Laki-laki') ? 'L' : 'P'; ?>
                                </span>
                            </td>
                            <td class="p-5 text-slate-600 font-medium"><?php echo $d['usia']; ?> thn</td>
                            <td class="p-5">
                                <div class="text-slate-600 truncate max-w-[150px]"><?php echo $d['alamat']; ?></div>
                            </td>
                            <td class="p-5">
                                <div class="text-slate-600 font-medium"><?php echo date('d-m-Y', strtotime($d['tanggal_lahir'])); ?></div>
                            </td>
                            <td class="p-5">
                                <div class="flex justify-center gap-2">
                                    <a href="edit.php?nim=<?php echo $d['nim']; ?>" class="bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white px-4 py-2 rounded-xl text-xs font-bold transition-all">Edit</a>
                                    <a href="hapus.php?nim=<?php echo $d['nim']; ?>" onclick="return confirm('Hapus data ini?')" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-4 py-2 rounded-xl text-xs font-bold transition-all">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php } } else { ?>
                            <tr><td colspan="5" class="p-10 text-center text-slate-400 italic">Data tidak ditemukan...</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="modalTambah" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800 tracking-tight">Tambah Data Baru</h3>
                <button onclick="toggleModal()" class="text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>
            </div>
            <form action="simpan.php" method="POST" class="p-8 space-y-5">
                <div class="grid grid-cols-1 gap-4">
                    <input type="text" name="nim" placeholder="NIM" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    <input type="text" name="nama" placeholder="Nama Lengkap" required class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <select name="gender" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                    <input type="number" name="usia" placeholder="Usia" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>
                <input type="date" name="tanggal_lahir" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                <textarea name="alamat" placeholder="Alamat Lengkap" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all min-h-[80px]"></textarea>
                
                <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 transition-all">
                    Simpan Mahasiswa
                </button>
            </form>
        </div>
    </div>

    <script>
        function toggleModal() {
            const modal = document.getElementById('modalTambah');
            modal.classList.toggle('hidden');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalTambah');
            if (event.target == modal) { toggleModal(); }
        }
    </script>
</body>
</html>