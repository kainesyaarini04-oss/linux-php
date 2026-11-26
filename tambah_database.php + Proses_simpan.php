<?php
$koneksi = mysqli_connect("localhost", "root", "", "kainesya_ujian");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil daftar kompetensi dari database
$query = mysqli_query($koneksi, "SELECT * FROM nama_kelas");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Siswa</title>
    
    <style> body {
        background-image: url('img_mountains.jpg');
        background-size: cover;
        background-position: center;
    } </style>
</head>
<body>

<h2>Input Data Siswa</h2>

<form action="proses_simpan.php" method="POST"
      enctype="multipart/form-data">

    <table cellpadding="8">

        <tr>
            <td>Masukan Kompetensi</td>
            <td>
                <select name="kode" required>
                    <option value="">-- Pilih Kompetensi --</option>

                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                        <option value="<?php echo $row['kode']; ?>">
                            <?php echo $row['kompetensi']; ?>
                        </option>
                    <?php } ?>

                </select>
            </td>
        </tr>

        <tr>
            <td>Masukan Nis</td>
            <td>
                <input type="text" name="nis" required>
            </td>
        </tr>

        <tr>
            <td>Masukan Nama</td>
            <td>
                <input type="text" name="nama" required>
            </td>
        </tr>

        <tr>
            <td>Masukan Tahun Angkatan</td>
            <td>
                <input type="number" name="tahun_angkatan" required>
            </td>
        </tr>

        <tr>
            <td>Upload File Foto</td>
            <td>
                <input type="file" name="file_foto"
                       accept=".jpg,.jpeg,.png" required>
            </td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <button type="submit" name="simpan">Simpan</button>
            </td>
        </tr>

    </table>

</form>

</body>
</html>

<?php
mysqli_close($koneksi);
?>

<?php
// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "kainesya_ujian");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Function untuk validasi data
function validasi($data) {
    return htmlspecialchars(trim($data));
}

// Mengambil data dari formulir
if (isset($_POST['simpan'])) {

    $kode = validasi($_POST['kode']);
    $nis = validasi($_POST['nis']);
    $nama = validasi($_POST['nama']);
    $tahun = (int) $_POST['tahun_angkatan'];

    // Validasi data
    if ($kode == "" || $nis == "" || $nama == "" || $tahun <= 0) {
        die("Semua data wajib diisi dengan benar.");
    }

    // Mengambil nama kompetensi berdasarkan kode
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT kompetensi FROM kategori_kelompok WHERE kode = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $kategori = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if (!$kategori) {
        die("Kompetensi tidak ditemukan.");
    }

    $kompetensi = $kategori['kompetensi'];

    // Proses upload foto
    if (!isset($_FILES['file_foto']) ||
        $_FILES['file_foto']['error'] != 0) {
        die("Foto gagal diupload.");
    }

    $file = $_FILES['file_foto'];
    $ekstensi = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    // Validasi format foto
    $format = ['jpg', 'jpeg', 'png'];

    if (!in_array($ekstensi, $format)) {
        die("Format foto harus JPG, JPEG, atau PNG.");
    }

    // Validasi ukuran maksimal 2 MB
    if ($file['size'] > 2 * 1024 * 1024) {
        die("Ukuran foto maksimal 2 MB.");
    }

    // Membuat nama file baru
    $nama_file = uniqid("foto_") . "." . $ekstensi;

    // Memindahkan foto ke folder uploads
    if (!move_uploaded_file(
        $file['tmp_name'],
        "uploads/" . $nama_file
    )) {
        die("Foto gagal disimpan.");
    }

    // Menyimpan data ke tabel nama_kelas
    $sql = "INSERT INTO nama_kelas
            (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssis",
        $kode,
        $kompetensi,
        $nis,
        $nama,
        $tahun,
        $nama_file
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Data berhasil disimpan!";
        echo "<br><a href='tambah_database.php'>Kembali</a>";
    } else {
        unlink("uploads/" . $nama_file);
        echo "Data gagal disimpan: " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($koneksi);
?>