// let names = new Array();

// names[0] = "Ali";
// names[1] = "Mohamed";
// names[2] = "Yassine";
// names[3] = "Amira";

// console.log(names);




// let names = new Array();
// names = ["Ali", "Mohamed", "Yassine", "Amira"];

// console.log(names);
// console.log(names[0]);






// let names = ["Ali", "Mohamed", "Yassine", "Amira"];

// console.log(names);
// console.log(names[0]);



// let t = [1, 2, "Jasser", [3, 4, 5], true, null, undefined];
// console.log(t); 
// console.log(t[0]);
// console.log(t[2]);
// console.log(t[3]);
// console.log(t[3][1]);


// console.log(t.length);
// console.log(t[t.length - 1]); 







// let etudiant = [];
// etudiant.nom = "Ali";
// etudiant.age = 20;
// etudiant.prenom = "Mohamed";
// etudiant.moyenne = 15.5;

// console.log(etudiant);

// console.log(etudiant[0]);
// console.log(etudiant.age);
// console.log(etudiant.nom);
// console.log(etudiant.prenom);
// document.writeln(etudiant.moyenne);






// let tab = ["Mohamed", "Yassine"];
// tab.push("Amira");
// tab.unshift("Ali");
// tab.shift();
// tab.pop();

// console.log(tab);





// LES OPERATEURS   : 
// Mathematiques
// let a = "5";
// let b = 3;

// console.log(a + b);
// console.log(a - b);
// console.log(a * b);
// console.log(a / b);
// console.log(a % b);


// let nom = "Jasser";
// let message = "Bonjour ";

// console.log(message + nom); 


// Comparaison
// let a = 10;
// let b = "10";

// console.log(a < b);
// console.log(a <= b);
// console.log(a > b);
// console.log(a >= b);
// console.log(a == b);
// console.log(a != b);
// console.log(a === b);



// Logique
// let a = 10;
// let b = 5;

// console.log(a > 0 && b < 0);
// console.log(a > 0 || b < 0);




// unitaire
// let a = 5;
// let b = 10;

// console.log(!(a < b));


// let a = 5;

// console.log(a++);
// console.log(a);

// console.log(++a);

// console.log(a--);
// console.log(a);

// console.log(--a);
// console.log(a);




// IF : 
// let role = prompt('What is your role?');

// if (role === 'admin') {
//     document.writeln('create, <br> update,  delete');
// } 
// else if (role === 'moderator') {
//     document.writeln('create,  update');
// } 
// else {
//     document.writeln('No access');
// }





// SWITCH :

// let role = prompt('What is your role?').toLowerCase();

// switch (role) {
//     case 'admin':
//         document.writeln('create, update, delete');
        
//     break
//     case 'moderator':
//         document.writeln('create, update');
       
//     break;
//     default:
//         document.writeln('No access');
// }




// DO WHILE :
// let compteur = 0;
//  do{
//     console.log(compteur);
//     compteur++;
// } while (compteur < 5);


// while :
// let compteur = 0;
// while (compteur < 5) {
//     console.log(compteur);
//     compteur++;
// }


// FOR :

// let langages = ["C++", "Java", "Python", "JavaScript"];

//  for( i in langages) {
//     document.writeln(langages[i] + "<hr />");
// }

// let t = [1,2,3,4,5];

// for (let i = 0; i < t.length; i++) {
//     console.log(t[i]);
// }






// FUNCTION : 
// function createArray(a, b,c) {
//     return [a, b, c];
// }

// console.log(createArray(5, 10, 15));












function newF() {
    console.log("Hello world");
}
// clearTimeout(setTimeout(newF, 1000));



var time = setInterval(newF, 2000);
clearTimeout(time);