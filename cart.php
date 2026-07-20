<div id="cart-items"></div>
<div id="cart-total"></div>

<script>
const cart = JSON.parse(localStorage.getItem("cart")) || [];
let total = 0;
const container = document.getElementById("cart-items");

cart.forEach(item => {
  total += item.price * item.quantity;
  container.innerHTML += `
    <div>
      <img src="${item.image}" width="80"> 
      ${item.name} - $${item.price} × ${item.quantity}
    </div><hr>`;
});

document.getElementById("cart-total").innerHTML = `<h3>Total: $${total.toFixed(2)}</h3>`;
</script>
