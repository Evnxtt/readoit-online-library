<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Readoit - Login</title>
	<link rel="stylesheet" href="input.css">
  <link rel="shortcut icon" href="log.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css"> 
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.0/css/bootstrap.min.css" integrity="sha384-SI27wrMjH3ZZ89r4o+fGIJtnzkAnFs3E4qz9DIYioCQ5l9Rd/7UAa8DHcaL8jkWt" crossorigin="anonymous">
</head>
<body>
<form action="" method="post" enctype="multipart/form-data">
<div class="wrapper">
<div class="header">
           <h1></h1>
           <p></p>
       </div>
       <br>
    <div class="form">
      <b> 
      <u><h4>Silahkan Registrasi</h4></u></b>
      <br>
        <div class="inputfield">
          <label><b>Nama lengkap</b></label>
          <input type="text" class="input" name="nama" required>
       </div>  
       <div class="inputfield">
          <label><b>Nomor Hp</b></label>
          <input type="number" class="input" name="no" required onkeypress="return isNumeric(event)" oninput="maxLengthCheck(this)" min = "1" max = "9999999999999">
       </div>   
        <div class="inputfield">
          <label><b>Umur</b></label>
          <input type="number" class="input" name="umur" required onkeypress="return isNumeric(event)" oninput="maxLengthCheck(this)" min = "1" max = "99">
       </div> 
       <div class="inputfield">
          <label><b>Email</b></label>
          <input type="email" class="input" name="email" required>
       </div>
       <div class="inputfield">
          <label><b>Password</b></label>
          <input type="password" class="input" name="password" required>
       </div>
       <div class="inputfield">
          <label><b>Kategori</b></label>
          <div class="select">
          <select name="kategori" id="kategori">
            <option selected disabled>Silahkan Pilih Kategori</option>
            <option value="Anak">Kategori Anak</option>
            <option value="Umum">Kategori Umum</option>
          </select>
          </div>
       </div><br>
      <div class="inputfield">
        <input type="submit" value="Registrasi" class="btn" name="registrasi">
      </div>
      <div class="inputfield">
        <a href="login.php" class="btn">Masuk</a>
      </div>
    </div>
</div>	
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
    document.location.href = 'Login.php';
    </script>";
}

?>
</form>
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
</body>
</html>