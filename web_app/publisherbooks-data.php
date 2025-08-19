<?php
    include 'koneksi.php';
    session_start();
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
    <title>Google Play Books - Publisher Page</title>
</head>
<body>
    <!-- Navigation Header -->
    <nav class="navbar sticky-top navbar-expand-lg navbar-light bg-light">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Image(Logo) and text -->
        <nav class="navbar navbar-light bg-light">
            <a class="navbar-brand" href="publisher-page.php">
                <img src="img/logo.png" width="150" height="30" class="d-inline-block align-top" alt="logo">
                <i class="fa fa-book text-primary" aria-hidden="true"></i>
            </a>
        </nav>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="publisher-profile.php">Profile</a>
                </li>
         
                <li class="nav-item active">
                    <a class="nav-link" href="publisherbooks-data.php">Book's Data</a>
                </li>
            </ul>
        </div>
         <!-- logout -->
        <div class="nav justify-content-end" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0">
                <a class="btn btn-primary my-2 my-sm-0 mr-5 font-weight-bold" role="button" href="logout.php">Sign out</a>
            </form>
        </div>
    </nav>

    <div class="container">
        <h3>Books's Data</h3>
        <p><a href="add-books.php" class="btn btn-outline-info">Add Book's Data</a></p>
        <!-- table -->
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col" width="50px">No</th>
                    <th scope="col">Image</th>
                    <th scope="col">Title</th>
                    <th scope="col">Author</th>
                    <th scope="col">Publisher</th>
                    <th scope="col">Description</th>
                    <th scope="col">Pages</th>
                    <th scope="col">Language</th>
                    <th scope="col">Price</th>
                    <th scope="col">Genre</th>
                    <th scope="col" width="155px">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $no = 1;
                /* query untuk menampilkan data buku yang dipublish oleh publisher itu sendiri */
                $p = "SELECT buku.id, buku.gambar_cover, buku.judul, buku.penulis, publisher.nama_lengkap, buku.deskripsi, buku.jumlah_halaman, buku.bahasa, buku.harga, genre.genre 
                FROM (buku INNER JOIN genre ON buku.genre_id = genre.id) INNER JOIN publisher ON buku.publisher_id = publisher.id WHERE publisher.id = '".$_SESSION['id']."'";

                $book = mysqli_query($koneksi, $p);
                if(mysqli_num_rows($book)>0){
                while($data = mysqli_fetch_array($book)){
            ?>
                <tr>
                    <th scope="row"><?php echo $no++?></th>
                    <td><a href="books/<?php echo $data['gambar_cover']?>" target="_blank"><img src="books/<?php echo $data['gambar_cover']?>" width="100px"></a></td>
                    <td><?php echo $data['judul']?></td>
                    <td><?php echo $data['penulis']?></td>
                    <td><?php echo $data['nama_lengkap']?></td>
                    <td><?php echo substr($data['deskripsi'],0,100)?> . . . </td> <!-- fungsi substr membatasi teks yang ditampilkan -->
                    <td><?php echo $data['jumlah_halaman']?></td>
                    <td><?php echo $data['bahasa']?></td>
                    <td>IDR <?php echo number_format($data['harga'])?>.00</td>
                    <td><?php echo $data['genre']?></td>
                    <td>
                       <!--  query update dan delete ada pada process.php -->
                        <a class="btn btn-success" href="update-pubbooksdata.php?editbook=<?php echo $data['id']?>">Edit</a>
                        <a class="btn btn-danger" href="process.php?deletepubbook=<?php echo $data['id']?>" onclick="return confirm('Are you sure you want to delete this data?')">Delete</a>
                    </td>
                </tr>
            <?php }} ?>
            </tbody>
        </table>
    </div>
</body>
</html>