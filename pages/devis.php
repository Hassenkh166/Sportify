<?php
require '../config.php';
session_start();
$get_courses = $pdo->prepare('select * from activite ;') ;
$get_courses->execute() ;

$courses = $get_courses->fetchAll(PDO::FETCH_ASSOC) ;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css?v=1.5" rel="stylesheet">  

</head>
<body>
    <?php include '../includes/nav-bar.php' ?>

    <div class="container col-md-6"> 
        <div class="card mb-3 mt-5">
           <form method="POST" action="envoi_devis.php" onsubmit="return verification()">
            <h2 class="mb-3 text-center">Demander un devis</h2>
              <div class="mb-3">
                 <label class="form-label" for="email">Email</label>
                 <input type="email" class="form-control " id="email" name="email" required>
              </div>

              <div class="mb-3">
                <label class="form-label" for="discpline">Discpline</label>
                  <div class="btn-group btn-group-toggle d-flex flex-column flex-sm-row " id="discpline" name="discpline" role="group" >
                  <button type="button" class="btn btn-outline-dark" data-toggle="button" onclick="toggle('discpline',this,'individuel')">Individuel</button>
                  <button type="button" class="btn btn-outline-dark" data-toggle="button" onclick="toggle('discpline',this,'collectif')">Collectif</button>
                  <input type="hidden" name="selected_discpline" value="">
                </div>
                <p class="error-message" id="discpline_error" style="display: none;">Selectionnez un discpline</p>
              </div>
              
              <div class="mb-3">
                <label class="form-label" for="cours">Cours</label>
                <select class="form-select" id="cours" name="cours" required>
                    <option value="" selected disabled>-- Choisissez le cours -- </option>
                     <?php
                      foreach($courses as $course){
                        echo "<option value=".$course['title'].">".$course['title']."</option>";
                      }
                     ?>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label" for="objectif">Objectif</label>
                <select class="form-select" id="objectif" name="objectif" required>
                    <option value="" selected disabled>-- Choisissez le cours -- </option>
                     <?php
                      $objectifs = ["Prise de masse","Prise de masse","Amélioration de l’endurance","Remise en forme"];
                      foreach($objectifs as $objectif){
                        echo "<option value=".$objectif.">".$objectif."</option>";
                      }
                     ?>
                </select>
              </div>
              <div class="mb-3" >
                <label class="form-label" for="niveau">Niveau</label>
                <div class="btn-group btn-group-toggle d-flex flex-column flex-sm-row" id="niveau" name="niveau" role="group" aria-label="Choix d'option" >
                <button type="button" class="btn btn-outline-dark" data-toggle="button" onclick="toggle('niveau',this,'debutant')">Debutant</button>
                <button type="button" class="btn btn-outline-dark" data-toggle="button" onclick="toggle('niveau',this , 'intermediaire')">Intermédiaire</button>
                <button type="button" class="btn btn-outline-dark" data-toggle="button" onclick="toggle('niveau',this , 'avance')">Avancé</button>
                <input type="hidden" name="selected_niveau" value="">    
              </div>
                <p class="error-message" id="niveau_error" style="display: none;">Selectionnez un niveau</p>
              </div>
              <div class="mb-3 d-flex flex-column">
                <label class="form-label" for="message">Message</label>
                <textarea aria-rowcount="3" id="message" name="message"></textarea>
              </div>

              <button class="btn btn-dark w-100" type="submit" id="submit_btn" >Envoyer</button>

           </form>
        </div>

    </div>

    <!-- Footer -->
     <?php include '../includes/footer.php';?>

  <script src="../assets/js/devis.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>