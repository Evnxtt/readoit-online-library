<?php
session_start();
include 'koneksi.php';
ob_start();
?>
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
      <u><h4>Silahkan Masuk</h4></u></b>
      <br>
        <div class="inputfield">
          <label><b>Email</b></label>
          <input type="email" class="input" name="email" required>
       </div>  
       <div class="inputfield">
          <label><b>Password</b></label>
          <input type="password" class="input" name="pass" required>
       </div> 
      <div class="inputfield">
        <input type="submit" value="Masuk" class="btn" name="login">
      </div>
      <div class="inputfield">
        <a href="register.php" class="btn">Registrasi</a>
      </div>
    </div>
</div>	

<?php
if (isset($_POST ['login'])) {
				$user = $_POST['email'];
				$pass = $_POST['pass'];
				$data_user = mysqli_query ($koneksi,"SELECT * FROM account WHERE email ='$user' AND password ='$pass'");
				$r = mysqli_fetch_array ($data_user);
				$username = $r ['email'];
				$password = $r ['password'];
				$nama = $r ['nama'];
				$level = $r ['kategori'];
				if ($user == $username && $pass == $password) {
					$_SESSION['nama'] = $nama;
					$_SESSION['kategori'] = $level;
        }else{
            echo "
            <script>
            alert('Login Gagal');
            document.location.href = 'login.php';
            </script>";}
      if($level == 'Anak'){
        echo "
        <script>
        alert('Login Berhasil');
        document.location.href = 'MAnak.php';
        </script>";
      }elseif($level == 'Umum'){
        echo "
        <script>
        alert('Login Berhasil');
        document.location.href = 'MUmum.php';
        </script>";
      }elseif($level == 'Operator'){
        echo "
        <script>
        alert('Login Berhasil');
        document.location.href = 'MOperatorU.php';
        </script>";
      }elseif($level == 'Admin'){
        echo "
        <script>
        alert('Login Berhasil');
          document.location.href = 'MAdminU.php';
        </script>";
        ob_end_flush();
      }else{
        echo "
        <script>
          alert('Username Dan Password Harus Diisi');
          document.location.href = 'login.php';
        </script>";
      }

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