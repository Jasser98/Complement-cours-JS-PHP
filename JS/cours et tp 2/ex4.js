function verifier() {

    let age = Number(document.getElementById("age").value);

    if (age >= 18) {
    document.getElementById("res") = "Vous êtes majeur";
    } else {
    document.getElementById("res").innerHTML = "Vous êtes mineur";
    }
}
