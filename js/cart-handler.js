<script> 
function addToCart() {
  const product = {
    id: 1,
    name: "Nike Stride+",
    price: 200,
    image: "images/insole.jpeg",
    quantity: 1
  };

  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  const existingItem = cart.find(item => item.id === product.id);

  if (existingItem) {
    existingItem.quantity += 1;
  } else {
    cart.push(product);
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
  alert("Product added to cart!");
}

// Update Cart Count in Header
function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem("cart")) || [];
  const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
  const countEl = document.querySelector("#cart-count");

  if (countEl) {
    countEl.textContent = totalItems;
  }
}

// Run this on page load
document.addEventListener("DOMContentLoaded", updateCartCount);


    function changeQty(index, delta) {
      cart[index].quantity += delta;
      if (cart[index].quantity <= 0) cart.splice(index, 1);
      updateCartDisplay();
    }

    function applyPromo() {
      const code = document.getElementById("promo").value.trim().toLowerCase();
      if (code === "nike10") {
        total *= 0.9;
        cartTotalDiv.textContent = `Total after promo: $${total.toFixed(2)}`;
        alert("Promo code applied: 10% off!");
      } else {
        alert("Invalid promo code.");
      }
    }

    function goToCheckout() {
      localStorage.setItem("finalTotal", total.toFixed(2));
      window.location.href = "checkout.html";
    }

    // Initial load
    updateCartDisplay();
  </script>