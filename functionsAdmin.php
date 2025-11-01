<?php
$koneksi = mysqli_connect("localhost","root","","readoit");
function pdo_connect_mysql() {
    $DATABASE_HOST = 'localhost';
    $DATABASE_USER = 'root';
    $DATABASE_PASS = '';
    $DATABASE_NAME = 'readoit';
    try {
    	return new PDO('mysql:host=' . $DATABASE_HOST . ';dbname=' . $DATABASE_NAME . ';charset=utf8', $DATABASE_USER, $DATABASE_PASS);
    } catch (PDOException $exception) {
    	// If there is an error with the connection, stop the script and display the error.
    	exit('Failed to connect to database!');
    }
}
function template_header($title) {
echo <<<EOT
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Readoit - Admin</title>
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
			<a href="MAdminI.php"><i class="fas fa-address-book"></i>Menu Akun</a>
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