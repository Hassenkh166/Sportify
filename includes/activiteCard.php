<div class="col-md-4 mb-3">
    <div class="card h-100 d-flex flex-column">
        <img src="<?php echo $activite['image']; ?>" class="card-img-top" alt="<?php echo $activite['title']; ?>">
        <div class="card-body">
            <h5 class="course-title"><?php echo $activite['title']; ?></h5>
            <p class="course-description"><?php echo $activite['descp']; ?></p>
        </div>
        <!-- Vérifier si l'utilisateur est connecté -->
        <div class="card-footer mt-auto d-flex justify-content-center">
            <form method="POST" action="activitées.php">
                 <?php 
            if(isset($_SESSION['user'])){
                if($activite['nb_inscp'] == $activite['max_inscriptions']){
                    echo "<button id='register-btn' class='btn btn-primary register-button' disabled>session complete</button>";
                }else if (isset($inscrit)  && $inscrit == true){
                    echo "<button id='register-btn' class='btn btn-dark register-button' disabled>deja inscrit</button>";
                }else{
                    echo "<button type='' id='submitInscription' name='inscription' value=".$activite['id']." class='btn btn-primary register-button' onclick='alertRecap()').style.display=/'none/' '>S'inscrire</button>";
                }
            }else{
                echo "<a href='../pages/login.php' class='btn btn-dark'>Se connecter</a>";
            }
            ?>
            </form>
        </div>
    </div>
</div>
