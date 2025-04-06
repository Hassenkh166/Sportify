<?php
$name = "John Doe";
$message = "J'ai adoré mon expérience avec Sportify ! Les activités sont variées et faciles à réserver.J'ai adoré mon expérience avec Sportify ! Les activités sont variées et faciles à réserver.";
$nb_stars = 4;
?>

<div class="carousel slide" id="myCarousel" data-bs-ride="carousel" >
   <div class="carousel-inner">
       <?php
       $i=0;
        while($i<5){
            include 'avisCard.php';
            $i++;
        }
       ?>
   </div>

</div>