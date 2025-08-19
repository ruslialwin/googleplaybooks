<?php
include 'koneksi.php';
session_start();

$link = "";
$link_status = "display: none;";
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
    <script src="https://cdn.ckeditor.com/4.18.0/standard/ckeditor.js"></script>
    <title>Add Book's Data</title>
</head>

<body>
    <div class="container">
        <h3>Add Data</h3>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" class="form-control" id="title" name="title">
            </div>
            <div class="form-group">
                <label for="">Author</label>
                <input type="text" name="author" class="form-control">
            </div>
            <div class="form-group">
                <label for="">Description</label>
                <textarea type="text" name="description" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label for="">Genre</label><br>
                <select name="genre" class="form-control" required>
                    <option value="">--Select--</option>
                    <?php
                    $genre = mysqli_query($koneksi, "SELECT * FROM genre");
                    while ($data = mysqli_fetch_array($genre)) {
                        ?>
                        <option value="<?php echo $data['id'] ?>"><?php echo $data['genre'] ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="">Pages</label>
                <input type="number" name="pages" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">Language</label>
                <input type="text" name="language" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">Price</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="">Cover Image</label> <br>
                <input type="file" name="image" class="input-control" required>
            </div>
            <div class="form-group">

                <input type="text" value="<?php echo $link; ?>" id="link" style="<?php echo $link_status; ?>" readonly>
                <label for="link" style="<?php echo $link_status; ?>"> Get Link </label>

                <label for="">Book Content</label> <br>
                <input type="file" name="pdf" class="input-control" required>
            </div>
            <div>
                <button type="submit" class="btn btn-info" name="add">Add Data</button>
            </div>
        </form>
    </div>
    <?php
    /* jika tombol add diklik */
    if (isset($_POST['add'])) {
        //deklarasi variabel
        $genre_id = $_POST['genre'];
        $id       = $_SESSION['id']; //publisher_id
        $title    = $_POST['title'];
        $author   = $_POST['author'];
        $desc     = $_POST['description'];
        $pages    = $_POST['pages'];
        $lang     = $_POST['language'];
        $price    = $_POST['price'];

        //menampung data file yang diupload
        $filename = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $type1 = explode('.', $filename);
        $type2 = $type1[1]; //array 0 berisi nama file, array 1 berisi tipe file

        $newname = 'book' . time() . '.' . $type2;

        //menampung data format file yang diizinkan
        $allowed_type = array('jpg', 'jpeg', 'png', 'gif');

        // Upload PDF/DOCX
        $pdf = $_FILES['pdf']['name'];
        $pdf_type = $_FILES['pdf']['type'];
        $pdf_size = $_FILES['pdf']['size'];
        $pdf_tem_loc = $_FILES['pdf']['tmp_name'];
        $type_pdf = explode('.', $pdf);
        $type_pdf2 = $type_pdf[1];

        $location = "content/";
        $pdf_new_name = 'content' . time() . '.' . $type_pdf2;

        $allowed_type_pdf = array('pdf', 'doc', 'docx');

        //validasi format file
        if (!in_array($type2, $allowed_type)) { //jika format file tidak terdapat dalam tipe yang diizinkan
            echo '<script>alert("File Format For Book Cover is not allowed!")</script>';
        } else if (!in_array($type_pdf2, $allowed_type_pdf)) {
            echo '<script>alert("File Format For Book Content is not allowed!")</script>';
        } else {
            //jika format file sesuai dengan yang ada di dalam array tipe diizinkan
            //proses upload file sekaligus insert ke database
            move_uploaded_file($tmp_name, 'books/' . $newname);

            move_uploaded_file($pdf_tem_loc, $location . $pdf_new_name);

            /* query insert untuk tambah buku bagi publisher */
            $i = "INSERT INTO buku(genre_id,publisher_id,judul,penulis,deskripsi,jumlah_halaman,bahasa,harga,gambar_cover,book_content) 
            VALUES ('$genre_id','$id','$title', '$author', '$desc', '$pages', '$lang', '$price', '$newname', '$pdf_new_name')";

            $insert = mysqli_query($koneksi, $i);
            if ($insert) {
                echo '<script>alert("Data has been added successfully")</script>';
                echo '<script>window.location="publisherbooks-data.php"</script>';
            } else {
                echo 'gagal' . mysqli_error($koneksi);
            }
        }
    }
    ?>
    <script>
        CKEDITOR.replace('description');
    </script>
</body>

</html>