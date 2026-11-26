<?php

$link = mysqli_connect("localhost", "root", "", "kainesya_ujian");
  
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$sql = "DELETE FROM nama_kelas WHERE no = 5";

if (mysqli_query($link, $sql)) {
    if (mysqli_affected_rows($link)) {
        echo "Data berhasil dihapus!";
    } else {
        echo "Data dengan nomor 5 tidak ditemukan.";
    }
} else {
    echo "Error: " . mysqli_error($link);
}

mysqli_close($link);
?>