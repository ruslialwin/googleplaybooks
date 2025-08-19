<?php
    session_start();
    include 'koneksi.php';
    $id= $_GET['genre'];          
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/play-books.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    <title>Google Play Books</title>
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
                <input class="form-control mr-sm-2" type="search" name=search placeholder="Search" aria-label="Search" style="width:600px" required <?php if(isset($_GET['search'])){ ?>
                    value = "<?php echo $_GET['search']?>"
                <?php } ?>>
                <button class="btn btn-primary my-2 my-sm-0" type="submit" style="width:50px">
                    <i class="fa fa-search" aria-hidden="true"></i>
                </button>
            </form>
        </div>
        
        <?php if(empty($_SESSION['username'])){ ?> 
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
                <strong> <?php echo $_SESSION['username'];?> </strong>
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
                    <?php
                        /*  query menampilkan genre pada dropdown navbar */
                        $sg = "SELECT genre FROM genre WHERE id = $id";

                        $result = mysqli_query($koneksi, $sg);
                        $data = mysqli_fetch_array($result);
                        echo $data['genre'];
                    ?>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <?php
                       /*  query menampilkan genre yang lain */
                         $genre = mysqli_query($koneksi, "SELECT * FROM genre WHERE id != $id");
                         while($data = mysqli_fetch_array($genre)){
                    ?>
                    <a class="dropdown-item" href="genres.php?genre=<?php echo $data['id']?>"><?php echo $data['genre']?></a>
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
    </nav>

    <div class="container">
        <?php
            if(isset($_GET['search']) == false){
        ?>
        <div class="row pt-3">
            <div class="col">
                <h3><?php 
                        $genre = mysqli_query($koneksi, "SELECT * FROM genre WHERE id = $id");
                        $data = mysqli_fetch_array($genre);
                        echo $data['genre'];
                    ?> Books
                </h3>
            </div>
            <div class="col">
                <a href="allgenres.php?genre=<?php echo $data['id'] ?>" class="btn btn-sm btn-primary" style="margin-left:435px;">See more</a>
            </div>
        </div>
        <?php } else { ?>
            <h3 class="pt-3">Search</h3>
        <?php } ?>
        <div>
            <?php
                /* query menampilkan buku sesuai genre yg dipiih */
                $book = mysqli_query($koneksi, "SELECT buku.judul, buku.gambar_cover, buku.penulis, buku.harga FROM buku INNER JOIN genre ON buku.genre_id = genre.id WHERE genre.id = $id LIMIT 5");
                if(isset($_GET['search'])){
                    /* query menampilkan buku sesuai dengan inputan search bar */
                    $book = mysqli_query($koneksi, "SELECT buku.judul, buku.gambar_cover, buku.penulis, buku.harga FROM buku WHERE judul LIKE '%".$_GET['search']."%'");
                }
                if(mysqli_num_rows($book)>0){
                while($data = mysqli_fetch_array($book)){
            ?>
            <div class="card" style="width:19%;height:550px; float:left; padding:10px; margin:3px;">
                <?php
                    /* query menampilkan id buku */
                    $query = mysqli_query($koneksi, "SELECT id FROM buku WHERE judul = '".$data['judul']."'");
                    $idbuku = mysqli_fetch_array($query);
                ?>
                <a href="book-detail.php?id=<?php echo $idbuku['id']?>">
                <img class="card-img-top" alt="Card image cap" src="books/<?php echo $data['gambar_cover']?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $data['judul']?></h5>
                    <p class="card-text"><?php echo $data['penulis']?></p>
                    <small class="text-muted">IDR <?php echo number_format($data['harga'])?>.00</small>
                </div>
                </a>
            </div> 
            <?php }} else{ ?>
                <p>We couldn't find anything for your search - <?php echo $_GET['search']?></p>
                Suggestions:
                <ul>
                    <li>Make sure all words are spelled correctly.</li>
                    <li>Try different keywords.</li>
                    <li>Try more general keywords.</li>
                </ul>
            <?php } ?>
        </div>
    </div>
   
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js" integrity="sha384-h0AbiXch4ZDo7tp9hKZ4TsHbi047NrKGLO3SEJAg45jXxnGIfYzk4Si90RDIqNm1" crossorigin="anonymous"></script>
</body>
</html>