function somme() {
  var a = parseFloat(document.getElementById("n1").value);
  var b = parseFloat(document.getElementById("n2").value);

  if (isNaN(a) || isNaN(b)) {
    document.getElementById("res").value = "Valeur incorrecte";
  } else {
    a += b;
    document.getElementById("res").value = a;
  }
}

function carre() {
  var a = parseFloat(document.getElementById("n1").value);

  if (isNaN(a)) {
    document.getElementById("res").value = "Valeur incorrecte";
  } else {
    a *= a;
    document.getElementById("res").value = a;
  }
}
