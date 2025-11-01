<?php
session_start();
include 'functionsAdmin.php';
$no=1;
// Connect to MySQL database
$pdo = pdo_connect_mysql();
// Get the page via GET request (URL param: page), if non exists default the page to 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
// Number of records to show on each page
$records_per_page = 5;


// Prepare the SQL statement and get records from our contacts table, LIMIT will determine the page
$stmt = $pdo->prepare('SELECT * FROM account ORDER BY id_account LIMIT :current_page, :record_per_page');
$stmt->bindValue(':current_page', ($page-1)*$records_per_page, PDO::PARAM_INT);
$stmt->bindValue(':record_per_page', $records_per_page, PDO::PARAM_INT);
$stmt->execute();
// Fetch the records so we can display them in our template.
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Get the total number of contacts, this is so we can determine whether there should be a next and previous button
$num_contacts = $pdo->query('SELECT COUNT(*) FROM account')->fetchColumn();

if(!isset ($_SESSION['nama'])){
	header ("location: index.php");
	}else{
?>


<?=template_header('23Paskal')?>

<div class="content read">
	<h2>Data Akun</h2>
    <a href="AdminAkun.php" class="create-contact">Tambah Akun</a>
	<table>
        <thead>
            <tr>
                <td>No</td>
                <td>Id Akun</td>
                <td>Nama Akun</td>
                <td>No.HP</td>
                <td>Umur</td>
                <td>Email</td>
                <td>Password</td>
                <td>Kategori</td>
                <td></td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
            <tr>
                <td><?php echo $no++;?></td>
                <td><?=$contact['id_account']?></td>
                <td><?=$contact['nama']?></td>
                <td><?=$contact['no']?></td>
                <td><?=$contact['umur']?></td>
                <td><?=$contact['email']?></td>
                <td><?=$contact['password']?></td>
                <td><?=$contact['kategori']?></td>
                <td class="actions">
                    <a href="editI.php?id_account=<?=$contact['id_account']?>" class="edit"><i class="fas fa-pen fa-xs"></i></a>
                    <a href="deleteI.php?id_account=<?=$contact['id_account']?>" class="trash"><i class="fas fa-trash fa-xs"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
	<div class="pagination">
		<?php if ($page > 1): ?>
		<a href="MAdminI.php?page=<?=$page-1?>"><i class="fas fa-angle-double-left fa-sm"></i></a>
		<?php endif; ?>
		<?php if ($page*$records_per_page < $num_contacts): ?>
		<a href="MAdminI.php?page=<?=$page+1?>"><i class="fas fa-angle-double-right fa-sm"></i></a>
		<?php endif; ?>
	</div>
</div>

<?=template_footer()?>
<?php } ?> 