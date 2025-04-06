<?php
session_start();
 if($_SERVER['REQUEST_METHOD']=='POST'){
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];
    
    //mail($email, "Contact Form Submission", $message, "From: $first_name $last_name <$email>");
    echo "
    <div class='alert alert-success mt-5' role='alert'>
    Votre message a bien été envoyé. Merci de nous avoir contactés !
  </div>
    ";
 }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css?v=1.8" rel="stylesheet">
    
</head>
<body >
    <?php include '../includes/nav-bar.php'?>
    <div class="container col-md-6  mt-5">
        <div class="card">
        <h1 class="text-center mb-4">Contact Us</h1>
        <div class="d-flex justify-content-center ">
                <div class="contact-form w-100 p-3">
                    <form  method="POST">
                        <div class="d-flex flex-column flex-sm-row justify-content-between">
                        <div class="mb-3 w-100 m-2">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="mb-3 w-100 m-2">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                        </div>
                        
                        <div class="d-flex flex-column flex-sm-row justify-content-between">
                        <div class="mb-3 w-100 m-2">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3 w-100 m-2">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="number" class="form-control" id="phone" name="phone" required>
                        </div>
                        </div>



                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Send Message</button>
                    </form>
                </div>
        </div>
        </div>
        
    </div>
    <!-- Footer -->
     <?php include '../includes/footer.php'?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>