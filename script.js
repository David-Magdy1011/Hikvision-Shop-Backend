let cart = JSON.parse(localStorage.getItem("cart")) || [];

// 1. جلب المنتجات من السيرفر
let allFetchedProducts = [];
function fetchDynamicProducts() {
    fetch('get_products.php')
    .then(response => response.json())
    .then(data => {
        allFetchedProducts = data;
        let wrapper = document.getElementById('products-wrapper');
        if (!wrapper) return;
        
        wrapper.innerHTML = ""; 
        // هنا بنعرض أول 3 منتجات بس في قسم المميزات
        const featured = data.slice(0, 3); 
        
        featured.forEach(p => {
            wrapper.innerHTML += createCardHTML(p); // استخدمنا دالة مساعدة عشان التكرار
        });
    });
}
function createCardHTML(p) {
    return `
        <div class="card">
            <img src="images/${p.image}" alt="${p.product_name}">
            <h3>${p.product_name}</h3>
            <p class="price">${p.price} EGP</p>
            <div class="quantity-control">
                <button onclick="changeQtyInDOM(${p.id}, -1)">-</button>
                <span id="qty-${p.id}">0</span>
                <button onclick="changeQtyInDOM(${p.id}, 1)">+</button>
            </div>
            <button class="add-to-cart-btn" onclick="addToCart('${p.product_name}', ${p.price}, '${p.image}', ${p.id})">
                Add to Cart 🛒
            </button>
        </div>
    `;
}

// 2. إدارة السلة والكمية
function changeQtyInDOM(id, step) {
    const qtySpan = document.getElementById(`qty-${id}`);
    if (!qtySpan) return;
    let val = parseInt(qtySpan.innerText) + step;
    qtySpan.innerText = Math.max(0, val);
}
function addToCart(name, price, image, id) {
    const qty = parseInt(document.getElementById(`qty-${id}`).innerText);
    if (qty <= 0) return alert("Select quantity first!");
    
    let existing = cart.find(item => item.name === name);
    // هنضيف 'images/' هنا عشان لما نسحبها بعدين تكون جاهزة
    const fullImagePath = 'images/' + image; 
    
    if (existing) existing.quantity += qty;
    else cart.push({ name, price, image: fullImagePath, quantity: qty });
    
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartIcon();
    alert("Added to cart!");
}

function updateCartIcon() {
    let total = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll(".cart-count-span").forEach(el => el.innerText = total);
}
function searchPage() {
    const input = document.getElementById("searchInput").value.toLowerCase().trim();
    const resultsContainer = document.getElementById("searchResults");
    
    if (input === "") {
        resultsContainer.innerHTML = "";
        return;
    }

    resultsContainer.innerHTML = "";
    
    // البحث في المتغير اللي شايل كل المنتجات
    const filtered = allFetchedProducts.filter(p => p.product_name.toLowerCase().includes(input));
    
    if (filtered.length === 0) {
        resultsContainer.innerHTML = "<p style='text-align:center;'>Product not found!</p>";
        return;
    }

    filtered.forEach(p => {
        // بنحول بيانات المنتج لكارت ونحطه في نتائج البحث
        let cardDiv = document.createElement('div');
        cardDiv.innerHTML = createCardHTML(p);
        resultsContainer.appendChild(cardDiv.firstElementChild);
    });
}
// 4. تشغيل الدوال عند تحميل الصفحة
window.addEventListener("DOMContentLoaded", () => {
    updateCartIcon();
    fetchDynamicProducts();
    setInterval(fetchDynamicProducts, 30000); // تحديث كل دقيقة بدل 6 ثواني عشان السيرفر ميهنجش
});

function toggleMenu() {
    const menu = document.querySelector(".header-links");
    if (menu) menu.classList.toggle("active");
}