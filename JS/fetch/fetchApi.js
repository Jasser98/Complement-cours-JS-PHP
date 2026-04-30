/*
fetch() est une fonction JS qui permet d’envoyer des requêtes HTTP vers un serveur (API) afin de récupérer ou envoyer des données, sans recharger la page.
Elle est surtout utilisée pour communiquer avec le backend depuis le frontend.
*/



// fetch('https://fakestoreapi.com/products')
//                 .then((res) => console.log(res))






// let product = fetch('https://fakestoreapi.com/products')
//                 .then((res) => console.log(res.json()))




// let product = fetch('https://fakestoreapi.com/products')
//                 .then((res) => res.json())
//                 .then ((product) => console.log(product))




// let product = fetch('https://fakestoreapi.com/products/1')
//                 .then((res) => res.json())
//                 .then ((product) => console.log(product))
// console.log(product)






// let productList = function() {
//      fetch('https://fakestoreapi.com/products')
//                 .then((res) => res.json())
//                 .then ((product) => console.log(product))
// }
// productList()






/*
let productList = async function() {
    let products = await fetch('https://fakestoreapi.com/products/20')
                .then((res) => res.json())
                .then ((product) => console.log(product))
}
productList()
*/





let productList = async function(id) {
    let products = await fetch('https://fakestoreapi.com/products/'+id)
                .then((res) => res.json())
                .then ((product) => console.log(product))
}
productList(50)



