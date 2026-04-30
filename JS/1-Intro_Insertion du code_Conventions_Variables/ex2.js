function verifierNote() {
  var note = parseFloat(document.getElementById("note").value);
  var resultat = (note >= 10) ? "Admis" : "Ajourné";
  document.getElementById("resultat").value = resultat;
}
