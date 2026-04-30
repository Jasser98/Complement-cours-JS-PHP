function calculer() {

    let tab = [
        Number(document.getElementById("p1").value),
        Number(document.getElementById("p2").value),
        Number(document.getElementById("p3").value)
    ];

    let total = 0;

    for (let i = 0; i < tab.length; i++) {
        total += tab[i];
    }

    if (total >= 100) {
        total = total - total * 0.1;
    }

    document.getElementById("res").innerHTML =
        "Total : " + total + " DT";
}
