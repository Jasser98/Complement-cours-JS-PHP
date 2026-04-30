
// let firstName = "Jasser";
// let lastName = "Jammeli";
// let age = 27;
// let phone = 20123456;
// let isStudent = false;





// let user = {
//     firstName: "Jasser",
//     lastName: "Jammeli",
//     age: 27,
//     isStudent: false
// };

// console.log(typeof user);
// console.log(user.firstName);
// console.log(user.lastName);
// console.log(user.age);
// console.log(user.isStudent);





// let user = {
//     firstName: "Jasser",
//     lastName: "Jammeli",
//     age: 27,
//     isStudent: false,

//     userName: function() {
//         return user.firstName + " " + user.lastName;
//     }
// };

// // console.log(user.userName);
// console.log(user.userName());






// let user = {
//     firstName: "Jasser",
//     lastName: "Jammeli",
//     age: 27,
//     isStudent: false,
//     phoneNumber: {
//         first: 20123456,
//         second: 90987456,
//     },

//     userName: function() {
//         return user.firstName + " " + user.lastName;
//     }
// };
// console.log(user.phoneNumber.first);
// console.log(user.phoneNumber.second);

/*
let y = 10;
let x = false;

let user = {
    firstName: "Jasser",
    lastName: "Jammeli",
    age: y,
    isStudent: false,
    active: x,
    phoneNumber: {
        first: 20123456,
        second: 90987456,
    },

    isActive: function() {
        if (user.active) {
            return "User is active";
        } else {
            return "User is not active";
        }

    },

    getAge: function() {
        if (user.age >= 18) {
            return "User is an adult";
        } else {
            return "User is a minor";
        }
    },
}
// console.log(user);
// console.log(user.isActive());
// console.log(user.getAge());
console.log(user.firstName);
console.log(user['firstName']);
console.log(user.phoneNumber.first);
console.log(user['phoneNumber']['first']);

*/


//------------------Cours--------------------
/*
let objectName = {
    // Propriétés
    property1: "value1",
    property2: "value2",
    property3: {
        subProperty1: "subValue1",
        subProperty2: "subValue2"
    },

    // Méthodes
    method1: function() {
        // Code de la méthode 1
    },

    method2: function() {
        // Code de la méthode 2
    }
}
*/
//--------------------------------------


// let user = {};
// user.firstName = "Jasser";
// user.lastName = "Jammeli";
// user.age = 27;
// user.isStudent = false;
// user.userName = function() {
//     return user.firstName + " " + user.lastName;
// };

// console.log(user.firstName);
// console.log(user.userName());  




// let user = new Object();
// user.firstName = "Jasser";
// user.lastName = "Jammeli";
// console.log(user);




//this

// let user = {
//     firstName: "Jasser",
//     lastName: "Jammeli",    
//     fullName: function() {
//         return this.firstName + " " + this.lastName;
//     }
// };

// console.log(user.fullName());


// let x = this;
// console.log(x);
// window.alert("Hello, World!");
// this.alert("Hello, World!");    









// Objets prédéfinis

// String
// let texte = "SALUT, ing-3";
// document.writeln(texte.length + "<br />");
// document.writeln(texte.replace("ing-3", "ing3-b") + "<br />");
// document.writeln(texte.toLowerCase() + "<br />");
// document.writeln(texte.toUpperCase() + "<br />");
// document.writeln(texte.indexOf("ing") + "<br />");
// document.writeln(texte.slice(4, 10) + "<br />");
// document.writeln(texte.split(" ") + "<br />");
// console.log(texte.split(" "));




//Date
// let maintenant = new Date();

// console.log(maintenant);


// let  date1 = new Date(2026, 0, 17, 10, 30, 0);
// console.log(date1);


/*

//Array
let employes = ["Jasser", "Mohamed", "Nada", "Nour", "Ali"];
let salaires = [60000, 80000, 60000, 60000];
let autresEmployes = ["Karim", "Salim", "Walid"];

// concat
document.writeln(employes.concat(autresEmployes) + "<br>");

// reverse
document.writeln(employes.reverse() + "<br>");

// join
document.writeln(employes.join(" - ") + "<br>");

// toString
console.log(employes.toString() + "<br>");

// sort
//  document.writeln(salaires.sort() + "<br>");

// indexOf
document.writeln(salaires.indexOf(60000) + "<br>");

// lastIndexOf
document.writeln(salaires.lastIndexOf(60000) + "<br>");

// splice
employes.splice(2, 2, "Michel", "Sophie");
document.writeln(employes + "<br>");

*/


/*
// Afficher les infos de window
function afficherInfos() {
    let res = document.getElementById("resultat");

    res.innerHTML += "URL : " + window.location.href + "<br>";
    res.innerHTML += "Titre : " + document.title + "<br>";
    res.innerHTML += "Nombre de frames : " + window.length + "<br>";
    res.innerHTML += "Self === Window : " + (window.self === window) + "<br>";
    res.innerHTML += "<hr>";
}

// Ouvrir une nouvelle fenêtre
function ouvrirFenetre() {
    let fen = window.open("https://developer.mozilla.org/fr/docs/Web/JavaScript", "_blank", "width=400,height=300");

    setTimeout(() => {
        alert("Fenêtre fermée ? " + fen.closed);
    }, 5000);
}

// Retour arrière
function retour() {
    window.history.back();
}

// Aller en avant
function avancer() {
    window.history.forward();
}

// Changer l’URL
function changerURL() {
    window.location.href = "https://developer.mozilla.org/fr/docs/Web/JavaScript";
}

// Lancer au chargement
window.onload = function () {
    afficherInfos();
};



*/