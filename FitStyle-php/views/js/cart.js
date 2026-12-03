/*
FitStyle
*/
//Shopping-Cart
document.addEventListener("DOMContentLoaded", function() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    const cartCountElement = document.getElementById("cart-count");

    function addToCart(event) {
        event.preventDefault();
        const productImage = event.target.parentElement.querySelector("img").src;
        const productName = event.target.parentElement.querySelector("p").textContent;

        fetch('http://localhost/FitStyle_Dynamisch/index.php?page=UpdateQuantity&view=show', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_title=${encodeURIComponent(productName)}`,
        })
            .then(response => response.text())
            .then(data => {
                console.log(data); // Handle the response from the server
                cart.push({ image: productImage, title: productName });
                localStorage.setItem("cart", JSON.stringify(cart));
                updateCartCount();
                updateCartUI();
            })
            .catch(error => console.error('Error:', error));
    }

    document.body.addEventListener("click", function(event) {
        if (event.target.classList.contains("cart-button")) {
            addToCart(event);
        }
    });

    function updateCartUI() {
        const cartItemsDiv = document.getElementById("cart-items");
        cartItemsDiv.innerHTML = "";
        cart.forEach((product, index) => {
            const productDiv = document.createElement("div");
            productDiv.classList.add("cart-item");
            const productImage = document.createElement("img");
            productImage.src = product.image;
            productDiv.appendChild(productImage);
            const productName = document.createElement("p");
            productName.textContent = product.title;
            productDiv.appendChild(productName);
            const removeButton = document.createElement("button");
            removeButton.textContent = "Remove";
            removeButton.addEventListener("click", () => {
                removeFromCart(index);
            });
            productDiv.appendChild(removeButton);

            const pay = document.createElement("button");
            pay.textContent = "Checkout";
            pay.addEventListener("click", () => {
                window.location.href = "http://localhost/FitStyle_Dynamisch/index.php?page=Payment&view=show";
            });
            productDiv.appendChild(pay);

            cartItemsDiv.appendChild(productDiv);
        });
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        updateCartCount();
        updateCartUI();
    }

    function updateCartCount() {
        cartCountElement.textContent = cart.length;
    }

    updateCartCount();
    updateCartUI();
});
//