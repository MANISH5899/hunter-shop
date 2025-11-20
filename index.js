import { foodItem } from "./fooditem.js";

function displayItems() {
    var biryani = document.getElementById("biryani");
    var paneer = document.getElementById("paneer");
    var chicken = document.getElementById("chicken");
    var vegetable = document.getElementById("vegetable");
    var chinese = document.getElementById("chinese");
    var southIndian = document.getElementById("south-indian");

    const categories = {
        biryani: foodItem.filter(i => i.category === "biryani"),
        chicken: foodItem.filter(i => i.category === "chicken"),
        paneer: foodItem.filter(i => i.category === "paneer"),
        vegetable: foodItem.filter(i => i.category === "vegetable"),
        chinese: foodItem.filter(i => i.category === "chinese"),
        southIndian: foodItem.filter(i => i.category === "south indian"),
    };

    function createCard(item) {
        var itemCard = document.createElement("div");
        itemCard.setAttribute("id", "item-card");

        var cardTop = document.createElement("div");
        cardTop.setAttribute("id", "card-top");

        var star = document.createElement("i");
        star.setAttribute("class", "fa fa-star");
        star.setAttribute("id", "rating");
        star.innerText = " " + item.rating;

        var heart = document.createElement("i");
        heart.setAttribute("class", "fa fa-heart-o add-to-cart");
        heart.setAttribute("onclick", `addToCart(${item.id})`);

        cardTop.appendChild(star);
        cardTop.appendChild(heart);

        var img = document.createElement("img");
        img.src = item.img;

        var name = document.createElement("p");
        name.setAttribute("id", "item-name");
        name.innerText = item.name;

        var price = document.createElement("p");
        price.setAttribute("id", "item-price");
        price.innerText = "Price : ₹ " + item.price;

        var addBtn = document.createElement("button");
        addBtn.setAttribute("class", "add-btn");
        addBtn.setAttribute("onclick", `addToCart(${item.id})`);
        addBtn.innerText = "Add to Cart";

        itemCard.appendChild(cardTop);
        itemCard.appendChild(img);
        itemCard.appendChild(name);
        itemCard.appendChild(price);
        itemCard.appendChild(addBtn);

        return itemCard;
    }

    categories.biryani.forEach(item => biryani.appendChild(createCard(item)));
    categories.chicken.forEach(item => chicken.appendChild(createCard(item)));
    categories.paneer.forEach(item => paneer.appendChild(createCard(item)));
    categories.vegetable.forEach(item => vegetable.appendChild(createCard(item)));
    categories.chinese.forEach(item => chinese.appendChild(createCard(item)));
    categories.southIndian.forEach(item => southIndian.appendChild(createCard(item)));
}
displayItems();

// ----------------- CART LOGIC FIXED ----------------- //

let cartData = [];

window.addToCart = function(productId) {
    fetch("add_to_cart.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "product_id=" + productId
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
    });
};


function cartItems() {
    let tableBody = document.getElementById("table-body");
    tableBody.innerHTML = "";

    cartData.forEach(item => {
        let tr = document.createElement("tr");

        tr.innerHTML = `
            <td><img src="${item.img}" width="50"></td>
            <td>${item.name}</td>
            <td>${item.quantity}</td>
            <td>₹${item.price * item.quantity}</td>
        `;

        tableBody.appendChild(tr);
    });

    totalAmount();
}

function totalAmount() {
    let sum = 0;
    cartData.forEach(i => {
        sum += i.price * i.quantity;
    });

    document.getElementById("m-total-amount").innerText =
        "Total Amount : ₹ " + sum;

    document.getElementById("total-price").innerText =
        "Total Price : ₹ " + sum;
}

// function addToCart(id) {
//     let form = new FormData();
//     form.append("id", id);

//     fetch("add_to_cart.php", {
//         method: "POST",
//         body: form
//     })
//     .then(r => r.text())
//     .then(res => {
//         alert(res);
//     });
// }

// var btn = document.createElement("button");
// btn.className = "add-btn";
// btn.innerText = "Add to Cart";
// btn.onclick = function () { addToCart(item.id); };

// itemCard.appendChild(btn);

var addBtn = document.createElement("button");
addBtn.setAttribute("class", "add-btn");
addBtn.setAttribute("onclick", `addToCart(${item.id})`);
addBtn.innerText = "Add to Cart";

heart.setAttribute("onclick", `addToCart(${item.id})`);

function updateCartCount() {
    fetch("cart_count.php")
        .then(res => res.text())
        .then(count => {
            document.getElementById("cart-plus").innerText = " " + count + " Items";
            document.getElementById("m-cart-plus").innerText = " " + count;
        });
}

