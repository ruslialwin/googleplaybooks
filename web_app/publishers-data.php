<?php
    include 'koneksi.php';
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
    <title>Google Play Books - Admin Page</title>
</head>
<body>
    <!-- Navigation Header -->
    <nav class="navbar sticky-top navbar-expand-lg navbar-light bg-light">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Image(Logo) and text -->
        <nav class="navbar navbar-light bg-light">
            <a class="navbar-brand" href="admin-page.php">
                <img src="img/logo.png" width="150" height="30" class="d-inline-block align-top" alt="logo">
                <i class="fa fa-book text-primary" aria-hidden="true"></i>
            </a>
        </nav>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
                    <a class="nav-link" href="admin-profile.php">Profile</a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="users-data.php">User's Data</a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="publishers-data.php">Publisher's Data</a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="books-data.php">Book's Data</a>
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
        <h3>Publisher's Data</h3>
        <!-- table -->
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col" width="50px">No</th>
                    <th scope="col">Full Name</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email</th>
                    <th scope="col">Password</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $no = 1;

                /* query untuk menampilkan data semua publisher pada halaman admin */
                $datapublisher = "SELECT id, nama_lengkap, username, email, password FROM publisher";

                $pengguna=mysqli_query($koneksi, $datapublisher);
                if(mysqli_num_rows($pengguna)>0){
                while($data = mysqli_fetch_array($pengguna)){
            ?>
                <tr>
                    <th scope="row"><?php echo $no++?></th>
                    <td><?php echo $data['nama_lengkap']?></td>
                    <td><?php echo $data['username']?></td>
                    <td><?php echo $data['email']?></td>
                    <td><?php echo $data['password']?></td>
                    <td>
                        <!-- query update pada process.php -->
                        <a class="btn btn-success" href="update-pubdata.php?editpub=<?php echo $data['id']?>">Edit</a>
                        <!-- query delete pada process.php -->
                        <a class="btn btn-danger" href="process.php?deletepub=<?php echo $data['id']?>" onclick="return confirm('Are you sure you want to delete this data?')">Delete</a>
                    </td>
                </tr>
            <?php }} ?>
            </tbody>
        </table>
    </div>
</body>
</html>