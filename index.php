<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
        <header class="bg-dark p-3">
            <h1 class="text-center" style="color: #FFEC8B;">Bienvenue sur Sportify</h1>
        </header>

    <div class="col-md-6 col-lg-4 mx-auto mt-5 mb-5" >
      <div class="card shadow-sm rounded-4 pb-4" style="background-color: #f8f9fa;" onmouseover="this.style.transform='scale(1.05)';this.style.border='0.7px solid #007bff';"
              onmouseout="this.style.transform='scale(1)';this.style.border='none';"> 
        <div class="card-body text-center p-4"> 
          <div class="mb-4">
            <img 
              src="./assets/Sportify.png" 
              class="img-fluid rounded-circle" 
              style="width: 180px; height: 180px; object-fit: contain;"
              alt="Sportify Logo"
              onmouseover="this.style.transform='scale(1.05)';this.style.border='0.7px solid #007bff';"
              onmouseout="this.style.transform='scale(1)';this.style.border='none';"
            >
          </div>
          
          <button 
            class="btn btn-primary px-4 py-2 fw-bold" 
            style="width: 80%; transition: all 0.3s;"
            onmouseover="this.style.transform='scale(1.05)'" 
            onmouseout="this.style.transform='scale(1)'"
            onclick="window.location.href='./pages/accueil.php'"
          >
            Commencer
          </button>
        </div>
      </div>
    </div>

    <div class="mt-auto mb-0">
            <?php include "./includes/footer.php";?>
    </div>
     
</body>
</html>
