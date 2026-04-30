<?php
/*
//1. Boucle FOR : quand on connaît exactement le nombre de répétitions.
// for (initialisation; condition; incrementation)
// {
//     instructions;
// }

for ($i = 1; $i <= 5; $i++) {
    echo "Bonjour <br>";
}
*/



/*
// 2. Boucle WHILE : quand on ne connaît pas le nombre de répétitions à l'avance. Cela dépend d’une condition.
// while (condition)
// {
//     instructions;
// }

$i = 1;
while ($i <= 5) {
    echo $i . "<br>";
    $i++;
}
*/

/*
//3. Boucle DO...WHILE : similaire à la boucle WHILE, mais elle garantit que le bloc d'instructions sera exécuté au moins une fois, même si la condition est fausse dès le départ.
// do
// {
//     instructions;
// }
// while (condition);

$i = 1;

do {
    echo $i . "<br>";
    $i++;
}
while ($i <= 5);
*/

/*
//4. Boucle FOREACH : utilisée pour parcourir les éléments d'un tableau.
// foreach ($tableau as $valeur)
// {
//     instructions;
// }

$fruits = ["Pomme", "Banane", "Orange"];

foreach ($fruits as $fruit)
{
    echo $fruit . "<br>";
}
*/

/*
// 4. Instruction break en PHP : permet de sortir d'une boucle avant qu'elle ne se termine.
$tab = ["Neymar", "Ronaldo", "Messi", "Mbappe"];

for ($i = 0; $i < count($tab); $i++)
{
    if ($tab[$i][0] == "M")
    {
        echo "Le premier nom commençant par M est le n° $i : " . $tab[$i];
        break;
    }
}
*/

/*
// 5. Instruction continue en PHP : permet de sauter une itération d'une boucle et de passer à la suivante.
$tab = ["Neymar", "Ronaldo", "Messi", "Mbappe", "Maldini"];

for ($i = 0; $i < count($tab); $i++)
{
    if ($tab[$i][0] == "M")
    {
        continue;
    }
    echo "Le nom n° $i est : " . $tab[$i] . "<br>";
}
*/