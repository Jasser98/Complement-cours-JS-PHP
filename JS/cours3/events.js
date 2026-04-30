let res = document.getElementById("resultat");

// Load
window.onload = function () {
    res.innerHTML += "Page chargée (load)<br>";
};


// Click
document.getElementById("btnClick").onclick = function () {
    res.innerHTML += "Bouton cliqué (click)<br>";
};

// MouseOver
document.getElementById("box").onmouseover = function () {
    this.style.background = "orange";
    res.innerHTML += "Souris entrée (mouseover)<br>";
};

// MouseOut
document.getElementById("box").onmouseout = function () {
    this.style.background = "lightblue";
    res.innerHTML += "Souris sortie (mouseout)<br>";
};

// Focus
document.getElementById("inputText").onfocus = function () {
    res.innerHTML += "Champ activé (focus)<br>";
};

// Blur
document.getElementById("inputText").onblur = function () {
    res.innerHTML += "Champ quitté (blur)<br>";
};

// Change
document.getElementById("selectBox").onchange = function () {
    res.innerHTML += "Valeur changée (change) : " + this.value + "<br>";
};

// Select
document.getElementById("inputText").onselect = function () {
    res.innerHTML += "Texte sélectionné (select)<br>";
};

// Submit
document.getElementById("myForm").onsubmit = function (e) {
    e.preventDefault(); // Empêche rechargement

    res.innerHTML += "Formulaire envoyé (submit)<br>";
};
