<div class="col-md-4 mb-3">
   <div class="card h-100 d-flex flex-column" style="background-color:rgba(209, 227, 255, 0.3);">
   <img src="../assets/1.jpg" class="card-img-top h-50 w-50 rounded-circle mx-auto d-block" alt="...">
   
   <!-- Titre et sous-titre -->
   <div class="card-body text-center">
      <h5 class="card-title"><?php echo $name ;?></h5>
      <div class="rating">
         <?php
         $i=0 ;
         while ($i < $nb_stars) {
            echo ' <span class="bi bi-star-fill" style="color:#FFD700"></span>';
            $i++;
         }
         ?>
      </div>
      
      <!-- Avis -->
      <p class="card-text"><?php echo $message ;?></p>
   </div>
   </div>
   <!-- Image dans un cercle -->
</div>




