<?php
session_start();
include 'functionsOperator.php';
$no=1;
// Connect to MySQL database
$pdo = pdo_connect_mysql();
// Get the page via GET request (URL param: page), if non exists default the page to 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
// Number of records to show on each page
$records_per_page = 5;


// Prepare the SQL statement and get records from our contacts table, LIMIT will determine the page
$stmt = $pdo->prepare('SELECT * FROM buku_umum ORDER BY id_buku LIMIT :current_page, :record_per_page');
$stmt->bindValue(':current_page', ($page-1)*$records_per_page, PDO::PARAM_INT);
$stmt->bindValue(':record_per_page', $records_per_page, PDO::PARAM_INT);
$stmt->execute();
// Fetch the records so we can display them in our template.
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Get the total number of contacts, this is so we can determine whether there should be a next and previous button
$num_contacts = $pdo->query('SELECT COUNT(*) FROM buku_umum')->fetchColumn();

if(!isset ($_SESSION['nama'])){
	header ("location: index.php");
	}else{
?>


<?=template_header('23Paskal')?>
<script src="https://kit.fontawesome.com/24a479eac0.js" crossorigin="anonymous"></script>
<div class="content read">
	<h2>Data Buku Umum</h2>
    <a href="OperatorUmum.php" class="create-contact">Tambah Buku Umum</a>
	<table>
        <thead>
            <tr>
                <td>No</td>
                <td>Id Buku</td>
                <td>Nama Buku</td>
                <td>Jumlah Buku</td>
                <td>Rating Buku</td>
                <td>Sampul Buku</td>
                <td>Tanggal Diterbitkan</td>
                <td>File</td>
                <td></td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
            <tr>
                <td><?php echo $no++;?></td>
                <td><?=$contact['id_buku']?></td>
                <td><?=$contact['nama']?></td>
                <td><?=$contact['jumlah']?></td>
                <td><i class="fa-solid fa-star" style="color: #ffd500;"></i><?=$contact['rating']?></td>
                <td><img Src="sampul/<?php echo $contact['sampul'];?>" width="100px" heigth="100px"></td>
                <td><?=$contact['tgl']?></td>
                <td><?=$contact['file']?></td>
                <td class="actions">
                    <a href="editOU.php?id_buku=<?=$contact['id_buku']?>" class="edit"><i class="fas fa-pen fa-xs"></i></a>
                    <a href="deleteOU.php?id_buku=<?=$contact['id_buku']?>" class="trash"><i class="fas fa-trash fa-xs"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
	<div class="pagination">
		<?php if ($page > 1): ?>
		<a href="read.php?page=<?=$page-1?>"><i class="fas fa-angle-double-left fa-sm"></i></a>
		<?php endif; ?>
		<?php if ($page*$records_per_page < $num_contacts): ?>
		<a href="read.php?page=<?=$page+1?>"><i class="fas fa-angle-double-right fa-sm"></i></a>
		<?php endif; ?>
	</div>
</div>

<?=template_footer()?>
<?php } ?> 