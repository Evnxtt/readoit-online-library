<?php
    include "koneksi.php";
    $id_buku = $_GET['id_buku'];
    $ambilData = mysqli_query($koneksi, "DELETE FROM buku_umum WHERE id_buku='$id_buku'");
    echo "<meta http-equiv='refresh' content='1;url=http://localhost/readoit/MOperatorU.php'>";
?>