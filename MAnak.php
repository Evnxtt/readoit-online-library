<?php

include "koneksi.php";
session_start();

$sql = "SELECT * FROM buku_anak";
$all = $koneksi->query($sql);

if (!isset($_SESSION['nama'])) {
   header("location: index.php");
} else {
?>
   <!DOCTYPE html>
   <!-- Created By CodingNepal -->
   <html lang="en" dir="ltr">

   <head>
      <meta charset="utf-8">
      <title>Menu - Anak</title>
      <link rel="stylesheet" href="Menu.css">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
      <link rel="shortcut icon" href="log.png" type="image/x-icon">
   </head>

   <body>
      <nav>
         <div class="menu-icon">
            <span class="fas fa-bars"></span>
         </div>
         <div class="logo">
            <img src="Redoit.png" alt="" width="100" height="70" class="me-1">
         </div>
         <div class="nav-items">
            <li><a href="MAnak.php">Home</a></li>
            <li><a href="logout.php">Logout</a></li>
         </div>
         <div class="search-icon">
            <span class="fas fa-search"></span>
         </div>
         <div class="cancel-icon">
            <span class="fas fa-times"></span>
         </div>
         <form action="#">
            <input type="search" class="search-data" placeholder="Search" required>
            <button type="submit" class="fas fa-search"></button>
         </form>
      </nav>
      <!-- Carousel -->
      <div class="container">
         <div id="carouselExampleIndicators" class="carousel slide mt-4" data-bs-ride="true">
            <div class="carousel-indicators">
               <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
               <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
               <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
               <div class="carousel-item active">
                  <img src="B1.jpg" class="d-block img-fluid" alt="...">
               </div>
               <div class="carousel-item">
                  <img src="B2.jpg" class="d-block img-fluid" alt="...">
               </div>
               <div class="carousel-item">
                  <img src="B3.jpg" class="d-block img-fluid" alt="...">
               </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
               <span class="carousel-control-prev-icon" aria-hidden="true"></span>
               <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
               <span class="carousel-control-next-icon" aria-hidden="true"></span>
               <span class="visually-hidden">Next</span>
            </button>
         </div>
      </div>

      <!-- Product -->
      <div class="container">
         <div class="judul-category" style="background-color:rgb(255, 255, 255); padding: 5px 10px;">
            <h5 class="text-center" style="margin-top: 5px;">All Book</h5>
         </div>
         <div class="row">
            <?php
            while ($row = mysqli_fetch_assoc($all)) {
            ?>
               <div class="col-lg-2 col-md-3 col-sm-4 col-6 mt-4">
                  <a href="BukuAnak.php?id_buku=<?php echo $row['id_buku']; ?>" class="text-decoration-none text-dark fw-bold">
                     <div class="card text-center">
                        <img src="sampul/<?php echo $row["sampul"]; ?>" class="card-img-top">
                        <div class="card-body">
                           <h5 class="card-title"><?php echo $row["nama"]; ?></h5>
                           <div style="color:orange">
                              <?php for ($x = 0; $x < $row["rating"]; $x++): {
                              ?>
                                    <i class="fas fa-star"></i>
                              <?php }
                              endfor; ?>
                           </div>
                        </div>
                  </a>


               </div>
         </div>
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
         <script>
            const menuBtn = document.querySelector(".menu-icon span");
            const searchBtn = document.querySelector(".search-icon");
            const cancelBtn = document.querySelector(".cancel-icon");
            const items = document.querySelector(".nav-items");
            const form = document.querySelector("form");
            menuBtn.onclick = () => {
               items.classList.add("active");
               menuBtn.classList.add("hide");
               searchBtn.classList.add("hide");
               cancelBtn.classList.add("show");
            }
            cancelBtn.onclick = () => {
               items.classList.remove("active");
               menuBtn.classList.remove("hide");
               searchBtn.classList.remove("hide");
               cancelBtn.classList.remove("show");
               form.classList.remove("active");
               cancelBtn.style.color = "#ff3d00";
            }
            searchBtn.onclick = () => {
               form.classList.add("active");
               searchBtn.classList.add("hide");
               cancelBtn.classList.add("show");
            }
         </script>
   </body>

   </html>
<?php }
         } ?>