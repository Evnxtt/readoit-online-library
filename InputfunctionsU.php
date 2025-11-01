<?php
$conn = mysqli_connect("localhost","root","","readoit");

function query($query) {
	global $conn;
	$result = mysqli_query($conn, $query);
	$rows = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$rows[] = $row;
	}
	return $rows;
}

function tambah($data) {
	global $conn;
	
	date_default_timezone_set("ASIA/JAKARTA");
	$time = date("H:i:s");
	$date = date("Y/m/d");
	$tgl = $date.' '.$time;

	$nama = htmlspecialchars($data["nama"]);
	$jumlah = htmlspecialchars($data["jumlah"]);
	$rating = htmlspecialchars($data["rating"]);
	$tgl = htmlspecialchars($data["tgl"]);

	$file = ups();

	$sampul = upload();

	if (!$sampul) {
		return false;
	}

	if (!$file) {
		return false;
	}

	$query = "INSERT INTO buku_umum VALUES
				('','$nama','$jumlah','$rating','$sampul','$tgl','$file')";

				mysqli_query($conn, $query);

				return mysqli_affected_rows($conn);
}
function upload() {
	
	$namaFile = $_FILES['sampul']['name'];
	$ukuranFile = $_FILES['sampul']['size'];
	$error = $_FILES['sampul']['error'];
	$tmpName = $_FILES['sampul']['tmp_name'];


	if ( $error === 4 ) {
		echo "<script>
				alert('pilih sampul terlebih dahulu!');
			</script>";
		return false;
	}

	$ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
	$ekstensiGambar = explode('.', $namaFile);
	$ekstensiGambar = strtolower(end($ekstensiGambar));
	if ( !in_array($ekstensiGambar, $ekstensiGambarValid)) {

		echo "<script>
				alert('Yang anda Upload bukan Sampul!');
			</script>";
		return false;

	}

	if ( $ukuranFile > 100000000 ) {
		# code...
		echo "<script>
				alert('Ukuran Sampul Terlalu Besar!');
			</script>";
		return false;
	}

	// Gambar siap di upload
	$namaFileBaru = uniqid();
	$namaFileBaru .= '.';
	$namaFileBaru .= $ekstensiGambar;
	
	move_uploaded_file($tmpName, 'Sampul/'.$namaFileBaru);

	return $namaFileBaru;


}
function ups() {
	
	$namaFile = $_FILES['file']['name'];
	$ukuranFile = $_FILES['file']['size'];
	$error = $_FILES['file']['error'];
	$tmpName = $_FILES['file']['tmp_name'];


	if ( $error === 4 ) {
		echo "<script>
				alert('pilih buku terlebih dahulu!');
			</script>";
		return false;
	}

	$ekstensiGambarValid = ['pdf'];
	$ekstensiGambar = explode('.', $namaFile);
	$ekstensiGambar = strtolower(end($ekstensiGambar));
	if ( !in_array($ekstensiGambar, $ekstensiGambarValid)) {

		echo "<script>
				alert('Yang anda Upload bukan buku!');
			</script>";
		return false;

	}

	if ( $ukuranFile > 100000000 ) {
		# code...
		echo "<script>
				alert('Ukuran Gambar Terlalu Besar!');
			</script>";
		return false;
	}

	// Gambar siap di upload
	$namaFileBaru = uniqid();
	$namaFileBaru .= '.';
	$namaFileBaru .= $ekstensiGambar;
	
	move_uploaded_file($tmpName, 'buku/'.$namaFileBaru);

	return $namaFileBaru;


}
function template_header($title) {
echo <<<EOT
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Readoit</title>
		<link href="Admin.css" rel="stylesheet" type="text/css">
        <link rel="shortcut icon" href="log.png" type="image/x-icon">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
		<link rel="shortcut icon" href="logo2.png" type="image/x-icon">
        <script src="https://kit.fontawesome.com/24a479eac0.js" crossorigin="anonymous"></script>
	</head>
	<body>
    <nav class="navtop">
    	<div>
    		<h1><img src="Redoit.png" alt="" width="100" height="70"></h1>
            <a href="MAdminU.php"><i class="fas fa-address-book"></i>Menu Umum</a>
    		<a href="MAdminA.php"><i class="fas fa-address-book"></i>Menu Anak</a>
			<a href="MAdminI.php"><i class="fas fa-address-book"></i>Tambah Akun</a>
            <a href="Logout.php"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
    	</div>
    </nav>
EOT;
}
function template_footer() {
echo <<<EOT
    </body>
</html>
EOT;
}
?>