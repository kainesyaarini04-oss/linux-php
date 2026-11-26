<?php
$conn = mysqli_connect("localhost", "root", "", "kainesya_ujian");

if (isset($_GET['kode']) && $_GET['kode'] != "") {
    $kode = $_GET['kode'];
    $sql = "SELECT * FROM nama_kelas WHERE kode='$_GET[kode]'";
} else {
    $sql = "SELECT * FROM nama_kelas";
}
$res = mysqli_query($conn, $sql);
if (!$res) {
    die("Query error: " . mysqli_error($conn));
}
?>

<table border='1'>
    <tr>
        <th>no</th>
        <th>kode</th>
        <th>kompetensi</th>
        <th>nis</th>
        <th>nama</th>
        <th>tahun_angkatan</th>
        <th>file_foto</th>
    </tr>
    <?php
    $no = 1;
    while ($row = mysqli_fetch_array($res)) {
        $tahun = $row['tahun_angkatan'] ?? $row['angkatan'] ?? $row['tahun'] ?? $row['thn_angkatan'] ?? '';
        $komp  = $row['kompetensi'] ?? $row['komptensi'] ?? '';
    ?>
    <tr>
        <td align="center"><?= $no++; ?></td>
        <td align="center"><?= $row['kode']; ?></td>
        <td align="center"><?= $komp; ?></td>
        <td align="center"><?= $row['nis']; ?></td>
        <td align="center"><?= $row['nama']; ?></td>
        <td align="center"><?= $tahun; ?></td>
        <td align="center"><?= $row['file_foto']; ?></td>
    </tr>
    <?php } ?>
</table>