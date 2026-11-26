<?php
$conn = mysqli_connect("localhost", "root", "", "kainesya_ujian");

if (isset($_GET['kode']) && $_GET['kode'] != "") {
    $kode = $_GET['kode'];
    $sql = "SELECT * FROM nama_kelas WHERE kode='$kode'";
} else {
    $sql = "SELECT * FROM nama_kelas";
}

$res = mysqli_query($conn, $sql);

if (!$res) {
    die("Query error: " . mysqli_error($conn));
}
?>

<html>
<head>
    <title>Data Sekolah</title>
</head>
<body>

<table border="1" width="100%">

    <tr>
        <td colspan="2" align="center">
            <h2>DATA SEKOLAH</h2>
        </td>
    </tr>

    <tr>
        <td width="20%" valign="top">
            <?php include "kel_kompetensi.php"; ?>
        </td>

        <td width="80%" valign="top">

            <table border="1" width="100%">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Kompetensi</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Tahun Angkatan</th>
                    <th>File Foto</th>
                </tr>

                <?php
                $no = 1;

                while ($row = mysqli_fetch_array($res)) {

                    echo "
                    <tr>
                        <td>".$no++."</td>
                        <td>".$row[1]."</td>
                        <td>".$row[2]."</td>
                        <td>".$row[3]."</td>
                        <td>".$row[4]."</td>
                        <td>".$row[5]."</td>
                        <td>".$row[6]."</td>
                    </tr>
                    ";
                }
                ?>

            </table>

        </td>
    </tr>

</table>

</body>
</html>