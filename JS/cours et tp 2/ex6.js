function login() {

    let user, pass;
    let essais = 0;

    do {
        user = prompt("Login :");
        pass = prompt("Mot de passe :");

        essais++;

        if (user === "admin" && pass === "1234") {
            document.getElementById("res").innerHTML =
                "Connexion réussie";
            return;
        }

    } while (essais < 3);

    document.getElementById("res").innerHTML =
        "Compte bloqué";
}
