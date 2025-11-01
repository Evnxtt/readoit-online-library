<?php 
session_start();
require 'InputfunctionsU.php';

if(!isset ($_SESSION['nama'])){
	header ("location: index.php");
	}else{

 ?>



<?=template_header('Create')?>

<div class="content update">
	<h2>Tambah Buku Umum</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="id">Id Akun</label>
        <label for="nama">Nama </label>
        <input type="text" name="id" placeholder="Auto" id="id" disabled>
        <input type="text" name="nama" id="nama">
        <label for="jumlah">No.HP</label>
        <label for="rating">Umur</label>
        <input type="text" name="no" id="jumlah">
        <input type="text" name="umur " id="rating">
        <label for="sampul">Email</label>
        <label for="tanggal">Password</label>
        <input type="email" name="email" id="sampul">
        <input type="password" name="password"date id="tanggal">
        <label for="file">Kategori</label>
        <label for="file"></label>
        <select name="kategori" id="kategori">
            <option selected disabled>Silahkan Pilih Kategori</option>
            <option value="Anak">Kategori Anak</option>
            <option value="Umum">Kategori Umum</option>
            <option value="Admin">Kategori Admin</option>
            <option value="Operator">Kategori Operator</option>
          </select>
        <input type="submit" value="Tambah Akun" name="registrasi">
        <?php

include 'koneksi.php';

if(isset($_POST['registrasi'])){
    mysqli_query($koneksi,"insert into account set
    nama = '$_POST[nama]',
    no = '$_POST[no]',
    umur = '$_POST[umur]',
    email = '$_POST[email]',
    password = '$_POST[password]',
    kategori = '$_POST[kategori]'
    ");

    echo "
    <script>
    alert('Registrasi Berhasil');
    document.location.href = 'MAdminI.php';
    </script>";
}

?>
    </form>
</div>

<?=template_footer()?>
<?php } ?>