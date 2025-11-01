<?php 
session_start();
require 'InputfunctionsA.php';

if (isset($_POST["submit"]) ) {

	if(tambah($_POST) > 0 ) {
		echo "
		<script>
			alert('Terimakasih Atas Masukan Anda');
            document.location.href = 'MOperatorA.php';
		</script>;";
	} else {
		echo "
		<script>
			alert('Maaf Masukan Anda Gagal Di Upload Mohon Coba Sekali Lagi');
            document.location.href = 'OperatorAnak.php';
		</script>";
	}
}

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
        <input type="text" name="id_buku" placeholder="Auto" id="id" disabled>
        <input type="text" name="nama" id="nama">
        <label for="jumlah">Jumlah Buku</label>
        <label for="rating">Rating Buku</label>
        <input type="text" name="jumlah" id="jumlah">
        <div class="rateyo" id= "rating"
          data-rateyo-full-star="true">
         </div>
         <input type="hidden" name="rating" required>
        <label for="sampul">Sampul Buku</label>
        <label for="tanggal">Tanggal Diterbitkan</label>
        <input type="file" name="sampul" id="sampul">
        <input type="date" name="tgl"date id="tanggal">
        <label for="file">File Buku</label>
        <label for="file"></label>
        <input type="file" name="file" id="file" required>
        <input type="submit" value="Tambah Buku" name="submit">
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