<?php
declare(strict_types=1);

require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';

start_secure_session();

$page = (string)($_GET['page'] ?? 'home');
if (!in_array($page, ['home', 'login', 'dashboard'], true)) {
    $page = 'home';
}

// Route protection for the dashboard.
if ($page === 'dashboard' && !is_admin_logged_in()) {
    header('Location: index.php?page=login');
    exit;
}
if ($page === 'login' && is_admin_logged_in()) {
    header('Location: index.php?page=dashboard');
    exit;
}

$isAdminPage = $page !== 'home';
$csrf        = csrf_token();
$adminName   = (string)($_SESSION['admin_name'] ?? '');
$adminEmail  = (string)($_SESSION['admin_email'] ?? '');
$year        = date('Y');

$titles = [
    'home'      => 'StyleStock | Discover Your Style, Manage Your Collection',
    'login'     => 'Administrator Login | StyleStock',
    'dashboard' => 'Admin Dashboard | StyleStock',
];
$descriptions = [
    'home' => 'Browse the latest men\'s and women\'s clothing collection at StyleStock. Find brands, sizes, colors, and prices in one place.',
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titles[$page], ENT_QUOTES, 'UTF-8') ?></title>
    <?php if ($page === 'home'): ?>
        <meta name="description" content="<?= htmlspecialchars($descriptions['home'], ENT_QUOTES, 'UTF-8') ?>">
    <?php else: ?>
        <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <meta name="csrf-token" content="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<!-- ============================ NAVBAR ============================ -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top d-print-none" aria-label="Main navigation">
    <div class="container-fluid px-lg-4">
        <a class="navbar-brand fw-bold" href="index.php">StyleStock</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <?php if ($page === 'home'): ?>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#collection">Collection</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
            </ul>
            <?php else: ?>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Back to Store</a></li>
            </ul>
            <?php endif; ?>
            <?php if ($page !== 'dashboard'): ?>
                <a class="btn btn-outline-light btn-sm" href="index.php?page=login">Admin Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<?php if ($page === 'home'): ?>
<!-- ============================ HERO ============================ -->
<header id="home" class="bg-dark text-white py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <p class="text-uppercase small fw-semibold text-white-50 mb-2">New Season Collection</p>
                <h1 class="display-5 fw-bold">Discover Your Style, Manage Your Collection.</h1>
                <p class="lead text-white-50 my-4">
                    Explore a curated range of men's and women's clothing. Every product shows its brand,
                    size, color, price, and live stock availability, all updated straight from our inventory.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#collection" class="btn btn-light btn-lg px-4">Explore Collection</a>
                    <a href="#contact" class="btn btn-outline-light btn-lg px-4">Contact Us</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="images/hero.jpg" class="img-fluid rounded-3 shadow-lg" width="1200" height="600"
                     alt="Flat-lay display of clothing items in a modern boutique">
            </div>
        </div>
    </div>
</header>

<!-- ============================ COLLECTION ============================ -->
<section id="collection" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Collection</h2>
            <p class="text-body-secondary mb-0">Available clothing products, updated in real time.</p>
        </div>
        <div id="collectionAlert"></div>
        <div class="row g-4" id="productGrid" aria-live="polite">
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-dark" role="status"><span class="visually-hidden">Loading products...</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ============================ ABOUT ============================ -->
<section id="about" class="py-5 bg-white border-top">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold">About StyleStock</h2>
                <p class="lead text-body-secondary">
                    The Clothing Inventory Management System is a complete web application for clothing retail.
                    Shoppers can browse the collection with full product details, while the store administrator
                    manages products, prices, sizes, colors, stock levels, and images from a secure dashboard.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================ CONTACT ============================ -->
<section id="contact" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Contact Us</h2>
            <p class="text-body-secondary mb-0">We would love to hear from you.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="h5">Business Information</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3"><strong>Email:</strong><br><span class="text-body-secondary">[your-email@example.com]</span></li>
                            <li class="mb-3"><strong>Phone:</strong><br><span class="text-body-secondary">[Add phone number]</span></li>
                            <li><strong>Address:</strong><br><span class="text-body-secondary">[Add business address]</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-7 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div id="contactAlert"></div>
                        <form id="contactForm" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="contactName" class="form-label">Full name</label>
                                    <input type="text" id="contactName" class="form-control" required maxlength="100">
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label">Email address</label>
                                    <input type="email" id="contactEmail" class="form-control" required maxlength="150">
                                </div>
                                <div class="col-12">
                                    <label for="contactMessage" class="form-label">Message</label>
                                    <textarea id="contactMessage" class="form-control" rows="4" required maxlength="1000"></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-dark px-4">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php elseif ($page === 'login'): ?>
<!-- ============================ ADMIN LOGIN ============================ -->
<main class="container py-5 flex-grow-1">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 fw-bold mb-1">Administrator Login</h1>
                    <p class="text-body-secondary small mb-4">Sign in to manage the clothing inventory.</p>
                    <div id="loginAlert"></div>
                    <form id="loginForm" novalidate>
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Email address</label>
                            <input type="email" id="loginEmail" name="email" class="form-control" required autocomplete="username">
                        </div>
                        <div class="mb-4">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" id="loginPassword" name="password" class="form-control" required autocomplete="current-password">
                        </div>
                        <button type="submit" id="loginBtn" class="btn btn-dark w-100 py-2">Login</button>
                    </form>
                </div>
            </div>
            <p class="text-center mt-3 small"><a href="index.php">&larr; Back to store</a></p>
        </div>
    </div>
</main>

<?php else: ?>
<!-- ============================ ADMIN DASHBOARD ============================ -->
<main class="container-fluid px-lg-4 py-4 flex-grow-1">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Admin Dashboard</h1>
            <p class="text-body-secondary mb-0">
                Welcome, <strong><?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?></strong>
                (<?= htmlspecialchars($adminEmail, ENT_QUOTES, 'UTF-8') ?>)
            </p>
        </div>
        <button type="button" id="logoutBtn" class="btn btn-outline-danger d-print-none">Logout</button>
    </div>

    <!-- Summary cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-body-secondary small mb-1">Total Products</p>
                <h2 class="h2 fw-bold mb-0" id="statTotal">0</h2>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-body-secondary small mb-1">Active Products</p>
                <h2 class="h2 fw-bold mb-0 text-success" id="statActive">0</h2>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-body-secondary small mb-1">Out-of-Stock Products</p>
                <h2 class="h2 fw-bold mb-0 text-danger" id="statOut">0</h2>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-body-secondary small mb-1">Total Inventory Quantity</p>
                <h2 class="h2 fw-bold mb-0" id="statQty">0</h2>
            </div></div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-2 align-items-end mb-3 d-print-none">
                <div class="col-auto">
                    <button type="button" id="addProductBtn" class="btn btn-dark">+ Add Product</button>
                </div>
                <div class="col-6 col-md-auto">
                    <label for="filterCategory" class="form-label small mb-1">Category</label>
                    <select id="filterCategory" class="form-select form-select-sm">
                        <option value="">All categories</option>
                        <?php foreach (CATEGORIES as $cat): ?>
                            <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-auto">
                    <label for="filterSize" class="form-label small mb-1">Size</label>
                    <select id="filterSize" class="form-select form-select-sm">
                        <option value="">All sizes</option>
                        <?php foreach (SIZES as $size): ?>
                            <option value="<?= htmlspecialchars($size, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($size, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-auto">
                    <label for="filterAvailability" class="form-label small mb-1">Availability</label>
                    <select id="filterAvailability" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="In Stock">In Stock</option>
                        <option value="Out of Stock">Out of Stock</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-6 col-md-auto ms-md-auto">
                    <button type="button" id="exportCsvBtn" class="btn btn-outline-secondary btn-sm">Export CSV</button>
                    <button type="button" id="printBtn" class="btn btn-outline-secondary btn-sm">Print</button>
                </div>
            </div>

            <div id="alertBox"></div>
            <div id="tableLoading" class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-dark" role="status"><span class="visually-hidden">Loading...</span></div>
                <span class="ms-2 small text-body-secondary">Loading products...</span>
            </div>
            <p class="small text-body-secondary mb-2 d-print-none">Records: <span id="recordCount">0</span></p>

            <div class="table-responsive">
                <table id="productsTable" class="table table-hover table-striped align-middle w-100">
                    <thead class="table-dark">
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Size</th>
                            <th>Color</th>
                            <th>SKU</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Image</th>
                            <th>Availability</th>
                            <th class="d-print-none">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php endif; ?>

<!-- ============================ FOOTER ============================ -->
<footer class="bg-dark text-white-50 py-4 mt-auto d-print-none">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h2 class="h6 text-white">StyleStock</h2>
                <p class="small mb-0">Clothing Inventory Management System. Manage clothing products, prices, sizes, colors, and stock from one place.</p>
            </div>
            <div class="col-md-4">
                <h2 class="h6 text-white">Quick Links</h2>
                <ul class="list-unstyled small mb-0">
                    <li><a class="link-light link-underline-opacity-0" href="index.php#home">Home</a></li>
                    <li><a class="link-light link-underline-opacity-0" href="index.php#collection">Collection</a></li>
                    <li><a class="link-light link-underline-opacity-0" href="index.php#about">About</a></li>
                    <li><a class="link-light link-underline-opacity-0" href="index.php#contact">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h2 class="h6 text-white">Developed By</h2>
                <p class="small mb-1">Kashaf Ul Khair Khalid</p>
                <p class="small mb-1">BS Computer Science (BSCS)</p>
                <p class="small mb-0">Qarshi University, Lahore, Pakistan</p>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <p class="small text-center mb-0">&copy; <?= $year ?> StyleStock. All rights reserved.</p>
    </div>
</footer>

<!-- ============================ SHARED MODALS ============================ -->
<!-- Product details (public View Details and admin View) -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="detailsTitle">Product Details</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailsBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Large image preview -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-label="Product image preview" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5">Image Preview</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imageModalImg" class="img-fluid rounded" src="" alt="Product image">
            </div>
        </div>
    </div>
</div>

<!-- Delete confirmation -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="confirmTitle">Delete Product?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="confirmName"></strong>? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<script src="assets/jquery/jquery.min.js"></script>
<script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/datatables/jquery.dataTables.min.js"></script>
<script src="assets/datatables/dataTables.bootstrap5.min.js"></script>

<script>
(function ($) {
    'use strict';

    const PAGE       = <?= json_encode($page) ?>;
    const CATEGORIES = <?= json_encode(CATEGORIES) ?>;
    const SIZES      = <?= json_encode(SIZES) ?>;
    const STATUSES   = <?= json_encode(STATUSES) ?>;
    const CSRF       = $('meta[name="csrf-token"]').attr('content');

    $.ajaxSetup({ headers: { 'X-CSRF-Token': CSRF } });

    // ---------- Helpers ----------------------------------------------------
    function esc(value) {
        return $('<div>').text(value === null || value === undefined ? '' : String(value)).html();
    }
    function txt(data, type) {               // DataTables render: escape for display only
        return type === 'display' ? esc(data) : data;
    }
    function money(value) {
        return 'PKR ' + Number(value).toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function api(action, method, data) {
        return $.ajax({ url: 'api.php?action=' + encodeURIComponent(action), method: method, data: data, dataType: 'json' });
    }
    function errMsg(xhr) {
        return (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong. Please try again.';
    }
    function showAlert(type, message, target) {
        target = target || '#alertBox';
        $(target).html(
            '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
            esc(message) +
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
        );
        if (type === 'success') {
            setTimeout(function () { $(target).empty(); }, 4000);
        }
    }
    function modal(id) {
        return bootstrap.Modal.getOrCreateInstance(document.getElementById(id));
    }
    function availabilityClass(a) {
        return a === 'In Stock' ? 'text-bg-success' : (a === 'Out of Stock' ? 'text-bg-danger' : 'text-bg-secondary');
    }
    function statusLabel(s) {
        return s === 'active' ? 'Active' : 'Inactive';
    }

    // ---------- Product details modal (shared by public and admin) ---------
    function showDetails(p) {
        const sizes = esc(p.size);
        const html =
            '<div class="row g-4">' +
              '<div class="col-md-6"><img src="' + esc(p.image) + '" class="img-fluid rounded border" alt="' + esc(p.product_name) + '"></div>' +
              '<div class="col-md-6">' +
                '<h3 class="h4 fw-bold">' + esc(p.product_name) + '</h3>' +
                '<p class="text-body-secondary">' + esc(p.description || 'No description provided.') + '</p>' +
                '<dl class="row small mb-0">' +
                  '<dt class="col-sm-5">Brand</dt><dd class="col-sm-7">' + esc(p.brand) + '</dd>' +
                  '<dt class="col-sm-5">Category</dt><dd class="col-sm-7">' + esc(p.category) + '</dd>' +
                  '<dt class="col-sm-5">SKU</dt><dd class="col-sm-7">' + esc(p.sku) + '</dd>' +
                  '<dt class="col-sm-5">Price</dt><dd class="col-sm-7 fw-bold">' + money(p.price) + '</dd>' +
                  '<dt class="col-sm-5">Available Size</dt><dd class="col-sm-7">' + sizes + '</dd>' +
                  '<dt class="col-sm-5">Available Color</dt><dd class="col-sm-7">' + esc(p.color) + '</dd>' +
                  '<dt class="col-sm-5">Quantity</dt><dd class="col-sm-7">' + esc(p.quantity) + '</dd>' +
                  '<dt class="col-sm-5">Product Status</dt><dd class="col-sm-7">' + esc(statusLabel(p.status)) + '</dd>' +
                  '<dt class="col-sm-5">Availability</dt><dd class="col-sm-7"><span class="badge ' + availabilityClass(p.availability) + '">' + esc(p.availability) + '</span></dd>' +
                '</dl>' +
              '</div>' +
            '</div>';
        $('#detailsTitle').text(p.product_name);
        $('#detailsBody').html(html);
        modal('detailsModal').show();
    }

    // =====================================================================
    // PUBLIC LANDING PAGE
    // =====================================================================
    let publicProducts = [];

    function renderCollection(products) {
        const $grid = $('#productGrid').empty();
        if (!products.length) {
            $grid.append('<div class="col-12"><div class="alert alert-info mb-0">No products are available right now. Please check back soon.</div></div>');
            return;
        }
        products.forEach(function (p) {
            const card =
                '<div class="col-sm-6 col-lg-4 col-xl-3">' +
                  '<div class="card h-100 shadow-sm">' +
                    '<div class="ratio ratio-4x3 bg-white">' +
                      '<img src="' + esc(p.image) + '" class="card-img-top" loading="lazy" alt="' + esc(p.product_name + ' in ' + p.color) + '">' +
                    '</div>' +
                    '<div class="card-body d-flex flex-column">' +
                      '<div class="d-flex justify-content-between align-items-center mb-2">' +
                        '<span class="badge text-bg-dark">' + esc(p.category) + '</span>' +
                        '<span class="badge ' + availabilityClass(p.availability) + '">' + esc(p.availability) + '</span>' +
                      '</div>' +
                      '<h3 class="h6 card-title mb-1">' + esc(p.product_name) + '</h3>' +
                      '<p class="small text-body-secondary mb-2">' + esc(p.brand) + '</p>' +
                      '<p class="fw-bold mb-2">' + money(p.price) + '</p>' +
                      '<p class="small mb-1"><strong>Size:</strong> ' + esc(p.size) + '</p>' +
                      '<p class="small mb-3"><strong>Color:</strong> ' + esc(p.color) + '</p>' +
                      '<button type="button" class="btn btn-dark w-100 mt-auto" data-view-id="' + p.id + '">View Details</button>' +
                    '</div>' +
                  '</div>' +
                '</div>';
            $grid.append(card);
        });
        // Fallback if an image file is missing.
        $grid.find('img').on('error', function () { this.src = 'images/placeholder.png'; });
    }

    function loadCollection() {
        api('public_products', 'GET')
            .done(function (res) {
                publicProducts = res.products;
                renderCollection(publicProducts);
            })
            .fail(function (xhr) {
                $('#productGrid').empty();
                showAlert('danger', errMsg(xhr), '#collectionAlert');
            });
    }

    function initHome() {
        loadCollection();

        $('#productGrid').on('click', '[data-view-id]', function () {
            const id = Number($(this).data('viewId'));
            const product = publicProducts.find(function (p) { return p.id === id; });
            if (product) { showDetails(product); }
        });

        $('#contactForm').on('submit', function (e) {
            e.preventDefault();
            // Demo form: no email is sent. Connect this to a mail service or backend when ready.
            $('#contactForm')[0].reset();
            showAlert('info', 'Thank you for your message. This contact form is a placeholder and does not send email yet.', '#contactAlert');
        });
    }

    // =====================================================================
    // ADMIN LOGIN
    // =====================================================================
    function initLogin() {
        $('#loginForm').on('submit', function (e) {
            e.preventDefault();
            const $btn = $('#loginBtn').prop('disabled', true).text('Logging in...');
            api('login', 'POST', {
                email: $('#loginEmail').val(),
                password: $('#loginPassword').val()
            })
            .done(function () {
                window.location.href = 'index.php?page=dashboard';
            })
            .fail(function (xhr) {
                $btn.prop('disabled', false).text('Login');
                showAlert('danger', errMsg(xhr), '#loginAlert');
            });
        });
    }

    // =====================================================================
    // ADMIN DASHBOARD
    // =====================================================================
    let table = null;
    let pendingDeleteId = null;

    function editingRow() {
        return $('#productsTable tbody tr.row-editing, #productsTable tbody tr.row-new').first();
    }

    function fieldInput(name, value, type, extra) {
        return '<input type="' + (type || 'text') + '" class="form-control form-control-sm" data-field="' + name + '" value="' + esc(value) + '" ' + (extra || '') + '>';
    }
    function fieldSelect(name, options, selected) {
        return '<select class="form-select form-select-sm" data-field="' + name + '">' +
            options.map(function (o) {
                return '<option value="' + esc(o) + '"' + (o === selected ? ' selected' : '') + '>' + esc(o) + '</option>';
            }).join('') + '</select>';
    }

    // Builds the 12 table cells used while a row is in add or edit mode.
    function editCells(p, isNew) {
        const idText = isNew ? 'New' : p.id;
        return '' +
            '<td>' + esc(idText) + '</td>' +
            '<td>' + fieldInput('product_name', p.product_name || '') +
                '<textarea class="form-control form-control-sm mt-1" rows="2" placeholder="Description" data-field="description">' + esc(p.description || '') + '</textarea></td>' +
            '<td>' + fieldInput('brand', p.brand || '') + '</td>' +
            '<td>' + fieldSelect('category', CATEGORIES, p.category || CATEGORIES[0]) + '</td>' +
            '<td>' + fieldSelect('size', SIZES, p.size || 'M') + '</td>' +
            '<td>' + fieldInput('color', p.color || '') + '</td>' +
            '<td>' + fieldInput('sku', p.sku || '') + '</td>' +
            '<td>' + fieldInput('price', p.price !== undefined ? p.price : '', 'number', 'min="0" step="0.01"') + '</td>' +
            '<td>' + fieldInput('quantity', p.quantity !== undefined ? p.quantity : 0, 'number', 'min="0" step="1"') +
                '<div class="mt-1">' + fieldSelect('status', STATUSES, p.status || 'active') + '</div></td>' +
            '<td><img src="' + esc(p.image || 'images/placeholder.png') + '" class="img-thumbnail mb-1 preview-img" width="80" height="60" alt="Image preview">' +
                '<input type="file" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" data-role="image"></td>' +
            '<td></td>' +
            '<td><div class="btn-group btn-group-sm">' +
                '<button type="button" class="btn btn-success" data-act="save">Save</button>' +
                '<button type="button" class="btn btn-outline-secondary" data-act="cancel">Cancel</button>' +
            '</div></td>';
    }

    function setRowBusy($tr, busy) {
        $tr.find('button, input, select, textarea').prop('disabled', busy);
        $tr.find('[data-act=save]').text(busy ? 'Saving...' : 'Save');
    }

    function refreshAll() {
        loadProducts();
        loadStats();
    }

    function loadStats() {
        api('stats', 'GET').done(function (res) {
            const s = res.stats;
            $('#statTotal').text(s.total_products.toLocaleString());
            $('#statActive').text(s.active_products.toLocaleString());
            $('#statOut').text(s.out_of_stock.toLocaleString());
            $('#statQty').text(s.total_quantity.toLocaleString());
        });
    }

    function loadProducts() {
        $('#tableLoading').removeClass('d-none');
        return api('products', 'GET')
            .done(function (res) {
                table.clear().rows.add(res.products).draw(false);
            })
            .fail(function (xhr) {
                showAlert('danger', errMsg(xhr));
            })
            .always(function () {
                $('#tableLoading').addClass('d-none');
            });
    }

    function startAdd() {
        if (editingRow().length) {
            return showAlert('warning', 'Please save or cancel the row that is currently open first.');
        }
        const $tr = $('<tr class="table-warning row-new"></tr>').html(editCells({}, true));
        $('#productsTable tbody .dataTables_empty').closest('tr').remove();
        $('#productsTable tbody').prepend($tr);
        $tr.find('[data-field=product_name]').trigger('focus');
    }

    function startEdit($tr) {
        if (editingRow().length) {
            return showAlert('warning', 'Please save or cancel the row that is currently open first.');
        }
        const product = table.row($tr[0]).data();
        $tr.data('original', $tr.html()).addClass('table-warning row-editing').html(editCells(product, false));
    }

    function cancelEdit($tr) {
        if ($tr.hasClass('row-new')) {
            $tr.remove();
            return;
        }
        $tr.removeClass('table-warning row-editing').html($tr.data('original'));
    }

    function saveRow($tr) {
        const isNew = $tr.hasClass('row-new');
        const formData = new FormData();
        $tr.find('[data-field]').each(function () {
            formData.append(this.dataset.field, this.value);
        });
        const file = $tr.find('[data-role=image]')[0].files[0];
        if (file) {
            formData.append('image', file);
        }
        if (!isNew) {
            formData.append('id', $tr.attr('data-id'));
        }

        setRowBusy($tr, true);
        $.ajax({
            url: 'api.php?action=' + (isNew ? 'create_product' : 'update_product'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json'
        })
        .done(function (res) {
            showAlert('success', res.message);
            refreshAll();
        })
        .fail(function (xhr) {
            setRowBusy($tr, false);
            showAlert('danger', errMsg(xhr));
        });
    }

    function exportCsv() {
        const cols = ['id', 'product_name', 'brand', 'category', 'size', 'color', 'sku', 'price', 'quantity', 'status', 'availability', 'description'];
        const rows = table.rows({ search: 'applied' }).data().toArray();
        const cell = function (v) { return '"' + String(v === null || v === undefined ? '' : v).replace(/"/g, '""') + '"'; };
        const lines = [cols.join(',')].concat(rows.map(function (r) {
            return cols.map(function (c) { return cell(r[c]); }).join(',');
        }));
        const blob = new Blob(['\ufeff' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'products-' + new Date().toISOString().slice(0, 10) + '.csv';
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
    }

    function initDashboard() {
        table = $('#productsTable').DataTable({
            data: [],
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'All']],
            createdRow: function (row, data) { $(row).attr('data-id', data.id); },
            columns: [
                { data: 'id' },
                { data: 'product_name', render: txt },
                { data: 'brand', render: txt },
                { data: 'category', render: txt },
                { data: 'size', render: txt },
                { data: 'color', render: txt },
                { data: 'sku', render: txt },
                { data: 'price', render: function (d, t) { return t === 'display' ? money(d) : d; } },
                { data: 'quantity', render: function (d, t) {
                    return t === 'display'
                        ? '<span class="badge ' + (d > 0 ? 'text-bg-success' : 'text-bg-danger') + '">' + d + '</span>'
                        : d;
                } },
                { data: 'image', orderable: false, searchable: false, render: function (d, t, row) {
                    return t === 'display'
                        ? '<img src="' + esc(d) + '" alt="' + esc(row.product_name) + '" class="img-thumbnail" width="80" height="60" loading="lazy" role="button" tabindex="0" data-zoom="' + esc(d) + '">'
                        : d;
                } },
                { data: 'availability', visible: false, render: txt },
                { data: null, orderable: false, searchable: false, className: 'text-nowrap d-print-none', render: function () {
                    return '<div class="btn-group btn-group-sm" role="group">' +
                        '<button type="button" class="btn btn-outline-secondary" data-act="view">View</button>' +
                        '<button type="button" class="btn btn-outline-primary" data-act="edit">Edit</button>' +
                        '<button type="button" class="btn btn-outline-danger" data-act="delete">Delete</button>' +
                        '</div>';
                } }
            ],
            language: {
                search: 'Search:',
                info: 'Showing _START_ to _END_ of _TOTAL_ products',
                infoEmpty: 'No products to show',
                infoFiltered: '(filtered from _MAX_ total)',
                zeroRecords: 'No matching products found.',
                emptyTable: 'No products yet. Click "+ Add Product" to create one.'
            }
        });

        table.on('draw', function () {
            const info = table.page.info();
            $('#recordCount').text(info.recordsDisplay + ' of ' + info.recordsTotal);
            $('#productsTable img[data-zoom]').off('error').on('error', function () { this.src = 'images/placeholder.png'; });
        });

        // Toolbar actions
        $('#addProductBtn').on('click', startAdd);
        $('#exportCsvBtn').on('click', exportCsv);
        $('#printBtn').on('click', function () { window.print(); });
        $('#logoutBtn').on('click', function () {
            api('logout', 'POST').always(function () { window.location.href = 'index.php'; });
        });

        // Filters use DataTables column search
        $('#filterCategory').on('change', function () {
            table.column(3).search(this.value ? '^' + this.value + '$' : '', true, false).draw();
        });
        $('#filterSize').on('change', function () {
            table.column(4).search(this.value ? '^' + this.value + '$' : '', true, false).draw();
        });
        $('#filterAvailability').on('change', function () {
            table.column(10).search(this.value ? '^' + this.value + '$' : '', true, false).draw();
        });

        // Row-level actions (delegated, so they work after redraws)
        const $tbody = $('#productsTable tbody');
        $tbody.on('click', '[data-act=edit]', function () { startEdit($(this).closest('tr')); });
        $tbody.on('click', '[data-act=cancel]', function () { cancelEdit($(this).closest('tr')); });
        $tbody.on('click', '[data-act=save]', function () { saveRow($(this).closest('tr')); });
        $tbody.on('click', '[data-act=view]', function () {
            showDetails(table.row($(this).closest('tr')[0]).data());
        });
        $tbody.on('click', '[data-act=delete]', function () {
            const product = table.row($(this).closest('tr')[0]).data();
            pendingDeleteId = product.id;
            $('#confirmName').text(product.product_name);
            modal('confirmModal').show();
        });
        $tbody.on('click', '[data-zoom]', function () {
            $('#imageModalImg').attr('src', $(this).attr('data-zoom')).attr('alt', $(this).attr('alt'));
            modal('imageModal').show();
        });
        $tbody.on('change', '[data-role=image]', function () {
            const file = this.files[0];
            if (!file) { return; }
            if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
                showAlert('danger', 'Only JPG, JPEG, PNG, and WebP images are allowed.');
                this.value = '';
                return;
            }
            $(this).closest('td').find('.preview-img').attr('src', URL.createObjectURL(file));
        });

        $('#confirmDeleteBtn').on('click', function () {
            const $btn = $(this).prop('disabled', true);
            api('delete_product', 'POST', { id: pendingDeleteId })
                .done(function (res) {
                    modal('confirmModal').hide();
                    showAlert('success', res.message);
                    refreshAll();
                })
                .fail(function (xhr) {
                    modal('confirmModal').hide();
                    showAlert('danger', errMsg(xhr));
                })
                .always(function () { $btn.prop('disabled', false); });
        });

        refreshAll();
    }

    // ---------- Boot -------------------------------------------------------
    $(function () {
        if (PAGE === 'home') { initHome(); }
        if (PAGE === 'login') { initLogin(); }
        if (PAGE === 'dashboard') { initDashboard(); }
    });

})(jQuery);
</script>
</body>
</html>
