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
            <a class="navbar-brand" href="#">
                <img src="img/logo.png" width="150" height="30" class="d-inline-block align-top" alt="logo">
                <i class="fa fa-book text-primary" aria-hidden="true"></i>
            </a>
        </nav>
        <!-- search bar -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0" action="shop.php" method="get">
                <input class="form-control mr-sm-2" type="search" name="search" placeholder="Search" aria-label="Search" style="width:600px" required <?php if(isset($_GET['search'])){ ?>
                    value = "<?php echo $_GET['search']?>"
                <?php } ?>>
                <button class="btn btn-primary my-2 my-sm-0" type="submit" style="width:50px">
                    <i class="fa fa-search" aria-hidden="true"></i>
                </button>
            </form>
        </div>

        <!-- tombol Login -->
        <div class="nav justify-content-end" id="navbarSupportedContent">
            <form class="form-inline my-2 my-lg-0">
                <a class="btn btn-primary my-2 my-sm-0 mr-5 font-weight-bold" role="button" href="login.php">Sign in</a>
            </form>
        </div>
    </nav>
    <div class="container pt-2">
        <div class="jumbotron bg-white">
            <div class="row">
                <div class="col">
                    <img src="img/welcome.png" alt="Welcomee!" width="400px">
                </div>
                <div class="col pt-5 pl-0">
                    <div class="row">
                        <img src="img/play-books.svg" alt="logo" height="35px">
                        <h3 class="ml-3">Welcome to Google Play Books</h3>
                    </div>
                    <div class="row float-left">
                        <hr class="border border-primary bg-primary align-left"  width="75px" style="height:3.5px">
                    </div>
                    <div class="row float-left">
                        <p class="lead">Choose from millions of best-selling ebooks, comics, manga, and textbooks. And then read on any device, including your web browser.</p>
                    </div>
                    <div class="row float-right">
                        <p>
                            <a class="btn btn-primary btn-md font-weight-bold" href="shop.php" role="button">Shop Now</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>