<?php 
    require_once 'koneksi.php';   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/play-books.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    <title>Sign-up</title>
</head>
<body>  
<div class="container" style="margin-top:1.5%">
    <div class="card" style="width: 33.5%; height: 65%; margin : 0 auto;">
        <div class="card-body">
            <center><img src="img/play-books.svg" alt="Logo" width="45 px"></center>
            <h5 class="card-title py-3 text-center">Sign Up<br>
                <span class="text-muted font-weight-lighter">as Publisher</span>
            </h5>
            <form method="post">
                <div class="form-group">
                    <label for="fullname">Nama lengkap</label>
                    <input type="text" class="form-control" id="fullname" name="fullname">
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username">
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary btn-block" name="signup">Signup</button>
                </div>
                <div>
                    <p class="py-3 text-center"> Have an account? 
                        <a href="login-publisher.php">Login</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
    /* jika tombol signup diklik */
    if(isset($_POST['signup'])){
        //deklarasi variabel
        $fullname = $_POST['fullname'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = md5($_POST['password']);

        //cek username terdaftar atau tidak
        $query = mysqli_query($koneksi, "SELECT * FROM publisher WHERE username = '$username'"); //variabel menampung hasil pencarian di tabel
        $count = mysqli_num_rows($query);

        //cek email terdaftar atau tidak
        $query2 = mysqli_query($koneksi, "SELECT * FROM publisher WHERE email = '$email'");
        $count2 = mysqli_num_rows($query2);

        //uji jika username terdaftar
        if($count > 0){
        //jika terdaftar
        //tampilkan pesan Username Sudah Digunakan
            echo "<script>alert('Username has been used!')</script>";
        }

        //uji apakah email terdaftar
        else if($count2 > 0){
            //jika terdaftar tampilkan pesan Email Sudah Terdaftar
            echo "<script>alert('Email has been registered!')</script>";
        }
        else{
            //query insert data ke tabel publisher di database
            $result = "INSERT INTO publisher(id,nama_lengkap,username,email,password) VALUES (null,'$fullname','$username', '$email', '$password')";

            //cek apakah koneksi berhasil
            if($koneksi->query($result)===TRUE){
                echo "<script>alert('Account has been created successfully!, Please login');document.location='login-publisher.php'</script>";	
            } 
            else{
                echo "Something wrong: " .$result."<br>".$koneksi->error;
            }
        }
    }
?>
</body>
</html> 