<?php
session_start();
include 'koneksi.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/play-books.svg">
    <!--  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script> -->
    <title>Google Play Books</title>
    <?php
    include 'rating-head.php';
    ?>
</head>

<body>
    <!-- Navigation Header -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Image(Logo) and text -->
        <nav class="navbar navbar-light bg-light">
            <a class="navbar-brand" href="shop.php">
                <img src="img/logo.png" width="150" height="30" class="d-inline-block align-top" alt="logo">
                <i class="fa fa-book text-primary" aria-hidden="true"></i>
            </a>
        </nav>
        <!-- search bar -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0" method="get" action="shop.php">
                <input class="form-control mr-sm-2" type="search" name="search" placeholder="Search" aria-label="Search" style="width:600px" required <?php if (isset($_GET['search'])) { ?> value="<?php echo $_GET['search'] ?>" <?php } ?>>
                <button class="btn btn-primary my-2 my-sm-0" type="submit" style="width:50px">
                    <i class="fa fa-search" aria-hidden="true"></i>
                </button>
            </form>
        </div>

        <?php if (empty($_SESSION['username'])) { ?>
            <!-- tombol Login -->
            <div class="nav justify-content-end" id="navbarSupportedContent">
                <form class="form-inline my-2 my-lg-0">
                    <a class="btn btn-primary my-2 my-sm-0 mr-5 font-weight-bold" role="button" href="login.php">Sign in</a>
                </form>
            </div>

        <?php } else { ?>
            <!-- Nama User -->
            <div class="nav justify-content-end" id="navbarText">
                <span class="navbar-text pr-5">
                    <strong> <?php echo $_SESSION['username']; ?> </strong>
                </span>
            </div>

            <!-- logout -->
            <div class="nav justify-content-end" id="navbarSupportedContent">
                <form class="form-inline my-2 my-lg-0">
                    <a class="btn btn-primary my-2 my-sm-0 mr-5 font-weight-bold" role="button" href="logout.php">Sign out</a>
                </form>
            </div>
        <?php } ?>
    </nav>

    <!-- sticky navbar -->
    <nav class="navbar sticky-top navbar-expand-lg navbar-light bg-light">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Genres
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <?php
                        /* query untuk menampilkan genre di dropdown */
                        $genre = mysqli_query($koneksi, "SELECT * FROM genre");
                        while ($data = mysqli_fetch_array($genre)) {
                            ?>
                            <a class="dropdown-item" href="genres.php?genre=<?php echo $data['id'] ?>"><?php echo $data['genre'] ?></a>
                        <?php } ?>
                    </div>
                </li>
                <li class="nav-item active" style="border-left:1px solid;">
                    <a class="nav-link" href="shop.php">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="new-arrivals.php">New Arrivals<span class="sr-only">(current)</span></a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="container">
        <div class="jumbotron bg-white">
            <?php
            $idbuku = $_GET['id'];
            /* query untuk menampilkan detail buku */
            $detail_buku =  "SELECT buku.gambar_cover, buku.judul, buku.penulis, buku.tanggal_terbit, buku.harga, buku.deskripsi, buku.bahasa, buku.jumlah_halaman, 
            buku.genre_id, buku.publisher_id, buku.book_content, publisher.nama_lengkap FROM buku INNER JOIN publisher ON buku.publisher_id = publisher.id WHERE buku.id = $idbuku";

            $query = mysqli_query($koneksi, $detail_buku);
            if (mysqli_num_rows($query) > 0) {
                while ($data = mysqli_fetch_array($query)) {
                    ?>
                    <div class="row">
                        <div class="col-3">
                            <img src="books/<?php echo $data['gambar_cover'] ?>" width="200px">
                        </div>
                        <div class="col pl-0">
                            <div class="row">
                                <h3><?php echo $data['judul'] ?></h3>
                            </div>
                            <div class="row">
                                <text class="text-primary"><b><?php echo $data['penulis'] ?></b> &nbsp;
                                    <text class="text-secondary"><?php
                                                                            $date = $data['tanggal_terbit'];
                                                                            echo date_format(new DateTime($date), 'M Y');
                                                                            ?></text></text>
                            </div>
                            <div class="row">
                                <p><?php
                                            echo $data['nama_lengkap'];
                                            ?></p>
                            </div>
                            <div class="row">
                                <?php if ($data['harga'] > 0) { ?>
                                    <a href="" class="btn btn-info">IDR <?php echo number_format($data['harga']) ?>.00</a>
                                    <form method="POST">
                                    <button type="submit" name="bayar" class="btn btn-primary ml-3"><b><i class="fas fa-file"></i> Read (Buy For IDR <?php echo number_format($data['harga']) ?>.00)</b></button>
                                    </form>
                                    <?php
                                        if (isset($_POST['bayar'])) {
                                        echo '<script>alert("Your Balance Is Not Enough To Buy This Book!")</script>';
                                    }
                                    ?>
                                <?php } else if ($data['harga'] == 0) { ?>
                                    <a href="" class="btn btn-info">FREE</a>
                                    <a href="content/<?php echo $data['book_content']; ?>" class="btn btn-primary ml-3"><b><i class="fas fa-file"></i> Read (For Free)</b></a>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <p><?php echo $data['deskripsi'] ?></p>
                    </div>
                    <hr>
                    <!-- file rating -->
                    <?php include 'rating.php'; ?>
                    <hr>
                    <div class="row">
                        <p>ADDITIONAL INFORMATION</p>
                    </div>
                    <div class="row">
                        <div class="col">
                            <p><b>Publisher</b><br><?php
                                                            echo $data['nama_lengkap'];
                                                            ?></p>
                        </div>
                        <div class="col">
                            <p><b>Author</b><br><?php echo $data['penulis'] ?></p>
                        </div>
                        <div class="col">
                            <p><b>Published on</b><br>
                                <?php
                                        $date = $data['tanggal_terbit'];
                                        echo date_format(new DateTime($date), 'M d, Y');
                                        ?>
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <p><b>Pages</b><br><?php echo $data['jumlah_halaman'] ?></p>
                        </div>
                        <div class="col">
                            <p><b>Language</b><br><?php echo $data['bahasa'] ?></p>
                        </div>
                        <div class="col">
                            <p><b>Genre</b><br>
                                <?php
                                        /* query untuk menampilkan genre di detail buku */
                                        $g = "SELECT genre FROM genre WHERE id = '" . $data['genre_id'] . "'";
                                        $gen = mysqli_query($koneksi, $g);
                                        $genre = mysqli_fetch_array($gen);
                                        echo $genre['genre'];
                                        ?></p>
                        </div>
                    </div>
        </div>

<?php
    }
}
?>
    </div>

    <!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js" integrity="sha384-h0AbiXch4ZDo7tp9hKZ4TsHbi047NrKGLO3SEJAg45jXxnGIfYzk4Si90RDIqNm1" crossorigin="anonymous"></script> -->
    <?php
    $id = $_GET["id"];
    include 'rating-footer.php';
    ?>
</body>

</html>