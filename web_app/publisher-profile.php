<?php
    session_start();
    include 'koneksi.php';
    /* query untuk menampilkan data publisher pada halaman profile */
    $db = "SELECT nama_lengkap, username, email, password FROM publisher WHERE id = '".$_SESSION['id']."'";

    $data_publisher = mysqli_query($koneksi, $db);
    $get = mysqli_fetch_object($data_publisher); //variabel penampung data dalam bentuk object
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
        <h3>Profile</h3>
        <form method="POST">
            <div class="form-group row">
                <label for="fullname" class="col-sm-2 col-form-label">Full name</label>
                <div class="col-sm-10">
                <input type="text" class="form-control" id="username" name="fullname" value="<?php echo $get->nama_lengkap ?>" required>
                </div>
            </div>
            <div class="form-group row">
                <label for="username" class="col-sm-2 col-form-label">Username</label>
                <div class="col-sm-10">
                <input type="text" class="form-control" id="username" name="username" value="<?php echo $get->username ?>" required>
                </div>
            </div>
            <div class="form-group row">
                <label for="email" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                <input type="text" class="form-control" id="email" name="email" value="<?php echo $get->email ?>" required>
                </div>
            </div>
            <div class="form-group row">
                <label for="password" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10">
                <input type="text" class="form-control" id="password" name="password" value="<?php echo $get->password ?>" required>
                </div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Save changes</button>
        </form>
    </div>
    <?php
        if(isset($_POST['submit'])){
            $fullname  = $_POST['fullname'];
            $username  = $_POST['username'];
            $email     = $_POST['email'];
            $password  = md5($_POST['password']);
            /* query untuk update data profile publisher */
            $u = "UPDATE publisher SET nama_lengkap='$fullname', username ='$username', email ='$email', password ='$password' WHERE username = '$get->username'";
            $update = mysqli_query($koneksi, $u);

        if($update){
            echo "<script>alert('Data has been changed.')</script>";
            echo "<script>window.location='publisher-profile.php'</script>";
        }else{
            echo mysqli_error($koneksi);
        }

        }
    ?>
</body>
</html>