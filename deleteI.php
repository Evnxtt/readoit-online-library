<?php
    include "koneksi.php";
    $id_account = $_GET['id_account'];
    $ambilData = mysqli_query($koneksi, "DELETE FROM account WHERE id_account='$id_account'");
    echo "<meta http-equiv='refresh' content='1;url=http://localhost/readoit/MAdminI.php'>";
?>