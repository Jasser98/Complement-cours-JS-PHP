<?php


// fonction ne retourne pas de valeur
function afficherNom($nom) {
    echo "Nom : " . $nom;
}

afficherNom("Ali");



//fonction retourne valeur
// function addition($a, $b) {
//     return $a + $b;
// }

// $resultat = addition(3, 2);

// echo $resultat;


/*
// fonction retourne plusieurs valeurs
function calcul($x, $y) {
    $somme = $x + $y;
    $produit = $x * $y;

    return [$somme, $produit];
}

$resultat = calcul(2, 3);

echo "Somme : " . $resultat[0] . "<br>";
echo "Produit : " . $resultat[1];
*/




/*
//Fonction avec paramètre par défaut
function direBonjour($nom = "Invité") {
    echo "Bonjour " . $nom;
}

direBonjour();        // sans paramètre
direBonjour("Ali");   // avec paramètre
*/


/*
//fonction avec nombre variable de paramètres
function somme(...$nombres) {

    $total = 0;

    foreach ($nombres as $n) {
        $total += $n;
    }

    return $total;
}

echo somme(2, 3);
echo "<br>";
echo somme(1, 2, 3, 4);
*/


// Portée des variables
// variable locale : accessible uniquement dans la fonction
// function test1() {
//     $x = 10; // variable locale
//     echo $x;
// }

// test1();


// variable globale : accessible dans tout le script
// $x = 5;

// function test2() {
//     global $x;
//     echo $x;
// }

// test2();


/*
// variable statique : conserve sa valeur entre les appels de la fonction
function compteur() {
    static $x = 0; // variable statique
    $x++;
    echo $x . "<br>";
}

compteur();
compteur();
compteur();
*/



/*
// Passage de paramètres par valeur
// function ajouter($x) {
//     $x = $x + 10;
// }

// $a = 5;

// ajouter($a);

// echo $a;

// Passage de paramètres par référence
function ajouter(&$x) {
    $x = $x + 10;
}

$a = 5;

ajouter($a);

echo $a;
*/

/*
// Fonction coditionnelle
$ok = true;

if ($ok) {
    function test() {
        echo "Fonction active";
    }
}

test();
*/



/*
// Fonction récursive
function compter($n) {

    if ($n == 0) {
        return; // stop
    }

    compter($n - 1); // appel récursif

    echo $n . "<br>";
}

compter(3);
*/



/*
//Exercice : 

function calculMoyenne($n1, $n2, $n3) {
    return ($n1 + $n2 + $n3) / 3;
}

function estAdmis($moyenne) {
    if ($moyenne >= 10) {
        return "Admis";
    } else {
        return "Refusé";
    }
}

function afficherResultat($nom, $moyenne, $resultat) {
    echo "Nom : " . $nom . "<br>";
    echo "Moyenne : " . $moyenne . "<br>";
    echo "Résultat : " . $resultat;
}


$nom = "Ali";
$n1 = 12;
$n2 = 10;
$n3 = 14;

$moyenne = calculMoyenne($n1, $n2, $n3);
$resultat = estAdmis($moyenne);

afficherResultat($nom, $moyenne, $resultat);
*/

