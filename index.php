<?php 
include 'koneksi.php'; 
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$total_mhs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mahasiswa"))['total'];
$total_l = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mahasiswa WHERE gender='Laki-laki'"))['total'];
$total_p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM mahasiswa WHERE gender='Perempuan'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#1E293B]">

    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 p-2 rounded-lg text-white font-bold text-xl tracking-tighter">PD</div>
                <h1 class="font-bold text-gray-800 text-lg hidden md:block">Manajemen Data Mahasiswa</h1>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <p class="text-center text-sm text-slate-500 font-semibold uppercase tracking-wider mb-1">Total Mahasiswa</p>
                    <h3 class="text-center text-4xl font-black text-slate-900"><?php echo $total_mhs; ?></h3>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center border-l-4 border-l-indigo-500">
                    <p class="text-center text-sm text-slate-500 font-semibold uppercase mb-1">Laki-Laki</p>
                    <h3 class="text-center text-3xl font-black text-indigo-600"><?php echo $total_l; ?></h3>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center border-l-4 border-l-pink-500">
                    <p class="text-center text-sm text-slate-500 font-semibold uppercase mb-1">Perempuan</p>
                    <h3 class="text-center text-3xl font-black text-pink-600"><?php echo $total_p; ?></h3>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Sebaran Gender</h4>
                <div class="w-40 h-40">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900 mb-4">Pencarian Data</h2>
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <form action="" method="GET" class="flex flex-col md:flex-row gap-3">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Masukkan NIM atau Nama..." 
                               class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all outline-none">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-10 py-3 rounded-xl transition-all shadow-md shadow-blue-100">
                        Cari
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b border-slate-50 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Daftar Mahasiswa Terdaftar</h3>
                <?php if($search): ?>
                    <span class="text-xs bg-amber-50 text-amber-600 px-3 py-1 rounded-full border border-amber-100 italic">Hasil pencarian untuk: "<?php echo htmlspecialchars($search); ?>"</span>
                <?php endif; ?>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-slate-400 text-[11px] uppercase tracking-[0.15em] font-black">
                            <th class="p-5">Profil Mahasiswa</th>
                            <th class="p-5">Jenis Kelamin</th>
                            <th class="p-5">Keterangan Usia</th>
                            <th class="p-5 text-center">Alamat</th>
                            <th class="p-5 text-center">Tanggal Lahir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim LIKE '%$search%' OR nama LIKE '%$search%' ORDER BY nim DESC");
                        
                        if (mysqli_num_rows($query) > 0) {
                            while ($data = mysqli_fetch_array($query)) {
                        ?>
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="p-5">
                                    <div class="flex items-center gap-4">
                                        <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center font-bold shadow-sm">
                                            <?php echo strtoupper(substr($data['nama'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900"><?php echo $data['nama']; ?></p>
                                            <p class="text-sm text-slate-400 font-medium">NIM. <?php echo $data['nim']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-5 text-sm">
                                    <div class="flex items-center gap-2">
                                        <div class="h-2 w-2 rounded-full <?php echo $data['gender'] == 'Laki-laki' ? 'bg-indigo-500' : 'bg-pink-500'; ?>"></div>
                                        <span class="font-semibold text-slate-700"><?php echo $data['gender'] == 'Laki-laki' ? 'Laki-laki' : 'Perempuan'; ?></span>
                                    </div>
                                </td>
                                <td class="p-5">
                                    <p class="text-sm text-slate-600 font-bold"><?php echo $data['usia']; ?> Tahun</p>
                                </td>
                                <td class="p-5 text-center">
                                    <p class="text-sm text-slate-600 font-medium"><?php echo $data['alamat']; ?></p>
                                </td>
                                <td class="p-5 text-center">
                                    <p class="text-sm text-slate-600 font-medium"><?php echo $data['tanggal_lahir']; ?></p>
                                </td>
                            </tr>
                        <?php 
                            } 
                        } else { 
                        ?>
                            <tr>
                                <td colspan="3" class="p-20 text-center">
                                    <p class="text-slate-400 italic">Data tidak ditemukan.</p>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <footer class="mt-16 text-center border-t border-slate-200 pt-8 pb-10">
            <p class="text-slate-400 text-xs font-medium uppercase tracking-widest">&copy; 2026 Data Mahasiswa</p>
            <a href="admin.php" class="text-blue-600 hover:underline text-sm font-small mt-2 inline-block">Akses Admin</a>     
        </footer>
    </main>
    <script>
    const ctx = document.getElementById('genderChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [<?php echo (int)$total_l; ?>, <?php echo (int)$total_p; ?>],
                backgroundColor: ['#6366f1', '#ec4899'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            cutout: '75%',
            plugins: {
                legend: { display: false }
            }
        }
    });
    </script>
</body>
</html>