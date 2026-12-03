/*
FitStyle
*/
//Details
window.addEventListener("DOMContentLoaded", (event) => {
    const fragmentIdentifier = window.location.hash;
    if (fragmentIdentifier) {
        const targetImageId = fragmentIdentifier.substring(1);
        const targetImage = document.getElementById(targetImageId);
        if (targetImage) {
            const allImages = document.querySelectorAll(".details div");
            allImages.forEach((img) => {
                img.style.display = "none";
            });
            targetImage.style.display = "block";
        }
    }
});
//Payment
const products = [{name: ' . $row["title"] . ', price: ' . $row["price"] . '}];

function updatePayPalButton(selectedProduct) {
    paypal.Buttons({
        style: {
            shape: 'pill',
            color: 'blue',
            layout: 'vertical',
            label: 'buynow',
        },
        createOrder: function (data, actions) {
            const product = products.find(p => p.name === selectedProduct);
            if (product) {
                return actions.order.create({
                    purchase_units: [
                        {
                            description: product.name,
                            amount: {
                                currency_code: "EUR",
                                value: product.price
                            }
                        }
                    ]
                });
            }
        },
        onApprove: function (data, actions) {
            return actions.order.capture().then(function (details) {
                alert('Thanks for your shopping. Transaction successfully completed! ' + details.payer.name.given_name + '!');
            });
        },
        onError: function (err) {
            console.log(err);
        }
    }).render('#paypal-button-container');
}

document.querySelectorAll('.show-item').forEach(item => {
    item.addEventListener('click', function () {
        const productName = item.querySelector('p').textContent;
        updatePayPalButton(productName);
    });
});
updatePayPalButton(products[0].name);

//Menu
function openNav() {
    document.getElementById("myNav").style.height = "100%";
}

function closeNav() {
    document.getElementById("myNav").style.height = "0%";
}

//Search
function validateSearchForm() {
    const queryInput = document.getElementById('search');
    let query = queryInput.value.trim();

    if (query === '') {
        alert('Please Type Your Content!');
        return false;
    }

    const currentUrl = window.location.href;
    const searchUrl = "http://localhost/FitStyle_Dynamisch/index.php?page=Search&view=show&query=" + encodeURIComponent(query);

    if (!currentUrl.includes('query=')) {

        window.location.href = searchUrl;
    } else {
        queryInput.value = '';
    }

    return false;
}

function clearSearchSuggestions() {
    const queryInput = document.getElementById('search');
    queryInput.value = '';
}

//Password
function toggleLoginPasswordVisibility() {
    var passwordInput = document.getElementById("password");
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
}

function toggleSignUpPasswordVisibility() {
    var passwordInput = document.getElementById("new_password");
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
}

function toggleConfirmPasswordVisibility() {
    var passwordInput = document.getElementById("confirm_password");
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
}
//