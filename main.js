/**
 * POS System Main Logic - 2026 Stable Version
 * Path: /11Project/JA_Projects/newpos/main.js
 * Handles: Cart, AJAX Loading, and Sale Processing (Rupee Update)
 */

let cart = [];
let currentPage = 1;

document.addEventListener('DOMContentLoaded', function() {
    // 1. SAFETY GATE: Prevent script from running on pages without POS elements
    const productGrid = document.getElementById('posProductGrid');
    const cartContainer = document.getElementById('cartItems');
    
    if (!productGrid && !cartContainer) return;

    // 2. Search Filtering Logic
    const searchInput = document.getElementById('posSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            if (typeof filterProducts === "function") {
                filterProducts();
            } else {
                const query = e.target.value.toLowerCase();
                const items = document.querySelectorAll('.product-item');
                items.forEach(item => {
                    const name = item.getAttribute('data-name').toLowerCase();
                    item.style.display = name.includes(query) ? "block" : "none";
                });
            }
        });
    }

    // 3. Load More Products Logic
    const btnLoadMore = document.getElementById('btnLoadMore');
    if (btnLoadMore) {
        btnLoadMore.addEventListener('click', function() {
            currentPage++;
            loadMoreProducts(currentPage);
        });
    }
});

/**
 * Product Loading (AJAX)
 */
function loadMoreProducts(page) {
    const btn = document.getElementById('btnLoadMore');
    const grid = document.getElementById('posProductGrid');
    if(!btn || !grid) return;
    
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
    btn.disabled = true;

    fetch(`get_more_products.php?page=${page}`)
        .then(res => res.text())
        .then(html => {
            if (html.trim() === "DONE") {
                btn.innerHTML = "All products loaded";
                btn.classList.replace('btn-outline-primary', 'btn-light');
                btn.disabled = true;
            } else {
                grid.insertAdjacentHTML('beforeend', html);
                btn.innerHTML = "Show More Products";
                btn.disabled = false;
                if (typeof filterProducts === "function") filterProducts();
            }
        })
        .catch(err => {
            console.error("Catalog Load Error:", err);
            btn.innerHTML = "Error Loading";
            btn.disabled = false;
        });
}

/**
 * Cart Management Logic
 */
function addToCart(id, name, price) {
    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ 
            id: id, 
            name: name, 
            price: parseFloat(price) || 0, 
            qty: 1 
        });
    }
    renderCart();
}

function updateQty(id, delta) {
    const item = cart.find(i => i.id === id);
    if (item) {
        item.qty += delta;
        if (item.qty <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
    }
    renderCart();
}

function clearCart() {
    if (cart.length > 0 && confirm("Are you sure you want to clear this order?")) {
        cart = [];
        renderCart();
    }
}

/**
 * UI Rendering & Math
 */
function renderCart() {
    const container = document.getElementById('cartItems');
    if (!container) return;

    const emptyMsg = document.getElementById('emptyCartMsg');
    const taxRateElement = document.getElementById('taxRate');
    const taxRate = taxRateElement ? (parseFloat(taxRateElement.value) || 0) : 0;

    container.querySelectorAll('tr:not(#emptyCartMsg)').forEach(tr => tr.remove());

    if (cart.length === 0) {
        if(emptyMsg) emptyMsg.style.display = 'table-row';
        updateTotals(0, 0);
        return;
    }

    if(emptyMsg) emptyMsg.style.display = 'none';

    cart.forEach(item => {
        const tr = document.createElement('tr');
        tr.className = "border-bottom align-middle";
        tr.innerHTML = `
            <td class="py-2">
                <div class="fw-bold small text-truncate" style="max-width: 110px;">${item.name}</div>
                <div class="text-muted small">₹${item.price.toFixed(2)}</div>
            </td>
            <td class="text-center">
                <div class="d-flex align-items-center justify-content-center bg-light rounded-pill p-1" style="width: 80px; margin: auto;">
                    <button class="btn btn-sm p-0 border-0" onclick="updateQty(${item.id}, -1)">
                        <span class="material-icons-outlined fs-6">remove_circle_outline</span>
                    </button>
                    <span class="mx-2 small fw-bold">${item.qty}</span>
                    <button class="btn btn-sm p-0 border-0" onclick="updateQty(${item.id}, 1)">
                        <span class="material-icons-outlined fs-6">add_circle_outline</span>
                    </button>
                </div>
            </td>
            <td class="text-end fw-bold small">₹${(item.price * item.qty).toFixed(2)}</td>
        `;
        container.appendChild(tr);
    });

    const subtotal = cart.reduce((acc, i) => acc + (i.price * i.qty), 0);
    const tax = subtotal * (taxRate / 100);
    updateTotals(subtotal, tax);
}

function updateTotals(subtotal, tax) {
    const total = subtotal + tax;
    const sDisp = document.getElementById('subtotalDisplay');
    const tDisp = document.getElementById('taxDisplay');
    const gDisp = document.getElementById('totalDisplay');

    if(sDisp) sDisp.innerText = `₹${subtotal.toFixed(2)}`;
    if(tDisp) tDisp.innerText = `₹${tax.toFixed(2)}`;
    if(gDisp) gDisp.innerText = `₹${total.toFixed(2)}`;
}

/**
 * Checkout & Sale Processing
 */
function checkoutProcess() {
    if (cart.length === 0) {
        alert("Cart is empty!");
        return;
    }

    const btn = document.getElementById('btnConfirmSale');
    const subtotalStr = document.getElementById('subtotalDisplay')?.innerText || "₹0";
    const taxStr = document.getElementById('taxDisplay')?.innerText || "₹0";
    const totalStr = document.getElementById('totalDisplay')?.innerText || "₹0";

    const saleData = {
        items: cart,
        // Using global regex to strip Rupee symbol and commas for parsing
        subtotal: parseFloat(subtotalStr.replace(/[₹,]/g, '')) || 0,
        tax: parseFloat(taxStr.replace(/[₹,]/g, '')) || 0,
        total: parseFloat(totalStr.replace(/[₹,]/g, '')) || 0
    };

    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>SAVING...';
    btn.disabled = true;

    fetch('save_sale.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(saleData)
    })
    .then(async res => {
        if (!res.ok) {
            const errorText = await res.text();
            throw new Error(`Server Error: ${errorText.substring(0, 50)}`);
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            cart = [];
            renderCart();
            if (typeof showSuccessView === "function") {
                showSuccessView();
            } else {
                alert("Sale Recorded Successfully!");
                location.reload();
            }
        } else {
            alert("Checkout Failed: " + (data.message || "Unknown error"));
        }
    })
    .catch(err => {
        console.error("Sale Error:", err);
        alert("CRITICAL ERROR: " + err.message);
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}