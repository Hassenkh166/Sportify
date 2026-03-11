
<?php
require "../config.php" ;
session_start();
$avis = $pdo->prepare("SELECT * FROM avis ");
$avis->execute() ;
$avis = $avis->fetchAll(PDO::FETCH_ASSOC) ;
if($_SERVER['REQUEST_METHOD']=='POST'){
    $rate = $_POST['rating'];
    $feedback = $_POST['feedback'];
    $user_id = $_SESSION['user']['id'] ;
    $date = date("Y-m-d H:i:s") ;
    $stmt = $pdo->prepare("INSERT INTO avis (user_id,nom ,prenom,message, nb_stars ,date) VALUES (?, ?, ? , ?, ?, ?)");
    $stmt->execute([$user_id,$_SESSION["user"]["nom"],$_SESSION["user"]["prenom"],$feedback,$rate ,$date]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sportify - Accueil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css?v=1.9" rel="stylesheet">
 
</head>
<body class="body-secondary">

  <!-- Navbar -->
 <?php include '../includes/nav-bar.php'?>
<!-- carousel-slider-->
 <?php include '../includes/carousel-slider.php'?>
  <!-- Pourquoi nous -->
<section class="d-flex flex-column mt-5 bg-dark p-3">
  <h2 class="text-center text-light">Pourquoi choisir Sportify ?</h2> 
  <div class="row text-center justify-content-between mt-5 p-2" >
    <div class="card col-md-3">
      <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
      <h5>Facile à utiliser</h5>
      <p>Interface intuitive pour naviguer et réserver en quelques clics.</p>
    </div>
    <div class="card col-md-3">
      <i class="bi bi-basket" style="font-size: 2rem;"></i>
      <h5>Activités variées</h5>
      <p>Football, Yoga, Natation, et bien plus à découvrir chaque semaine.</p>
    </div>
    <div class="card col-md-3">
      <i class="bi bi-lightning" style="font-size: 2rem;"></i>
      <h5>Inscriptions rapides</h5>
      <p>Réservez votre place instantanément, sans complications.</p>
    </div>
  </div>
</section>


  <!-- Temoignages -->
  <section class="mx-3 d-flex flex-column justify-content-center" style="height: 70vh;">
  <h2 class="text-center">Ce que nos utilisateurs disent</h2>

  <div class="d-flex overflow-auto gap-3 mt-5" style="scroll-snap-type: x mandatory;">
    <div class="card flex-shrink-0 col-md-3" style="scroll-snap-align: start;max-width :300px;">
    <div class="card-body d-flex justify-content-center align-items-center" style="height: 200px;">
        <?php
           if(isset($_SESSION['user'])){
            echo '<button class="btn btn-dark rounded-circle" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#feedbackModal" style="width: 60px; height: 60px; display: flex; justify-content: center; align-items: center;">
            <i class="bi bi-plus"></i>  
          </button>' ;
           }else {
            echo '<button class="btn btn-outline-dark" onclick="window.location.href=\'login.php\'">Se connecter</button>';
          }
        ?>
    </div>
    </div>
    <?php
      foreach ($avis as $a) {
        $name = $a['prenom']." ".$a['nom'] ;
        $message = $a['message'] ;
        $nb_stars = $a['nb_stars'] ; 
        
        echo '
        <div class="card flex-shrink-0 col-md-3" style="scroll-snap-align: start; max-width: 300px;">
      <div class="card-body">
        <h5 class="card-title">'.$name.'</h5>
        <h6 class="card-subtitle mb-2 text-muted" >'.str_repeat('★',$nb_stars).'</h6>
        <p class="card-text">'.$message.'</p>
      </div>
    </div>
        ';
      }
    ?>
  </div>
</section>


  <!-- Footer -->
  <?php
  include '../includes/footer.php' ;
  ?>

   <!-- La modale -->
   <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" style="display: none" >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="feedbackModalLabel">Donner votre avis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="accueil.php" id="feedbackForm">
                        <div class="mb-3">
                            <label for="rating" class="form-label">Note :</label>
                            <select id="rating" class="form-select" name="rating">
                                <option value="0" disabled selected>-- Choisissez une note --</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="feedback" class="form-label">Votre avis :</label>
                            <textarea id="feedback" class="form-control" name="feedback" rows="4" required></textarea>
                        </div>
                        <button id="submit-btn" type="button" class="btn btn-dark" >Soumettre</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

   
  <script src="../js/accueil.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
