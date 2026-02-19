






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <title>GODZELA</title>
    <link rel="stylesheet" href="css/style.css ?v=2">
</head>
<body>
    
    <div class="Home " id="Home">
        <nav class="navbar navbar-expand-lg ">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">GODZELA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- <div class="navbar-text text-white me-3"> -->
      

    <div class="navbar-text text-white ms-5 p-3 mb-2 bg-info-subtle text-info-emphasis rounded-pill">
    <?php 
session_start();

if(isset($_SESSION['Email'])){
    echo '<i class="fa-solid fa-user"></i> ' . htmlspecialchars($_SESSION['Email']);
}
?>

</div>



    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link " href="#Home">Home</a>
        <a class="nav-link" href="allproduct.php">All products </a>
       <a href="login.php" class="btn login-btn text-white ms-2"><i class="fa-solid fa-right-to-bracket"></i>

  Login
</a>
<a class="btn login-btn text-white ms-2" href="index.php"><i class="fa-solid fa-arrow-right-from-bracket"></i>
logout </a>

        
      </div>
    </div>
  </div>
</nav>
<div class="contant">
<h1>Welcom in my e-commerce </h1>
<p>Your one-stop online shop for premium products, great prices, and fast delivery. </p>
</div>
    </div>





<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>

</body>
</html>