<?php
    include "functionsAdmin.php";
    session_start();
    $id_account = $_GET['id_account'];
    $ambilData = mysqli_query($koneksi, "SELECT * FROM account WHERE id_account='$id_account'");
    $data=mysqli_fetch_array($ambilData);

    if(!isset ($_SESSION['nama'])){
      header ("location: index.php");
      }else{
?>



<?=template_header('Create')?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css"> 

<div class="content update">
	<h2>Tambah Buku Anak</h2>
    <form action="" method="post" enctype="multipart/form-data">
    <label for="id">Id Akun</label>
        <label for="nama">Nama </label>
        <input type="text" name="id_account" value="<?php echo $data['id_account'] ?>" readonly>
        <input type="text" name="nama" id="nama" value="<?php echo $data['nama'] ?>">
        <label for="jumlah">No.HP</label>
        <label for="rating">Umur</label>
        <input type="text" name="no" id="jumlah"  value="<?php echo $data['no'] ?>">
        <input type="text" name="umur " id="rating"  value="<?php echo $data['umur'] ?>" readonly>
        <label for="sampul">Email</label>
        <label for="tanggal">Password</label>
        <input type="email" name="email" id="sampul"  value="<?php echo $data['email'] ?>">
        <input type="password" name="password"date id="tanggal"  value="<?php echo $data['password'] ?>">
        <label for="file">Kategori</label>
        <label for="file"></label>
        <select name="kategori" id="kategori">
            <option selected disabled>Silahkan Pilih Kategori</option>
            <option value="Anak">Kategori Anak</option>
            <option value="Umum">Kategori Umum</option>
            <option value="Admin">Kategori Admin</option>
            <option value="Operator">Kategori Operator</option>
          </select>
        <input type="submit" value="Tambah Buku" name="edit">
    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
 
<script>
 
 
    $(function () {
      
        $(".rateyo").rateYo().on("rateyo.change", function (e, data) {
            var rating = data.rating;
            $(this).parent().find('.score').text('score :'+ $(this).attr('data-rateyo-score'));
            $(this).parent().find('.result').text('rating :'+ rating);
            $(this).parent().find('input[name=rating]').val(rating); //add rating value to input field
        });
    });
 
</script>
<script>
  function maxLengthCheck(object) {
    if (object.value.length > object.max.length)
      object.value = object.value.slice(0, object.max.length)
  }
    
  function isNumeric (evt) {
    var theEvent = evt || window.event;
    var key = theEvent.keyCode || theEvent.which;
    key = String.fromCharCode (key);
    var regex = /[0-9]|\./;
    if ( !regex.test(key) ) {
      theEvent.returnValue = false;
      if(theEvent.preventDefault) theEvent.preventDefault();
    }
  }
</script>

<?=template_footer()?>
<?php } ?>

<?php
        if(isset($_POST['edit']))
        {
            $nama       = $_POST['nama'];
            $no       = $_POST['no'];
          
            $email       = $_POST['email'];
            $password       = $_POST['password'];

            mysqli_query($koneksi, "UPDATE account 
            SET nama='$nama', no='$no', email='$email', password='password'
            WHERE id_account='$id_account'") or die(mysqli_error($koneksi));

            echo "<div align='center'><h5> Silahkan Tunggu, Data Sedang DiUpdate.... </h5></div>";
            echo "<meta http-equiv='refresh' content='1;url=http://localhost/Readoit/MAdminI.php'>";
        }
?>