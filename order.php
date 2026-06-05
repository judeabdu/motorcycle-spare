<div class="modal fade"
id="orderModal"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">

<h5 class="modal-title">
Place Order
</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<input
type="text"
id="customerName"
class="form-control mb-3"
placeholder="Your Name">

<input
type="text"
id="customerPhone"
class="form-control mb-3"
placeholder="Phone Number">

<input
type="number"
id="quantity"
class="form-control mb-3"
placeholder="Quantity">

<input
type="text"
id="productName"
class="form-control"
readonly>

</div>

<div class="modal-footer">

function sendOrder(){

const name =
document.getElementById("customerName").value;

const phone =
document.getElementById("customerPhone").value;

const qty =
document.getElementById("quantity").value;

const product =
document.getElementById("productName").value;

const notes = "WhatsApp order from Masaka Bike Parts";

fetch("save-order.php", {
    method: "POST",
    headers: {
        "Content-Type": "application/x-www-form-urlencoded"
    },
    body:
    "name="+encodeURIComponent(name)+
    "&phone="+encodeURIComponent(phone)+
    "&product="+encodeURIComponent(product)+
    "&quantity="+encodeURIComponent(qty)+
    "&notes="+encodeURIComponent(notes)
})

.then(res => res.json())
.then(data => {

    const message =

`Hello Masaka Bike Parts

Name: ${name}
Phone: ${phone}

Product: ${product}
Quantity: ${qty}

Please confirm availability.`;

    window.open(
        `https://wa.me/256709934423?text=${encodeURIComponent(message)}`,
        '_blank'
    );

});
}

</div>

</div>

</div>

</div>