<?php
// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "kainesya_ujian");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil semua data siswa
$sql = "SELECT * FROM nama_kelas ORDER BY no ASC";
$data = mysqli_query($koneksi, $sql);

if (!$data) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tampil Modify Database</title>
</head>
<body>

<h2>Tampil Data Siswa</h2>

<table border="1" cellpadding="8" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Kompetensi</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Tahun Angkatan</th>
        <th>File Foto</th>
        <th>Modify</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($data)) { ?>

    <tr>
        <td><?php echo htmlspecialchars($row['no']); ?></td>

        <td><?php echo htmlspecialchars($row['kode']); ?></td>

        <td><?php echo htmlspecialchars($row['kompetensi']); ?></td>

        <td><?php echo htmlspecialchars($row['nis']); ?></td>

        <td><?php echo htmlspecialchars($row['nama']); ?></td>

        <td><?php echo htmlspecialchars($row['tahun_angkatan']); ?></td>

        <td><?php echo htmlspecialchars($row['file_foto']); ?></td>

        <td>
            <a href="delete.php?id=<?php echo (int)$row['no']; ?>"
               onclick="return confirm('Yakin ingin menghapus data ini?')">
               Delete
            </a>
        </td>
    </tr>

    <?php } ?>

</table>
</html>

<?php
mysqli_close($koneksi);
?>