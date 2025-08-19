<?php
    include 'koneksi.php';
    $id= $_GET['editpub'];

    /*  query menampilkan data publisher (yang ingin diupdate), di halaman update data publisher, untuk level admin */
    $datapublisher = "SELECT id, nama_lengkap, username, email, password FROM publisher WHERE id = $id";

    $query = mysqli_query($koneksi, $datapublisher);
    $data = mysqli_fetch_object($query); //variabel penampung data dalam bentuk object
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
    <title>Update Publisher's Data - Admin Page</title>
</head>
<body>
    <div class="row justify-content-center">
        <form action="process.php" method="POST"> <!-- isi form diteruskan ke process.php-->
            <input type="hidden" name="id" value="<?php echo $data->id ?>">
            <h2>Edit Data</h2>
            <div class="form-group">
                <label for="">Full Name</label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $data->nama_lengkap ?>">
            </div>
            <div class="form-group">
                <label for="">Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $data->username ?>">
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="text" name="email" class="form-control" value="<?php echo $data->email ?>">
            </div>
            <div class="form-group">
                <label for="">Password</label>
                <input type="text" name="password" class="form-control" value="<?php echo $data->password ?>">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success" name="updatepub">Update</button>
            </div>
        </form>
    </div>
</body>
</html>