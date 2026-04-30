<?php

/*
$_prenom = "Ahmed";
$age = 22;
$estEtudiant ;

echo  $_prenom ;
echo "<br>";
echo $age;
*/


/*
// affectation par valeur : Lorsque vous affectez une variable à une autre sans utiliser le symbole &, les deux variables sont indépendantes l'une de l'autre. Ainsi, toute modification apportée à l'une des variables n'affectera pas l'autre variable, car elles contiennent des copies distinctes de la valeur.
$age = 25;
$copie = $age;

$copie = 30;

echo $age;   
echo "<br>";
echo $copie; 
*/


/*
// affectation par référence : Lorsque vous affectez une variable à une autre en utilisant le symbole & (ampersand), les deux variables font référence à la même valeur en mémoire. Ainsi, toute modification apportée à l'une des variables affectera également l'autre variable, car elles pointent vers la même valeur.
$employe1 = "Ahmed";
$employe2 = &$employe1;

$employe2 = "Ali";

echo $employe1; 
echo "<br>";
echo $employe2; 
*/

/*

// Opération des affectation combinées

//addition puis affectation
$x = 10;
$x += 5;
echo $x ;
echo "<br>";
// soustraction puis affectation
$m = 10;
$m -= 3;
echo $m  ;
echo "<br>";
// multiplication puis affectation
$y = 4;
$y *= 3;
echo $y ;
echo "<br>";

// division puis affectation
$z = 20;
$z /= 4;
echo $z ;
echo "<br>";

// modulo puis affectation
$v = 10;
$v %= 3;
echo $v ;
echo "<br>";

// concaténation puis affectation
$texte = "Bonjour";
$texte .= " les étudiants";
echo $texte;
*/




// CONSTANTS
/*
define("PI", 3.14);
echo PI;
echo "<br>";
const pi = 3.14;
echo pi;
*/

/*
//Vérification de l'existence d'une constante
const SITE = "Mon site";
if (defined("SITE")) {
    echo "Constante définie";
} else {
    echo "Constante non définie";
}
*/

/*
const test = "Bienvenue les étudiants";
echo test;
echo "<br>";
echo defined("ttest");
*/


/*
// Constantes prédéfinies
echo PHP_VERSION; // Affiche la version de PHP utilisée
echo "<br>";   
echo PHP_OS;        // Affiche le système d'exploitation sur lequel PHP est exécuté
echo "<br>";    
echo DEFAULT_INCLUDE_PATH; // Affiche le chemin par défaut pour les fichiers inclus
echo "<br>";
echo __FILE__; // Affiche le chemin complet du fichier en cours d'exécution
echo "<br>";
echo __LINE__; // Affiche le numéro de ligne du code en cours d'exécution
*/





//========================
    // Types de données
//========================
// LES TYPES SCALAIRES

/*
// integer : Tous les nombres entiers, positifs ou négatifs et accepte les différents formats (décimal, octal, hexadécimal et binaire).
$a = 10;
$b = -5;
$c = 0;
$x = 10;     // base 10
$y = 012;    // base 8 (octal)
$z = 0xA;    // base 16 (hexadécimal)
echo $y;
echo "<br>";
echo $z;
echo "<br>";
echo $x;
*/
/*
// les nombres réels (float ou double) : Tous les nombres à virgule flottante, positifs ou négatifs.
$prix = 19.99999999;
echo $prix;
*/


/*
// string : Une séquence de caractères entourée de guillemets simples (' ') ou doubles (" ").
$prenom = "Anis";
$nom = 'Ali';

echo $prenom;
*/


/*
// boolean : Représente une valeur de vérité, soit true (vrai) ou false (faux).
$isEtudiant = false;
$isAdmin = false;
echo $isEtudiant;
echo "<br>";    
*/


// LES TYPES COMPOSÉS

/*
// array : Un tableau qui peut contenir plusieurs valeurs, indexées ou associatives.
$notes = [12, 15, 18];
echo $notes[0];
echo "<br>";
echo $notes[1]; 
echo "<br>";
echo $notes[2]; 
*/


/*
// object : Une instance d'une classe qui peut contenir des propriétés et des méthodes.
class Etudiant {
    public $nom;
}

$e = new Etudiant();
$e->nom = "Ali";

echo $e->nom;
*/



//Les types spéciaux
/*
// null : Représente une variable sans valeur ou une variable qui a été explicitement définie à null.
$variable = null;
echo $variable; 
*/



/*
//==========================================
    // Détermination du type d’une variable
//==========================================

// gettype()
$x = 10;
echo gettype($x);
echo "<br><br>";


// is_int()
$x = 10;
echo is_int($x);
echo "<br><br>";


// is_float()
$x = 3.14;
echo is_float($x);
echo "<br><br>";


// is_string()
$x = "Bonjour";
echo is_string($x);
echo "<br><br>";


// is_bool()
$x = true;
echo is_bool($x);
echo "<br><br>";


// is_array()
$x = [1,2,3];
echo is_array($x);
echo "<br><br>";


// is_null()
$x = NULL;
echo is_null($x);
echo "<br><br>";
*/


/*
// Conversion de type (casting) ::: (int) (float) (double) (string) (bool) (array) (object)
$var = "3.52 kilomètres";

$var2 = (double) $var;
echo $var2;
echo "<br>";

$var3 = (int) $var2;
echo $var3;
*/

/*
// Conversion permanente
$var = "3.52 kilomètres";

settype($var, "double");
echo $var;
echo "<br>";

settype($var, "integer");
echo $var;
*/



// Contrôle de l’état d’une variable
/*
// isset() : Vérifie si une variable est définie et n'est pas null.
$var = "Hello";
echo isset($var);

// empty() : Vérifie si une variable est vide (null, false, 0, "", etc.).
$var = "";  
echo empty($var);
*/  




// Opérateurs numériques
/*
// +
echo 5 + 3;
echo "<br><br>";

// -
echo 10 - 4;
echo "<br><br>";

// *
echo 6 * 2;
echo "<br><br>";

// /
echo 10 / 2;
echo "<br><br>";

// %
echo 10 % 3;
echo "<br><br>";
*/

/*
// x++
$x = 5;
echo $x++;
echo "<br>";
echo $x;
echo "<br><br>";

// ++x
$x = 5;
echo ++$x;
echo "<br><br>";

// x--
$x = 5;
echo $x--;
echo "<br>";
echo $x;
echo "<br><br>";

// --x
$x = 5;
echo --$x;
*/

/*
// Fonctions mathématiques 
// abs()
echo abs(-10);
echo "<br><br>";


// sqrt()
echo sqrt(16);
echo "<br><br>";


// pow()
echo pow(2, 3);
echo "<br><br>";

// round()
echo round(3.6);
echo "<br><br>";

// max()
echo max(5, 9, 2);
echo "<br><br>";

// min()
echo min(5,  9, 2);
echo "<br><br>";

// rand()
echo rand(1, 10);
echo "<br><br>";

// pi()
echo pi();
*/



// Opérateurs booléens
/*
// Opérateurs de comparaison
// ==
echo 5 == "5";
echo "<br><br>";

// ===
echo 5 === "5";
echo "<br><br>";

// !=
echo 5 != 3;
echo "<br><br>";

// >
echo 10 > 5;
echo "<br><br>";

// <
echo 3 < 7;
echo "<br><br>";

// >=
echo 5 >= 5;
echo "<br><br>";

// <=
echo 3 <= 5;
echo "<br><br>";
*/

/*
// Opérateurs logiques
// &&
echo (5 > 3 && 10 > 5);
echo "<br><br>";

// ||
echo (5 > 3 || 2 > 10);
echo "<br><br>";

// !
echo !(5 != 3);
*/


// Instructions conditionnelles
/*
$prix = 200;

if ($prix > 200) {
    echo "Remise 20%";
}
elseif ($prix > 100) {
    echo "Remise 10%";
}
else {
    echo "Remise 5%";
}
*/

/*
//? 
$age = 20;

$resultat = ($age >= 18) ? "Majeur" : "Mineur";

echo $resultat;
*/

/*
//switch

$jour = 10;

switch ($jour) {

    case 1:
        echo "Lundi";
        break;

    case 2:
        echo "Mardi";
        break;

    case 3:
        echo "Mercredi";
        break;

    default:
        echo "Jour inconnu";
        break;
}
*/


//Correction exercice moyenne
// $note1 = 12;
// $note2 = 15;
// $moyenne = ($note1 + $note2) / 2;
// echo "La moyenne est : " . $moyenne;

