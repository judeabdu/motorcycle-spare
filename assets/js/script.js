document.addEventListener("DOMContentLoaded", () => {

document.querySelectorAll(".orderBtn")
.forEach(btn => {

btn.addEventListener("click", () => {

document.getElementById(
"productName"
).value = btn.dataset.product;

new bootstrap.Modal(
document.getElementById(
"orderModal"
)
).show();

});

});

});

function sendOrder(){

const name =
document.getElementById(
"customerName"
).value;

const phone =
document.getElementById(
"customerPhone"
).value;

const qty =
document.getElementById(
"quantity"
).value;

const product =
document.getElementById(
"productName"
).value;

const message =

`Hello Masaka Bike Parts

Name: ${name}
Phone: ${phone}

Product: ${product}
Quantity: ${qty}

I would like to place an order.`;

window.open(

`https://wa.me/256709934423?text=${encodeURIComponent(message)}`,

'_blank'

);

}