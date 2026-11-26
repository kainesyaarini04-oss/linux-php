<?php
$link = mysqli_connect("localhost", "root", "", "kainesya_ujian");
  
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
  
// Attempt select query execution
$sql = "SELECT * FROM kategori_kelompok";
if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result)){
        echo "<table>";
        while($row = mysqli_fetch_array($result)){
            echo "<tr>";
                echo "<td>";
                echo "<a href='?kode=".$row[1]. "'>". $row['kompetensi'] ."</a> <br>";
                echo "</td>";
                
            echo "</tr>";
        }
        echo "</table>";
        // Free result set
        mysqli_free_result($result);
    } else{
        echo "No records matching your query were found.";
    }
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}
  
// Close connection
mysqli_close($link);
?>