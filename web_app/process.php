<?php
include 'koneksi.php';

if (isset($_GET['deleteuser'])) { //jika terdapat delete pada url
    $id = $_GET['deleteuser'];

    /* query untuk delete data pengguna pada halaman admin */
    $deluser = "DELETE FROM pengguna WHERE id = $id";
    $delete = mysqli_query($koneksi, $deluser);
    echo '<script>window.location="users-data.php"</script>';
}

if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = md5($_POST['password']);

    /*  query untuk update data pengguna di halaman admin */
    $updatedata = "UPDATE pengguna SET username='$username', email='$email', password='$password' WHERE id = $id";
    $update = mysqli_query($koneksi, $updatedata);
    echo '<script>alert("Data has been updated!")</script>';
    echo '<script>window.location="users-data.php"</script>';
}

/* if(isset($_GET['edit'])){
    $id = $_GET['edit'];
 */
/* query untuk edit data pengguna pada halaman admin */
/*  $editpengguna = "SELECT username, email, password FROM pengguna WHERE id = $id";

    $result = mysqli_query($koneksi, $editpengguna);
    if(count($result)==1){
        $data = mysqli_fetch_array($result);
        $username = $data['username'];
        $email = $data['email'];
        $password = $data['password'];
    }
} */


if (isset($_GET['deletepub'])) { //jika terdapat deletepub pada url
    $id = $_GET['deletepub'];

    /* query untuk delete data publisher pada halaman admin */
    $deletepub = "DELETE FROM publisher WHERE id = $id";

    $delete = mysqli_query($koneksi, $deletepub);
    echo '<script>window.location="publishers-data.php"</script>';
}

if (isset($_POST['updatepub'])) {
    $id          = $_POST['id'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $username    = $_POST['username'];
    $email       = $_POST['email'];
    $password    = md5($_POST['password']);

    /* query untuk update data publisher di halaman admin */
    $updatepub = "UPDATE publisher SET nama_lengkap='$nama_lengkap', username='$username', email='$email', password='$password' WHERE id = $id";

    $update = mysqli_query($koneksi, $updatepub);
    echo '<script>alert("Data has been updated!")</script>';
    echo '<script>window.location="publishers-data.php"</script>';
}

/* if(isset($_GET['editpub'])){
    $id = $_GET['editpub'];
    $result = mysqli_query($koneksi, "SELECT * FROM publisher WHERE id = $id");
    if(count($result)==1){
        $data         = mysqli_fetch_array($result);
        $nama_lengkap = $data['nama_lengkap'];
        $username     = $data['username'];
        $email        = $data['email'];
        $password     = $data['password'];
    }
} */

if (isset($_GET['deletebook'])) { //jika terdapat deletebook pada url
    $id = $_GET['deletebook'];

    /* query untuk delete buku pada halaman admin */
    $deletebuku = "DELETE FROM buku WHERE id = $id";
    $delete = mysqli_query($koneksi, $deletebuku);
    echo '<script>window.location="books-data.php"</script>';
}

if (isset($_POST['updatebook'])) { //update data buku(halaman admin)
    $id          = $_POST['id'];
    $img_name    = $_POST['img_name'];
    $judul       = $_POST['judul'];
    $penulis     = $_POST['penulis'];
    $des         = $_POST['deskripsi'];
    $halaman     = $_POST['halaman'];
    $bahasa      = $_POST['bahasa'];
    $content_name = $_POST['content_name'];
    $harga       = $_POST['harga'];

    //menampung data gambar yang baru
    $filename = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $type1 = explode('.', $filename);
    $type2 = strtolower(end($type1)); //array 0 berisi nama file, array 1 berisi tipe file

    $newname = 'book' . time() . '.' . $type2;

    //menampung data format file yang diizinkan
    $allowed_type = array('jpg', 'jpeg', 'png', 'gif');

    // validasi jika admin ganti gambar
    if ($filename != '') { //jika bagian upload gambar terisi

        //validasi format file
        if (!in_array($type2, $allowed_type)) { //jika format file tidak terdapat dalam tipe yang diizinkan
            echo '<script>alert("File Format For Book Cover is not allowed!")</script>';
            echo '<script>window.location="books-data.php"</script>';
        } else {
            unlink('books/' . $img_name); // gambar lama di folder di delete
            move_uploaded_file($tmp_name, 'books/' . $newname); //gambar baru disimpan ke folder
            //tampung data gambar baru
            $new_image = $newname;
        }
    } else {
        //jika admin tidak ganti gambar
        $new_image = $img_name;
    }

    $pdf = $_FILES['pdf']['name'];
    $pdf_type = $_FILES['pdf']['type'];
    $pdf_size = $_FILES['pdf']['size'];
    $pdf_tem_loc = $_FILES['pdf']['tmp_name'];
    $type_pdf = explode('.', $pdf);
    $type_pdf2 = strtolower(end($type_pdf));

    $location = "content/";
    $pdf_new_name = 'content' . time() . '.' . $type_pdf2;

    $allowed_type_pdf = array('pdf', 'doc', 'docx');

    if ($pdf != '') { //jika bagian upload book content terisi

        //validasi format file
        if (!in_array($type_pdf2, $allowed_type_pdf)) { //jika format file tidak terdapat dalam tipe yang diizinkan
            echo '<script>alert("File Format For Book Content is not allowed!")</script>';
            echo '<script>window.location="books-data.php"</script>';
        } else {
            unlink('content/' . $content_name); // content lama di folder di delete
            move_uploaded_file($pdf_tem_loc, $location . $pdf_new_name); //content baru disimpan ke folder
            //tampung data content baru
            $new_content = $pdf_new_name;
        }
    } else {
        //jika admin tidak ganti content
        $new_content = $content_name;
    }

    /* query untuk update data buku pada halaman admin */
    $updatebuku = "UPDATE buku SET judul='$judul', penulis='$penulis', deskripsi='$des', jumlah_halaman='$halaman', bahasa='$bahasa', harga='$harga', gambar_cover='$new_image', book_content='$new_content' WHERE id = $id";

    $update = mysqli_query($koneksi, $updatebuku);
    echo '<script>alert("Data has been updated!")</script>';
    echo '<script>window.location="books-data.php"</script>';
}

if (isset($_GET['deletepubbook'])) { //jika terdapat deletepubbook pada url
    $id = $_GET['deletepubbook'];

    /* query untuk delete buku pada halaman admin */
    $deletebuku = "DELETE FROM buku WHERE id = $id";
    $delete = mysqli_query($koneksi, $deletebuku);
    echo '<script>window.location="publisherbooks-data.php"</script>';
}

if (isset($_POST['updatepubbook'])) { //update data buku (Halaman publisher)
    $id          = $_POST['id'];
    $img_name    = $_POST['img_name'];
    $judul       = $_POST['judul'];
    $penulis     = $_POST['penulis'];
    $des         = $_POST['deskripsi'];
    $halaman     = $_POST['halaman'];
    $bahasa      = $_POST['bahasa'];
    $content_name = $_POST['content_name'];
    $harga       = $_POST['harga'];

    //menampung data gambar yang baru
    $filename = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $type1 = explode('.', $filename);
    $type2 = strtolower(end($type1)); //array 0 berisi nama file, array 1 berisi tipe file

    $newname = 'book' . time() . '.' . $type2;

    //menampung data format file yang diizinkan
    $allowed_type = array('jpg', 'jpeg', 'png', 'gif');

    // validasi jika admin ganti gambar
    if ($filename != '') { //jika bagian upload gambar terisi

        //validasi format file
        if (!in_array($type2, $allowed_type)) { //jika format file tidak terdapat dalam tipe yang diizinkan
            echo '<script>alert("File Format For Book Cover is not allowed!")</script>';
            echo '<script>window.location="books-data.php"</script>';
        } else {
            unlink('books/' . $img_name); // gambar lama di folder di delete
            move_uploaded_file($tmp_name, 'books/' . $newname); //gambar baru disimpan ke folder
            //tampung data gambar baru
            $new_image = $newname;
        }
    } else {
        //jika publisher tidak ganti gambar
        $new_image = $img_name;
    }

    $pdf = $_FILES['pdf']['name'];
    $pdf_type = $_FILES['pdf']['type'];
    $pdf_size = $_FILES['pdf']['size'];
    $pdf_tem_loc = $_FILES['pdf']['tmp_name'];
    $type_pdf = explode('.', $pdf);
    $type_pdf2 = strtolower(end($type_pdf));

    $location = "content/";
    $pdf_new_name = 'content' . time() . '.' . $type_pdf2;

    $allowed_type_pdf = array('pdf', 'doc', 'docx');

    if ($pdf != '') { //jika bagian upload content terisi

        //validasi format file
        if (!in_array($type_pdf2, $allowed_type_pdf)) { //jika format file tidak terdapat dalam tipe yang diizinkan
            echo '<script>alert("File Format For Book Content is not allowed!")</script>';
            echo '<script>window.location="books-data.php"</script>';
        } else {
            unlink('content/' . $content_name); // content lama di folder di delete
            move_uploaded_file($pdf_tem_loc, $location . $pdf_new_name); //content baru disimpan ke folder
            //tampung data content baru
            $new_content = $pdf_new_name;
        }
    } else {
        //jika admin tidak ganti content
        $new_content = $content_name;
    }
    /* query untuk update data buku pada halaman publisher */
    $updatebuku = "UPDATE buku SET judul='$judul', penulis='$penulis', deskripsi='$des', jumlah_halaman='$halaman', bahasa='$bahasa', harga='$harga', gambar_cover='$new_image', book_content='$new_content' WHERE id = $id";

    $update = mysqli_query($koneksi, $updatebuku);
    echo '<script>alert("Data has been updated!")</script>';
    echo '<script>window.location="publisherbooks-data.php"</script>';
}
