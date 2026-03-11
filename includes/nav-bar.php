<div style="height: 50px;"></div>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3 fixed-top"  >
            <a class="navbar-brand" href="../pages/accueil.php">
            <img src="../assets/logo6.png" alt="Logo" width="120" height="60" class="d-inline-block align-top">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='accueil.php' ? 'active' : ''  ?>" href="accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='activitées.php' ? 'active' : ''  ?>" href="activitées.php">Activités Sportives</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='devis.php' ? 'active' : ''  ?>" href="devis.php">Demande de Devis</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='contact.php' ? 'active' : ''  ?>" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <?php
                          if(isset($_SESSION['user'])){
                            echo "<a class='btn btn-outline-light ms-2 ' href='logout.php'>Deconnexion</a>";
                          }else{
                            echo "<a class='btn btn-outline-light ms-2 ".(basename($_SERVER['PHP_SELF']) == 'login.php'? 'active' : '') . "' href='login.php'>Connexion</a>";
                          }
                        ?>
                    </li>
                </ul>
            </div>
    </nav>

