<?php 
include 'db_connect.php';
include 'header.php'; 

// Fetch Settings for Tax Rate
$settings = $conn->query("SELECT * FROM $t_settings WHERE id = 1")->fetch_assoc();
$tax_rate = $settings['tax_percent'] ?? 0;

// FIX: Get unique categories directly from the products table string column
$categories_res = $conn->query("SELECT DISTINCT category FROM $t_products WHERE category IS NOT NULL AND category != '' ORDER BY category ASC");

// Fetch Products
$products_res = $conn->query("SELECT * FROM $t_products LIMIT 150");
?>

<style>
    /* 1. LAYOUT & LOCKING */
    body { overflow: hidden; background: #f4f7f6; height: 100vh; font-family: 'Inter', sans-serif; }
    
    .pos-container {
        height: calc(100vh - 100px);
        display: flex;
        padding: 15px;
        gap: 15px;
    }

    /* 2. GLASSMORPHISM PANELS */
    .catalog-panel, .summary-panel {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 32px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.05);
        border: 1px solid rgba(255,255,255,0.3);
        display: flex;
        flex-direction: column;
    }

    .catalog-panel { flex: 1; padding: 20px; min-width: 0; }
    .summary-panel { width: 340px; }

    /* 3. CATEGORY FILTER BAR */
    .category-scroll {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding: 5px 2px 15px 2px;
        scrollbar-width: none;
    }
    .category-scroll::-webkit-scrollbar { display: none; }

    .cat-pill {
        white-space: nowrap;
        padding: 8px 20px;
        border-radius: 50px;
        background: #f0f0f0;
        color: #555;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .cat-pill.active {
        background: var(--m3-primary);
        color: white;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    /* 4. PRODUCT GRID */
    #posProductGrid {
        flex: 1;
        overflow-y: auto;
        align-content: flex-start;
        padding-top: 5px;
    }

    .product-item { padding: 4px !important; }
    
    .pos-product-card {
        height: 85px !important;
        background: #f8f9fa !important;
        border: 1px solid transparent !important;
        border-radius: 16px !important;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        transition: all 0.1s ease-in-out;
        text-align: center;
        padding: 8px !important;
    }

    .pos-product-card:hover {
        background: #fff !important;
        border-color: var(--m3-primary) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
        transform: translateY(-2px);
    }

    .item-name { font-size: 0.72rem; font-weight: 600; color: #333; line-height: 1.2; margin-bottom: 3px; }
    .item-price { font-size: 0.85rem; font-weight: 800; color: var(--m3-primary); }

    /* 5. SUMMARY FOOTER */
    .cart-scroll { flex: 1; overflow-y: auto; padding: 10px 15px; }

    .summary-footer {
        padding: 20px;
        background: rgba(248, 249, 250, 0.8);
        border-top: 1px solid #eee;
        border-radius: 0 0 32px 32px;
    }

    .total-box {
        background: var(--m3-primary-container);
        color: var(--m3-primary);
        border-radius: 16px;
        padding: 15px;
        margin-bottom: 15px;
        text-align: center;
    }
</style>

<div class="pos-container">
    <div class="catalog-panel">
        <div class="d-flex justify-content-between align-items-center mb-3 px-1">
            <h6 class="fw-bold m-0 text-secondary">PRODUCT CATALOG</h6>
            <div class="input-group input-group-sm w-50">
                <input type="text" id="posSearch" class="form-control border-0 bg-light rounded-pill px-3 shadow-sm" placeholder="Search items..." oninput="filterProducts()">
            </div>
        </div>

        <div class="category-scroll" id="categoryFilterBar">
            <button class="cat-pill active" onclick="filterByCategory('all', this)">All Items</button>
            <?php if($categories_res): ?>
                <?php while($cat = $categories_res->fetch_assoc()): ?>
                    <button class="cat-pill" onclick="filterByCategory('<?= htmlspecialchars($cat['category']) ?>', this)">
                        <?= htmlspecialchars($cat['category']) ?>
                    </button>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        
        <div id="posProductGrid" class="row g-0 mt-2">
            <?php while($item = $products_res->fetch_assoc()): ?>
                <div class="col-4 col-md-3 col-xl-2 product-item" 
                     data-name="<?= strtolower(htmlspecialchars($item['name'])) ?>" 
                     data-category="<?= htmlspecialchars($item['category']) ?>">
                    <div class="pos-product-card" onclick="addToCart(<?= $item['id'] ?>, '<?= addslashes($item['name']) ?>', <?= $item['price'] ?>)">
                        <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                        <div class="item-price">₹<?= number_format($item['price'], 2) ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="summary-panel">
        <div class="p-3 border-bottom text-center">
            <h6 class="fw-bold m-0">CURRENT ORDER</h6>
        </div>

        <div class="cart-scroll">
            <table class="table table-sm table-borderless align-middle">
                <thead class="sticky-top bg-white border-bottom small text-muted">
                    <tr>
                        <th>ITEM</th>
                        <th class="text-center">QTY</th>
                        <th class="text-end">TOTAL</th>
                    </tr>
                </thead>
                <tbody id="cartItems">
                    <tr id="emptyCartMsg">
                        <td colspan="3" class="text-center py-5 text-muted small">Cart is empty</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="summary-footer">
            <div class="d-flex justify-content-between small px-1 mb-1">
                <span class="text-muted">Subtotal</span>
                <span id="subtotalDisplay">₹0.00</span>
            </div>
            <div class="d-flex justify-content-between small px-1 mb-3">
                <span class="text-muted">Tax (<?= $tax_rate ?>%)</span>
                <span id="taxDisplay">₹0.00</span>
            </div>

            <div class="total-box">
                <small class="fw-bold text-uppercase d-block" style="font-size: 0.65rem;">Total Amount Due</small>
                <span id="totalDisplay" class="h3 fw-bold m-0">₹0.00</span>
            </div>

            <button class="btn btn-primary w-100 py-3 fw-bold rounded-pill shadow-lg" onclick="uiOpenCheckout()">
                COMPLETE SALE
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 32px;">
            <div class="modal-body p-4 text-center">
                <div id="paymentView">
                    <h4 class="fw-bold mb-4">Finalize Sale</h4>
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="p-3 bg-light rounded-4">
                                <small class="text-muted d-block">Grand Total</small>
                                <span id="modalTotalDue" class="h5 fw-bold">₹0.00</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-primary-subtle rounded-4">
                                <small class="text-primary d-block">Change Due</small>
                                <span id="modalChange" class="h5 fw-bold text-primary">₹0.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-start mb-4">
                        <label class="small fw-bold text-muted px-2 mb-1">CASH RECEIVED</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-0 rounded-start-4">₹</span>
                            <input type="number" id="cashInput" class="form-control bg-light border-0 rounded-end-4 fw-bold" placeholder="0.00" oninput="uiCalcChange()">
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button id="btnConfirmSale" class="btn btn-primary py-3 rounded-pill fw-bold shadow" disabled onclick="checkoutProcess()">
                            CONFIRM TRANSACTION
                        </button>
                        <button class="btn btn-link text-muted" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>

                <div id="successView" style="display:none;">
                    <div class="mb-3">
                        <span class="material-icons-outlined text-primary" style="font-size: 80px; opacity: 0.7;">receipt_long</span>
                    </div>
                    <h3 class="fw-bold text-dark">Transaction Saved!</h3>
                    <div class="p-4 bg-light rounded-4 mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small fw-bold">RECEIVED:</span>
                            <span id="displayReceived" class="fw-bold text-dark">₹0.00</span>
                        </div>
                        <div class="text-center pt-2">
                            <span class="text-success small fw-bold d-block mb-1">RETURN TO CUSTOMER:</span>
                            <span id="displayReturn" class="display-4 fw-bold text-success">₹0.00</span>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-lg" onclick="location.reload()">
                        NEW TRANSACTION
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="taxRate" value="<?= $tax_rate ?>">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="main.js"></script>

<script>
    const payModal = new bootstrap.Modal(document.getElementById('paymentModal'));
    let activeCategory = 'all';

    function filterProducts() {
        const query = document.getElementById('posSearch').value.toLowerCase();
        const items = document.querySelectorAll('.product-item');

        items.forEach(item => {
            const name = item.getAttribute('data-name');
            const cat = item.getAttribute('data-category');
            
            const matchesSearch = name.includes(query);
            const matchesCategory = (activeCategory === 'all' || cat === activeCategory);

            item.style.display = (matchesSearch && matchesCategory) ? "block" : "none";
        });
    }

    function filterByCategory(catName, btn) {
        document.querySelectorAll('.cat-pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        activeCategory = catName;
        filterProducts();
    }

    function uiOpenCheckout() {
        if (document.getElementById('totalDisplay').innerText === "₹0.00") return;
        document.getElementById('paymentView').style.display = 'block';
        document.getElementById('successView').style.display = 'none';
        document.getElementById('modalTotalDue').innerText = document.getElementById('totalDisplay').innerText;
        document.getElementById('cashInput').value = '';
        document.getElementById('modalChange').innerText = '₹0.00';
        document.getElementById('btnConfirmSale').disabled = true;
        payModal.show();
        setTimeout(() => document.getElementById('cashInput').focus(), 500);
    }

    function uiCalcChange() {
        const due = parseFloat(document.getElementById('modalTotalDue').innerText.replace('₹', '')) || 0;
        const cash = parseFloat(document.getElementById('cashInput').value) || 0;
        const change = cash - due;
        const changeDisp = document.getElementById('modalChange');
        const confirmBtn = document.getElementById('btnConfirmSale');

        if (change >= 0) {
            changeDisp.innerText = '₹' + change.toFixed(2);
            confirmBtn.disabled = false;
        } else {
            changeDisp.innerText = '₹0.00';
            confirmBtn.disabled = true;
        }
    }

    function showSuccessView() {
        const received = parseFloat(document.getElementById('cashInput').value) || 0;
        const change = document.getElementById('modalChange').innerText;
        document.getElementById('displayReceived').innerText = '₹' + received.toFixed(2);
        document.getElementById('displayReturn').innerText = change;
        document.getElementById('paymentView').style.display = 'none';
        document.getElementById('successView').style.display = 'block';
    }
</script>

<?php include 'footer.php'; ?>