<?php
include "koneksi.php";

function validasi($data) {
    return trim($data);
}

// Mengambil data dari formulir
if (isset($_POST['simpan'])) {

    $kode = validasi($_POST['kode'] ?? '');
    $nis = validasi($_POST['nis'] ?? '');
    $nama = validasi($_POST['nama'] ?? '');
    $tahun = (int) ($_POST['tahun_angkatan'] ?? 0);

    // Validasi data
    if ($kode == "" || $nis == "" || $nama == "" || $tahun <= 0) {
        die("Semua data wajib diisi dengan benar.");
    }

    // Mengambil kompetensi berdasarkan kode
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

    // Memeriksa file foto
    if (!isset($_FILES['file_foto']) ||
        $_FILES['file_foto']['error'] != UPLOAD_ERR_OK) {
        die("Foto gagal diupload.");
    }

    $file = $_FILES['file_foto'];

    // Memeriksa jenis foto
    $info = getimagesize($file['tmp_name']);

    if ($info === false) {
        die("File bukan gambar yang valid.");
    }

    $format = [
        "image/jpeg" => "jpg",
        "image/png" => "png"
    ];

    if (!isset($format[$info['mime']])) {
        die("Format foto harus JPG, JPEG, atau PNG.");
    }

    // Memeriksa ukuran maksimal 2 MB
    if ($file['size'] > 2 * 1024 * 1024) {
        die("Ukuran foto maksimal 2 MB.");
    }

    // Membuat folder uploads jika belum ada
    $folder = __DIR__ . "/uploads/";

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    // Membuat nama file baru
    $nama_file = bin2hex(random_bytes(8)) .
                 "." . $format[$info['mime']];

    $lokasi_foto = $folder . $nama_file;

    // Memindahkan foto ke folder uploads
    if (!move_uploaded_file(
        $file['tmp_name'],
        $lokasi_foto
    )) {
        die("Foto gagal disimpan.");
    }

    // Menyimpan data ke tabel nama_kelas
    $sql = "INSERT INTO nama_kelas
            (kode, kompetensi, nis, nama, tahun_angkatan, file_foto)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    if (!$stmt) {
        unlink($lokasi_foto);
        die("Query gagal: " . mysqli_error($koneksi));
    }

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

    // Menjalankan query
    if (mysqli_stmt_execute($stmt)) {

        echo "<h2>Data berhasil disimpan!</h2>";
        echo "<a href='tambah_database.php'>Kembali</a>";

    } else {

        unlink($lokasi_foto);

        echo "Data gagal disimpan: " .
             htmlspecialchars(mysqli_stmt_error($stmt));

    }

    mysqli_stmt_close($stmt);

} else {

    echo "Formulir belum dikirim.";

}

mysqli_close($koneksi);

?>