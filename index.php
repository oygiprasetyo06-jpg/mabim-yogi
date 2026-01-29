
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mabim 2026</title>
    <link rel="icon" href="" />
    <!-- style css external -->
    <link rel="stylesheet" href="asset/css/style.css">

</head>
<body>
    <!-- Belajar php -->
     <div class="login-class ">
        <h1 class="judul-login">Login</h1>
    
<form action="login.php" method="post">
  <label for="username"><b>Username</b><br></label>
  <input type="text" id="username" name="username" placeholder="username"><br>
   <label for="email"><b>Email</b><br></label>
  <input type="text" id="email" name="email" placeholder="email"><br><br>
  <label for="password"><b>Password</b><br></label>
  <input type="password" id="password" name="password" placeholder="password"><br><br>
  <input type="submit" value="Login" class="login-button">
</form> 
<p id="message"></p>
<div id="notification" class="notification"></div>

<script src="asset/js/script.js"></script>


</div>
</body>
</html>

