<?php
/*
// exemple sans constructeur 

class Personne {
    public $nom;
}

$p = new Personne();
$p->nom = "Ali";

echo $p->nom;
*/

/*
// exemple avec constructeur
class Personne {
    public $nom;

    public function __construct() {
        $this->nom = "Ali";
    }
}

$p = new Personne();

echo $p->nom;
*/



// Droit d'accès aux propriétés et méthodes
/*
// public : accessible de partout
class Personne {
    public $nom = "SALAH";
}

$p = new Personne();

echo $p->nom;
*/

// private : accessible uniquement à l'intérieur de la classe
/*
class Personne {
    private $nom = "Ali";
}

$p = new Personne();

echo $p->nom; // erreur
*/
/*
class personne  {
    private $nom = "Ali";

    public function modifierPersonne($nouveauPersonne) {
        $this->nom = $nouveauPersonne;
    }

    public function afficherNom() {
        echo $this->nom;
    }
}

$p = new Personne();

$p->modifierPersonne("Jasser");

$p->afficherNom();
*/


// protected : accessible à l'intérieur de la classe et aux classes qui en héritent
/*
class Personne {
    protected $nom = "Ali";
}

$p = new Personne();

echo $p->nom; // erreur
*/
/*
class ParentClass {
    protected $nom = "Ali";
}

class Enfant extends ParentClass {

    public function afficherNom() {
        echo $this->nom;
    }
}   

$e = new Enfant();

$e->afficherNom();
*/


/*
//Réference : 
class Personne {
    public $nom;
    private $age;

    public function __construct() {
        $this->nom = "mohsen";
        $this->age = 20;
    }

    public function getAge() {
        return $this->age;
    }
}

$p = new Personne();

echo $p->nom;
echo "<br>";
echo $p->getAge();
*/



// Héritage :
class Personne {
    public $nom;
    public $prenom;

    public function __construct($n, $p) {
        $this->nom = $n;
        $this->prenom = $p;
    }
}

class Etudiant extends Personne {
    public $classe;

    public function __construct($n, $p, $c) {

        parent::__construct($n, $p);

        $this->classe = $c;
    }
}

$et = new Etudiant("Ali", "Ben Salah", "ING3");

echo $et->nom . "<br>";
echo $et->prenom . "<br>";
echo $et->classe;

