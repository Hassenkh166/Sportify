<?php
require "../config.php";
session_start();
if($_SERVER["REQUEST_METHOD"]=="POST"){
  $email= $_POST["email"];
  $password =$_POST["password"];

  $stmt = $pdo->prepare("SELECT * FROM usres WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $error = "Email introuvable";
} else {
    if ($password == $user["password"]) {
        $_SESSION["user"] = $user;
        header("Location: accueil.php");
        exit();
    } else {
        $error = "Mot de passe incorrect";
    }
}
}else {
   session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet"> 
</head>
<body>
    <?php include '../includes/nav-bar.php'?>
    <div class="centered-section" >
        <div class="card col-md-6 ">
            <h2 class="text-center">Login</h2>
            <?php 
            if(isset($error)){
              echo"<div class='error-container'>
                  <p class='text-danger text-center'>$error</p>
              </div>"; 
            }
            ?>
           <form method="POST" onsubmit="return">
             <div class="mb-3">
                <label for="email" class="form-label">Email :</label>
                <input class="form-control" id="email" name="email" required>
             </div>
             <div class="mb-3">
               <label class="form-label" for="password">Password :</label>
               <input type="password" class="form-control" name="password" id="password" required>
             </div>

             <button class="btn btn-dark w-100 mb-3" type="submit" id="btnCnx" >Connecter</button>
             <div class="text-center">
                   <p>Vous n'avez pas un compte ?  
                   <a href="register.php" class="register-link">Créez votre compte</a>
                   </p>
             </div>
           </form>
        </div>
    </div>
        <!-- Footer -->
        <?php include '../includes/footer.php';?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




