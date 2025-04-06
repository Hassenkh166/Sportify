<?php
require '../config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'];
    $discpline = $_POST['selected_discpline'];
    $cours = $_POST['cours'];
    $objectif = $_POST['objectif'];
    $message = $_POST['message'];
    $niveau = $_POST['selected_niveau'];
    $prix=49;

    $add_demande = $pdo->prepare('insert into demande_devis(email , discpline , cours,objectif,message,niveau , date)values(?,?,?,?,?,?,?)');
    $add_demande->execute([$email,$discpline,$cours,$objectif,$message,$niveau,date('y-m-d')]);
    $to = $email; // adresse de l'utilisateur
    $subject = "Votre demande de devis personnalisé – Sportify";
    $mail_message = "
    Bonjour,
    
    Merci pour votre demande de devis concernant nos services sportifs personnalisés.
    
    Voici une estimation selon les informations que vous nous avez fournies :
    - Type de cours : $cours
    - Discpline : $discpline
    - Objectif : $objectif
    - Niveau : $niveau
    
    💰 **Prix estimé** : $prix € / mois
    
    Ce tarif est indicatif et peut être ajusté après un échange plus approfondi.  
    Nous restons à votre disposition pour affiner ce devis selon vos objectifs et disponibilités.
    
    N'hésitez pas à nous contacter si vous avez des questions ou souhaitez planifier un premier rendez-vous.
    
    Sportivement,  
    L’équipe Sportify  
    +33 07 58 60 04 36
    ";
    
    $headers = "From: contact@hassenkhlifi.com\r\n";
    $headers .= "Reply-To: contact@hassenkhlifi.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    //mail($to, $subject, $mail_message, $headers);

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" >

</head>
<body>
  <div class="container col-md-6 mt-5">

    <div class="alert alert-success bg-gradient " role="alert">
      <h4 class="alert-heading text-center">Merci pour votre demande !</h4>
      <p>Nous avons bien reçu votre demande de devis personnalisé. Un membre de notre équipe va l'examiner et vous
        enverra une estimation de prix par email dans les plus brefs délais.</p>
      <hr>
      <p><strong>Résumé de votre demande :</strong></p>
      <ul>
        <li><strong>Email :</strong> <?php echo $email; ?></li>
        <li><strong>Discpline :</strong> <?php echo $discpline; ?></li>
        <li><strong>Cours :</strong> <?php echo $cours; ?></li>
        <li><strong>Objectif :</strong> <?php echo $objectif; ?></li>
        <li><strong>Niveau :</strong> <?php echo $niveau; ?></li>
        <li><strong>Date de demande :</strong> <?php echo date('y-m-d') ; ?></li>
        <li><strong>Message :</strong> <?php echo $message; ?></li>
      </ul>
      <p>Nous vous contacterons sous 24 heures avec une estimation.</p>
      <a href="accueil.php" class="btn btn-primary w-100">D'accord</a>

    </div>
  </div>

</body>
</html>