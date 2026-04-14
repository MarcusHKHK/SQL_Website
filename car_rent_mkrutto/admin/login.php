<?php
include("config.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($yhendus, $_POST['username']);
    $password = $_POST['password'];

    $paring = "SELECT * FROM users WHERE username = '$username'";
    $valjund = mysqli_query($yhendus, $paring);
    
    if ($kasutaja = mysqli_fetch_assoc($valjund)) {
        if (password_verify($password, $kasutaja['password_hash'])) {
            
            // 1. Store the role and username in the session
            $_SESSION['username'] = $kasutaja['username'];
            $_SESSION['role'] = $kasutaja['role'];
            $_SESSION['user_id'] = $kasutaja['id'];

            // 2. Logic to redirect based on role
            if ($_SESSION['role'] === 'admin') {
                header("Location: index.php"); // Or your admin dashboard
            } else {
                header("Location: ../index.php"); // Send normal users to the main site
            }
            exit();
        }
    }
    $viga = "Vale kasutajatunnus või parool!";
}
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Autorent</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <style>
            body, html {
                height: 100%;
                margin: 0;
            }
            .bg-image {
                background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://loremflickr.com/1920/1080/car');

                background-position: center;
                background-repeat: no-repeat;
                background-size: cover;
                height: 100vh;
                width: 100%;
            }
        </style>
    </head>
    <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary  border-bottom">
        <div class="container">
          <a class="navbar-brand fw-bold" href="http://localhost/car_rent_mkrutto/index.php">Autorent</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="http://localhost/car_rent_mkrutto/admin/login.php">Logi sisse</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="http://localhost/car_rent_mkrutto/">Koduleht</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Kondakt</a>
              </li>
            </ul>
            <form class="d-flex" role="logout">
              <a href="http://localhost/car_rent_mkrutto/admin/logout.php" class="btn btn-outline-secondary">Logout</a>
              </form>
          </div>
        </div>
    </nav>
    <div class="bg-image d-flex align-items-center justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">

            <div class="card shadow-lg border-0 bg-white bg-opacity-75" style="backdrop-filter: blur(10px);">
                <div class="card-body p-5">
                    <h2 class="text-center fw-bold mb-4">Sisse logimine</h2>
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kasutajanimi</label>
                            <input type="text" name="username" class="form-control form-control-lg" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Parool</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">Logi sisse</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="http://localhost/car_rent_mkrutto/" class="text-decoration-none text-muted small">Tagasi kodulehele</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>