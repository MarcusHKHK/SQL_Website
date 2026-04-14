<?php
include("config.php");
include("auth.php");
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
      .hero {
        height: 300px;

      }
    </style>
  </head>
  <body>
<!-- menüü -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary  border-bottom">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Autorent</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                  <a class="nav-link" href="http://localhost/car_rent_mkrutto/index.php">Koduleht</a>
              </li>
              <?php if (isset($_SESSION['username'])): ?>
                  <li class="nav-item">
                      <a class="nav-link" href="http://localhost/car_rent_mkrutto/broneering.php">Minu broneeringud</a>
                  </li>
                  <li class="nav-item">
                      <a href="http://localhost/car_rent_mkrutto/admin/logout.php" class="btn btn-outline-secondary ms-lg-2">Logi välja (<?php echo $_SESSION['username']; ?>)</a>
                  </li>
              <?php else: ?>
                  <li class="nav-item">
                      <a class="nav-link active" href="http://localhost/car_rent_mkrutto/admin/login.php">Logi sisse</a>
                  </li>
              <?php endif; ?>
          </ul>
          <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Otsi..." aria-label="Search" name="search"/>
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
          </form>
        </div>
      </div>
    </nav>
<!-- /menüü -->

<!-- hero -->
    <div class="container py-4">
      <div class="hero bg-body-tertiary p-4 rounded">
        <div class="row  d-flex">
          <div class="col-sm-6">
            <h1 class="fw-bold">Rendi<br>auto<br>soodsalt!</h1>
            <p class="text-secondary">Lai valik autosid igaks olukorraks</p>
            <button class="btn btn-dark">Vaata autosid</button>
          </div>
          <div class="col-sm-6">
            <!-- <img class="image-fluid rounded" src="https://loremflickr.com/600/250/mustang" alt="autopilt"> -->
          </div>
        </div>
      </div>
    </div>
    <!-- Renditud autod -->
      <?php
      $userid = $_SESSION['user_id'];
      $paring = "SELECT 
                  r.id AS res_id, 
                  r.car_id, 
                  u.first_name, u.last_name, 
                  c.mark, c.model, c.image, 
                  r.start_date, r.end_date, r.total_price 
                 FROM reservations r
                 JOIN users u ON r.user_id = u.id
                 JOIN cars c ON r.car_id = c.id
                 WHERE r.user_id = '$userid'";
      $tulemus = mysqli_query($yhendus, $paring);
      if (!$tulemus) {
          die("Päringu viga: " . mysqli_error($yhendus));
      }
      while($rida = mysqli_fetch_assoc($tulemus)){
      ?>
      <div class="container mb-3">
        <div class="row px-3 py-2">
            <div class="col-sm-2 bg-dark rounded-start py-3 text-center">
              <img src="img/<?php echo $rida['image']; ?>" alt="Auto pilt" style="max-width: 100%; border-radius: 5px;">
            </div>
            <div class="col-sm-10 bg-dark rounded-end text-light">
              <h5 class="text-center py-2">Broneeringu info: <?php echo $rida['mark'] . " " . $rida['model']; ?></h5>
              <div class="carinfo px-3 pb-3">
                <p><strong>Rentnik:</strong> <?php echo $rida['first_name'] . " " . $rida['last_name']; ?></p>
                <p><strong>Periood:</strong> <?php echo $rida['start_date']; ?> kuni <?php echo $rida['end_date']; ?></p>
                <p><strong>Summa:</strong> <?php echo $rida['total_price']; ?> €</p>
                <a class="btn btn-outline-danger" href="delbroncar.php?res_id=<?php echo $rida['res_id']; ?>">Kustuta broneering</a>
              </div>
            </div>
        </div>
      </div>
      <?php } ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>