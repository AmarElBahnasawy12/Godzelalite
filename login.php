<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GODZELA</title>
    <link rel="stylesheet" href="css/acount.css">
</head>
<body>
    <form action="acount.php" method="post" >
        <div class="username" >
        <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">fristname</label>
    <input type="text" class="form-control " name="username" id="exampleInputEmail1" aria-describedby="emailHelp"></div>
    <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">lastname</label>
    <input type="text" class="form-control" name="username" id="exampleInputEmail1" aria-describedby="emailHelp"></div></div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text ">We'll never share your email with anyone else.</div>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Phon</label>
    <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"></div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  
<div class="butn">
  <button type="submit" class="btn ">Submit</button>
    <a href="home.php" class="btn btn-danger  ms-2 d-inline-block text-white text-decoration-none">
  Back to Home page
</a></div>

</form>
</body>
</html>