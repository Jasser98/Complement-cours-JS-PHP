// HOME PAGE

if (document.getElementById("list")) {

    fetch("https://fakestoreapi.com/products")

        .then(function(response) {
            return response.json();
        })

        .then(function(products) {


            for (let i = 0; i < products.length; i++) {

                let p = products[i];

                document.getElementById("list").innerHTML +=

                    "<div>" +
                    "<p>Titre : " + p.title + "</p>" +
                    "<p>Prix : " + p.price + " $</p>" +

                    "<a href='product.html?id=" + p.id + "'>" +
                    "Voir détail</a>" +

                    "<hr>" +
                    "</div>";
            }
        });
}


// PRODUCT PAGE

if (document.getElementById("product")) {

    let params = new URLSearchParams(window.location.search);

    let id = params.get("id");

    fetch("https://fakestoreapi.com/products/" + id)

        .then(function(response) {
            return response.json();
        })

        .then(function(p) {

            document.getElementById("title").innerHTML = p.title;
            document.getElementById("price").innerHTML = p.price + " $";
            document.getElementById("description").innerHTML = p.description;
            document.getElementById("category").innerHTML = p.category;
            document.getElementById("rate").innerHTML = p.rating.rate;
            document.getElementById("image").src = p.image;
        });
}