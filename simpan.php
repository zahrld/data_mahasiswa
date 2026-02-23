<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim           = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama          = mysqli_real_escape_string($conn, $_POST['nama']);
    $alamat        = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $gender        = mysqli_real_escape_string($conn, $_POST['gender']);
    $usia          = mysqli_real_escape_string($conn, $_POST['usia']);

    $sql = "INSERT INTO mahasiswa (nim, nama, alamat, tanggal_lahir, gender, usia) 
            VALUES ('$nim', '$nama', '$alamat', '$tanggal_lahir', '$gender', '$usia')";

    echo "<html><head>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap' rel='stylesheet'>
            <style>body { font-family: 'Inter', sans-serif; }</style>
            </head><body>";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'Data Mahasiswa baru telah tersimpan.',
                icon: 'success',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Oke'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = 'admin.php';
                }
            });
        </script>";
    } else {
        echo "<script>
            Swal.fire({
                title: 'Error!',
                text: '" . mysqli_error($conn) . "',
                icon: 'error',
                confirmButtonColor: '#dc2626'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
    echo "</body></html>";
}
?>