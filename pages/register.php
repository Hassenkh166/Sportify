<?php
require '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lastname = $_POST["lastname"];
    $firstname = $_POST["firstname"];
    $tel = $_POST["phone"];
    $email = $_POST["email"];
    $gender = $_POST["gender"];
    $datenaissance = $_POST["dob"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM usres WHERE email = ?");
    $stmt->execute([$email]);

    if($stmt->rowCount() > 0) {
      $error = "l'utilisateur existe deja dans la base" ;
    }else{
        $stmt = $pdo->prepare("INSERT INTO usres (nom, prenom, tel , email , gender , date_naissance ,password) 
                                      VALUES(?,?,?,?,?,?,?) ");
        if ($stmt->execute([$lastname, $firstname, $tel ,$email ,$gender ,$datenaissance , $password])) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Erreur lors de l'inscription.";
        }

    }
   
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sportify | Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet"> 
</head>
<body>
<?php include '../includes/nav-bar.php' ;?>
<div class="container col-md-6 mt-5">
    <div class="card">
        <h2 class="text-center">Inscription</h2>
        <?php if (isset($error)) echo "<p class='text-danger text-center'>$error</p>"; ?>
        <form method="POST" onsubmit="return validateForm()">
            <div class="mb-3">
                <label for="lastname" class="form-label">Nom</label>
                <input type="text" class="form-control" id="lastname" name="lastname" required>
            </div>
            <div class="mb-3">
                <label for="firstname" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="firstname" name="firstname" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Numéro de téléphone</label>
                <input type="tel" class="form-control" id="phone" name="phone" required>
                <p class="error-message" id="phone_error">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
                <p class="error-message" id="email_error"></p>
            </div>
            <div class="mb-3">
                <label class="form-label">Genre</label>
                <div>
                    <input type="radio" id="male" name="gender" value="male" required>
                    <label for="male">Homme</label>
                    <input type="radio" id="female" name="gender" value="female" required>
                    <label for="female">Femme</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="dob" class="form-label">Date de naissance</label>
                <input type="date" class="form-control" id="dob" name="dob" required>
                <p class="error-message" id="phone_error"></p>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                <p id="password_error" class="error-message"></p>
            </div>
            <button type="submit" class="btn btn-dark w-100">S'inscrire</button>
        </form>
    </div>
</div>
<div style="height: 50px;"></div>
    <!-- Footer -->
    <?php include '../includes/footer.php';?>

<script src="../assets/js/register.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

