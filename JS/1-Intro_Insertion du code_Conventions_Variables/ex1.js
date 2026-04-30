function ajouterCinq() {
  var champ = document.getElementById("nombre");
  var valeur = parseInt(champ.value);
  valeur += 5;
  champ.value = valeur;
}
