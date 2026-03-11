function validateForm() {
    var phone = document.getElementById("phone").value;
    var email =document.getElementById("email").value;
    var password = document.getElementById("password").value;
    var confirm_password = document.getElementById("password_error").value;
    // Error messages
    var phone_error = document.getElementById("phone_error");
    var email_error = document.getElementById("email_error");
    var password_error = document.getElementById("password_error");
    var emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

    if(phone[0]!= '0' || phone.length!=10){
       phone_error.textContent = "format invalide : 0x xx xx xx xx" ;
       return false ;
    }else if(!emailRegex.test(email)) {
        email_error.textContent = "L'email n'est pas valide.";
        return false;
    }else if (password !== confirm_password) {
        confirm_password.textContent = "Les mots de passe ne correspondent pas.";
        return false;
    }else{
            return true;

    }
}