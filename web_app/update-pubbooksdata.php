<?php
    include 'koneksi.php';
    $id= $_GET['editbook'];

    /* query untuk menampilkan data buku(yang ingin diupdate), di halaman update data buku, untuk level publisher */
    $databuku = "SELECT id, gambar_cover, judul, penulis, deskripsi, jumlah_halaman, bahasa, book_content, harga FROM buku WHERE id = $id";
    
    $query = mysqli_query($koneksi, $databuku);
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
    <script src="https://cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
    <title>Update Book's Data - Admin Page</title>
</head>
<body>
    <div class="container">
        <form action="process.php" method="POST" enctype="multipart/form-data"> <!-- isi form diteruskan ke process.php-->
            <input type="hidden" name="id" value="<?php echo $data->id ?>">
            <h2>Edit Data</h2>
            <div class="form-group">
                <img src="books/<?php echo $data->gambar_cover?>" width="100px">
                <input type="hidden" name="img_name" value="<?php echo $data->gambar_cover?>" required> <!-- berisi nama foto  --> <br>
                <input type="file" name="image" class="input-control pt-3">
            </div>
            <div class="form-group">
                <label for="">Title</label>
                <input type="text" name="judul" class="form-control" value="<?php echo $data->judul ?>" required>
            </div>
            <div class="form-group">
                <label for="">Author</label>
                <input type="text" name="penulis" class="form-control" value="<?php echo $data->penulis ?>" required>
            </div>
            <div class="form-group">
                <label for="">Description</label>
                <textarea type="text" name="deskripsi" class="form-control" required><?php echo $data->deskripsi ?></textarea>
            </div>
            <div class="form-group">
                <label for="">Pages</label>
                <input type="number" min="1" name="halaman" class="form-control" value="<?php echo $data->jumlah_halaman ?>" required>
            </div>
            <div class="form-group">
                <label for="">Language</label>
                <input type="text" name="bahasa" class="form-control" value="<?php echo $data->bahasa ?>" required>
            </div>
            <div class="form-group">
                <label for="">Book Content</label>
                <input type="text" name="content_name" class="form-control" value="<?php echo $data->book_content?>" readonly required=""> <!-- berisi nama content  -->
                <input type="file" name="pdf" class="input-control pt-3">
            </div>
            <div class="form-group">
                <label for="">Price</label>
                <input type="number" min="0" name="harga" class="form-control" value="<?php echo $data->harga ?>" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-success" name="updatepubbook">Update</button>
            </div>
        </form>
    </div>
    <script>
        CKEDITOR.replace('deskripsi');
    </script>
</body>
</html>