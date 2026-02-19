 <?php
include 'img.php';
session_start();

session_destroy();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
 

            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="css/style.css">
    <title>GODZELA Product</title>
</head>
<body>
   <section class="allpr py-5" id="allcontant" >
    <div class="container">
           <button type="button" class="btn btn-danger w-16 p-4 m-auto mb-5"><a href="home.php"style="color:white;text-decoration:none;"><i class="fa-solid fa-right-from-bracket"></i>
logout</a></button> 
        <div class="row g-4">
            <?php foreach($products as $name => $values): ?>
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="<?= $values['image']; ?>" class="card-img-top product-img" alt="<?= $name; ?>">
                    <div class="card-body text-center">
                        <h6 class="card-title"><?= $name; ?></h6>
                        <p class="card-text"><?= $values['desc']; ?></p>
                        <span class="price"><?= $values['price']; ?> EGP</span>
                        <button class="btn btn-dark w-100 mt-2">Add to Cart</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>

</body>
</html>
