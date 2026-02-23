<?php
include 'koneksi.php';

$nim = isset($_GET['nim']) ? mysqli_real_escape_string($conn, $_GET['nim']) : '';

echo "<html><head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap' rel='stylesheet'>
        <style>
            body { 
                font-family: 'Inter', sans-serif; 
                background-color: #f3f4f6;
            }
        </style>
      </head><body>";

if (!empty($nim)) {
    $query = mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'");

    if ($query) {
        echo "<script>
            Swal.fire({
                title: 'Terhapus!',
                text: 'Data mahasiswa dengan NIM $nim telah berhasil dihapus.',
                icon: 'success',
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Tutup'
            }).then((result) => {
                window.location = 'admin.php';
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                title: 'Gagal!',
                text: 'Terjadi kesalahan saat menghapus data: " . mysqli_error($conn) . "',
                icon: 'error',
                confirmButtonColor: '#374151'
            }).then(() => {
                window.location = 'admin.php';
            });
        </script>";
    }
} else {
    echo "<script>
        Swal.fire({
            title: 'Oops!',
            text: 'NIM tidak ditemukan.',
            icon: 'warning',
            confirmButtonColor: '#f59e0b'
        }).then(() => {
            window.location = 'admin.php';
        });
    </script>";
}

echo "</body></html>";
?>