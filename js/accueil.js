
document.getElementById("submit-btn").onclick = function(event) {
  event.preventDefault();     
  var modalElement = document.getElementById('feedbackModal');
  var modalInstance = bootstrap.Modal.getInstance(modalElement);
  let rate = document.getElementById("rating").value;
  let feedback = document.getElementById("feedback").value;


  let formData = new FormData();
  formData.append('rating', rate);
  formData.append('feedback', feedback);

  if(rate!=0 && feedback !=""){
  fetch('accueil.php', {
  method: 'POST',
  body: formData
  }).then(response => {
  if (response.ok) {
  alert("Merci pour votre avis !");
  modalInstance.hide();
  } else {
  console.log('Erreur de réponse :', response.statusText);
  alert("Erreur lors de l'envoi de l'avis.");
  }
  }).catch(error => {
  console.error('Erreur:', error);
  })
  }

};
