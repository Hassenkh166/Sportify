<?php
require '../config.php';
session_start();

$user_inscriptions =[] ;
if(isset($_SESSION['user'])){
if(isset($_POST['inscription'])){
        $add_inscription = $pdo->prepare('insert into inscriptions (id_user ,  id_activite , date_inscription) values (?,?,?)');
        $add_inscription->execute([$_SESSION['user']['id'], $_POST['inscription'] , date("Y-m-d")]);
}

$fetch_inscriptions = $pdo->prepare(query: 'SELECT * FROM inscriptions WHERE id_user = ?');
$fetch_inscriptions->execute([$_SESSION['user']['id']]);
$user_inscriptions = $fetch_inscriptions->fetchAll(PDO::FETCH_ASSOC); 
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activités Sportives</title>
    <!-- Lien vers Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css?v=1.8" rel="stylesheet">
   
</head>
<body>
    <?php include '../includes/nav-bar.php'?>
    <!-- Section pour les activités sportives -->
    <div class="container mt-5 ">
        <h2 class="text-center mb-4">Nos Activités Sportives</h2>

        <div class="row">
         <?php

         $act = $pdo->prepare('select * from activite ;');
         $act->execute();


         while ($row = $act->fetch(PDO::FETCH_ASSOC)) {
            $activite = $row;
            $inscrit=false ;
            foreach($user_inscriptions as $user_inscription){
                if($user_inscription['id_activite']==$activite['id']){
                    $inscrit= true ;
                    break;
                }
            }
            include '../includes/activiteCard.php' ;
         }
            
         ?>
    
        </div>
          
    </div>

    <!-- Footer -->
    <?php include '../includes/footer.php';?>
     <script>
        
        

     </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>








































