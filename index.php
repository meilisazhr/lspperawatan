<?php
    $perawatanList = [
        ["Perawatan 1", "Isi deskripsi perawatan 1", 125000, "perawatan1.jpg"],
        ["Perawatan 2", "Isi deskripsi perawatan 2", 135000, "perawatan2.jpg"],
        ["Perawatan 3", "Isi deskripsi perawatan 3", 145000, "perawatan3.jpg"],
        ["Perawatan 4", "Isi deskripsi perawatan 4", 155000, "perawatan4.jpg"]
    ];
  
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perawatan</title>
    <style>
        .carousel-item img{
            height: 450px;
            object-fit: cover;
        }

        .produk-card img{
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 20px;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

        <!--Bagian Navbar-->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Perawatan</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <!--bagian navbar nav-->
                    <ul class="navbar-nav">
                        <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="transaksi.php">Transaksi</a>
                        </li>                      
                    </ul>
                    <!--menampilkan disebelah kanan-->
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                        <a class="nav-link" href="#">Logout</a>
                        </li>
                    </ul>
                </div>
        </div>
    </nav>
  
        <!--Tampilan ini dibantu bootstrap-->
    <div id="carouselExampleCaptions" class="carousel slide">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/perawatan1.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Face Mask Treatment</h5>
                        <p>Wajah lebih segar, kulit terasa lebih sehat. ✨</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="img/perawatan2.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Nail Art</h5>
                        <p>Kuku cantik, percaya diri makin naik. 💅</p>
                    </div>
                </div>
                <div class="carousel-item">
                <img src="img/perawatan3.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Hair Wash</h5>
                    <p>Rambut bersih, ringan, dan wangi seharian. 💆‍♀️</p>
                </div>
                </div>
            </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

        <!--Card Produk-->
    <section id="produk">
        <div class="container mt-5">
            <h2 class="text-center">Daftar Perawatan Klinik Kecantikan</h2>
            <div class="row">
                <!--Menggunakan Perulangan-->
                <?php foreach ($perawatanList as $index => $tampil) { ?>
                <div class="col-md-3">
                    <div class="produk card">
                    <img src="img/<?= $tampil[3] ?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title"><?= $tampil[0] ?></h5>
                            <p class="card-text"><?= $tampil[1] ?></p>
                            <p class="card-text mt-5"><?= $tampil[2] ?></p>

                            <a href="transaksi.php?index=<?= $index ?>" class="btn btn-primary">Pilih Perawatan</a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

        <!--bagian footer-->
    <footer class="text-center py-2 border-top">
        <small>© 2026 PerawatanKecantikan</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
