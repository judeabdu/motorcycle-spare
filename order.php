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

<button
class="btn btn-success"
onclick="sendOrder()">

Send Order

</button>

</div>

</div>

</div>

</div>