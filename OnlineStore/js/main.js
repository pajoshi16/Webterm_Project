
document.addEventListener("DOMContentLoaded", () => {
    document.body.style.opacity = 0;
    setTimeout(() => {
        document.body.style.transition = "opacity 0.6s ease";
        document.body.style.opacity = 1;
    }, 50);
});


/* ------------------------------------------
   DARK MODE TOGGLE
------------------------------------------ */
const toggle = document.getElementById("darkModeToggle");

if (toggle) {
    toggle.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");

        if (document.body.classList.contains("dark-mode")) {
            toggle.innerText = "☀️";
        } else {
            toggle.innerText = "🌙";
        }
    });
}


/* ------------------------------------------
   LIVE PRODUCT SEARCH (Navbar)
------------------------------------------ */
const searchInput = document.getElementById("navSearch");
const productList = document.getElementById("productList");
const searchTitle = document.getElementById("searchTitle");

if (searchInput && productList) {
    searchInput.addEventListener("keyup", () => {
        const query = searchInput.value.toLowerCase().trim();
        const cards = productList.querySelectorAll(".product-card");

        let matches = 0;

        cards.forEach(card => {
            const text = card.innerText.toLowerCase();
            if (text.includes(query)) {
                card.parentElement.style.display = "block";
                matches++;
            } else {
                card.parentElement.style.display = "none";
            }
        });

        // Show/Hide "Search Results"
        if (query.length > 0) {
            searchTitle.style.display = "block";
        } else {
            searchTitle.style.display = "none";
        }

        if (matches === 0 && query.length > 0) {
            searchTitle.innerText = "No products found";
        } else {
            searchTitle.innerText = "Search Results";
        }
    });
}


/* ------------------------------------------
   LIVE CART COUNTER
------------------------------------------ */
function updateCartCounter() {
    const badge = document.getElementById("cartCount");
    if (!badge) return;

    fetch("/OnlineStore/cart_count.php")
        .then(res => res.text())
        .then(count => {
            badge.innerText = count;
        });
}

updateCartCounter();


/* ------------------------------------------
   SMOOTH SCROLLING
------------------------------------------ */
document.querySelectorAll("a[href^='#']").forEach(link => {
    link.addEventListener("click", function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute("href"))
            .scrollIntoView({ behavior: "smooth" });
    });
});


/* ------------------------------------------
   NEON CARD HOVER EFFECT
------------------------------------------ */
document.querySelectorAll(".product-card").forEach(card => {
    card.addEventListener("mouseenter", () => {
        card.style.transition = "0.3s";
        card.style.transform = "translateY(-6px)";
        card.style.boxShadow = "0 0 20px rgba(0,163,255,0.4)";
    });

    card.addEventListener("mouseleave", () => {
        card.style.transform = "translateY(0)";
        card.style.boxShadow = "none";
    });
});
