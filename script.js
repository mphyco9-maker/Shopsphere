// 1. Shopping Cart Counter (Customer Storefront)
let cartCount = 2;

function addToCart(productName) {
  cartCount++;
  const cartBadge = document.getElementById("cart-count");
  if (cartBadge) {
    cartBadge.innerText = cartCount;
  }
  alert(productName + " added to your cart!");
}

// 2. Category & Search Filter (index.html)
function filterCategory(category, btnElement) {
  // Highlight active button in sidebar
  const buttons = document.querySelectorAll(".cat-btn");
  buttons.forEach(btn => btn.classList.remove("active"));
  if (btnElement) btnElement.classList.add("active");

  const cards = document.querySelectorAll(".product-card");
  cards.forEach(card => {
    const itemCat = card.getAttribute("data-category");
    if (category === "all" || itemCat === category) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
}

function searchProducts() {
  const input = document.getElementById("searchInput").value.toLowerCase();
  const cards = document.querySelectorAll(".product-card");

  cards.forEach(card => {
    const title = card.querySelector("h3").innerText.toLowerCase();
    card.style.display = title.includes(input) ? "block" : "none";
  });
}

// 3. Role-Based Login Redirection (auth.html)
function handleLogin(event) {
  event.preventDefault();
  const role = document.getElementById("roleSelect").value;

  if (role === "customer") {
    window.location.href = "index.html";
  } else if (role === "seller") {
    window.location.href = "seller.html";
  } else if (role === "delivery") {
    window.location.href = "delivery.html";
  } else if (role === "admin") {
    window.location.href = "admin.html";
  }
}

// 4. Delivery Man Status Update (delivery.html)
function updateDeliveryStatus(badgeId, newStatus, btn) {
  const badge = document.getElementById(badgeId);
  if (badge) {
    badge.innerText = newStatus;
    badge.className = newStatus === "Delivered" ? "badge badge-green" : "badge badge-yellow";
  }
  // Highlight clicked status button
  const parent = btn.parentElement;
  const allBtns = parent.querySelectorAll("button");
  allBtns.forEach(b => b.className = "btn-outline");
  btn.className = "btn";
}

// 5. Admin Approve / Block Action (admin.html)
function handleApproval(rowId, action) {
  const statusEl = document.getElementById(rowId);
  if (action === "Approved") {
    statusEl.innerText = "Approved";
    statusEl.className = "badge badge-green";
  } else {
    statusEl.innerText = "Blocked";
    statusEl.className = "badge badge-yellow";
  }
}