function submitForm(event) {
  event.preventDefault();

  const nome = document.getElementById('nome').value;
  const email = document.getElementById('email').value;
  const messaggio = document.getElementById('messaggio').value;

  const regexNome = /^[A-Za-z]+$/;
  if (!regexNome.test(nome)) {
    alert("Il nome deve contenere solo lettere!");
    return;
  }

  const dati = new FormData();
  dati.append("nome", nome);
  dati.append("email", email);
  dati.append("messaggio", messaggio);

  fetch("visual.php", {
    method: "POST",
    body: dati
  })
  .then(response => response.text())
  .then(result => {
    if (result.trim() === "OK") {
      alert("Messaggio inviato con successo!");
      event.target.reset();
    } else {
      alert(result);
    }
  })
.catch(error => {
  alert("Errore di connessione al server");
  console.error(error);
});
}