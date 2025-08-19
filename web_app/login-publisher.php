<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/play-books.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    <title>Sign-in</title>
</head>
<body>  
<div class="container" style="margin-top:4.5%">
    <div class="card" style="width: 33.5%; height: 75%; margin : 0 auto;">
        <div class="card-body">
            <center><img src="img/play-books.svg" alt="Logo" width="45 px"></center>
            <h5 class="card-title py-3 text-center">Login<br>
                <span class="text-muted font-weight-lighter">as Publisher</span>
            </h5>
            <form method="post">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary btn-block" name="login">Login</button>
                </div>
                <div class="row">
                    <span class="pt-3 ml-auto"> No account? </span>
                    <div class="dropdown pl-3 pr-5 pt-3">
                        <button class="btn btn-primary dropdown-toggle btn-sm" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Create an account
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="register.php">User</a>
                            <a class="dropdown-item" href="register-publisher.php">Publisher</a>
                        </div>
                    </div>
                </div>
                <div class="text-center pt-2">
                        User? <a href="login.php">Login</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
    /* panggil koneksi database */
    require "koneksi.php"; 

    /* jika tombol login diklik */
    if(isset($_POST['login'])){
        //deklarasi variabel
        $email = $_POST['email'];
        $password = md5($_POST['password']);

        //cek email terdaftar atau tidak
        $query = mysqli_query($koneksi, "SELECT * FROM publisher WHERE email = '$email'"); //variabel menampung hasil pencarian di tabel
        $count = mysqli_num_rows($query);

        //uji jika email terdaftar
        if($count > 0){
        //jika terdaftar
        //data ditampung ke variabel uservalid jika email di variabel query ada di tabel
            while ($user_valid = mysqli_fetch_array($query)){
            //cek password sesuai atau tidak
                if($password == $user_valid['password']){
                    session_start();
                    $_SESSION['id']       = $user_valid['id'];
                    $_SESSION['fullname'] = $user_valid['name_lengkap'];
                    $_SESSION['username'] = $user_valid['username'];
                    $_SESSION['email']    = $user_valid['email'];
                    $_SESSION['password'] = $user_valid['password'];
                    header("location: publisher-page.php");
                }
                else{
                    echo "<script>alert('Login failed, Password was not correct!');document.location='login-publisher.php'</script>";
                }
            }
        }
        else{
            echo "<script>alert('Login failed, Email has not been registered!');
            document.location='login-publisher.php'</script>";
        }
    }
?>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js" integrity="sha384-h0AbiXch4ZDo7tp9hKZ4TsHbi047NrKGLO3SEJAg45jXxnGIfYzk4Si90RDIqNm1" crossorigin="anonymous"></script>
</body>
</html> 