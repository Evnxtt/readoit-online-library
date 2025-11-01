<?php
    include "functionsOperator.php";
    session_start();
    $id_buku = $_GET['id_buku'];
    $ambilData = mysqli_query($koneksi, "SELECT * FROM buku_umum WHERE id_buku='$id_buku'");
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
        <label for="id">Id Buku</label>
        <label for="nama">Nama Buku</label>
        <input type="text" name="id_buku" value="<?php echo $data['id_buku'] ?>" readonly>
        <input type="text" name="nama" id="nama" value="<?php echo $data['nama'] ?>" required>
        <label for="jumlah">Jumlah Buku</label>
        <label for="rating">Rating Buku</label>
        <input type="text" name="jumlah" id="jumlah" value="<?php echo $data['jumlah'] ?>" required>
        <div class="rateyo" id= "rating"
          data-rateyo-full-star="true" value="<?php echo $data['rating'] ?>" required>
         </div>
         <input type="hidden" name="rating" required>
         <label for="tanggal">Tanggal Diterbitkan</label>
        <label for="tanggal"></label>
        <input type="date" name="tgl"date id="tanggal" value="<?php echo $data['tgl'] ?>" required>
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
            $jumlah       = $_POST['jumlah'];
            $rating    = $_POST['rating'];
            $tgl       = $_POST['tgl'];

            mysqli_query($koneksi, "UPDATE buku_umum 
            SET nama='$nama', jumlah='$jumlah', rating='$rating', tgl='$tgl'
            WHERE id_buku='$id_buku'") or die(mysqli_error($koneksi));

            echo "<div align='center'><h5> Silahkan Tunggu, Data Sedang DiUpdate.... </h5></div>";
            echo "<meta http-equiv='refresh' content='1;url=http://localhost/Readoit/MOperatorU.php'>";
        }
?>