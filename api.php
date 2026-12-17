<?php
declare(strict_types=1);

/*
 * JSON API used by index.php through jQuery AJAX.
 * Public:    products (active only)
 * Admin:     login (public), logout, products (all), stats, create, update, delete
 */

require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

start_secure_session();

const MAX_IMAGE_BYTES = 2 * 1024 * 1024; // 2 MB
const ALLOWED_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

function respond(int $code, array $payload): never
{
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function fail(int $code, string $message): never
{
    respond($code, ['success' => false, 'message' => $message]);
}

function require_method(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        fail(405, 'Method not allowed.');
    }
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        fail(401, 'Your session has expired. Please log in again.');
    }
}

function require_csrf(): void
{
    if (!verify_csrf()) {
        fail(403, 'Security token is invalid. Please refresh the page and try again.');
    }
}

/** Builds PDO named parameters (":name" keys) from cleaned product data. */
function product_params(array $data, ?string $image, ?int $id = null): array
{
    $params = [];
    foreach ($data as $key => $value) {
        $params[':' . $key] = $value;
    }
    $params[':image'] = $image;
    if ($id !== null) {
        $params[':id'] = $id;
    }
    return $params;
}

/** Converts a database row into the shape the frontend expects. */
function format_product(array $row): array
{
    $quantity = (int)$row['quantity'];
    $availability = match (true) {
        $row['status'] === 'inactive' => 'Inactive',
        $quantity === 0               => 'Out of Stock',
        default                       => 'In Stock',
    };

    return [
        'id'           => (int)$row['id'],
        'product_name' => $row['product_name'],
        'brand'        => $row['brand'],
        'category'     => $row['category'],
        'size'         => $row['size'],
        'color'        => $row['color'],
        'sku'          => $row['sku'],
        'price'        => (float)$row['price'],
        'quantity'     => $quantity,
        'description'  => $row['description'] ?? '',
        'status'       => $row['status'],
        'image'        => $row['image'] ?: 'images/placeholder.png',
        'availability' => $availability,
        'created_at'   => $row['created_at'] ?? null,
        'updated_at'   => $row['updated_at'] ?? null,
    ];
}

/**
 * Validates and normalizes product input from $_POST.
 * Appends human-readable messages to $errors and returns the cleaned data.
 */
function clean_product_input(array $in, array &$errors): array
{
    $data = [
        'product_name' => trim((string)($in['product_name'] ?? '')),
        'brand'        => trim((string)($in['brand'] ?? '')),
        'category'     => trim((string)($in['category'] ?? '')),
        'size'         => trim((string)($in['size'] ?? '')),
        'color'        => trim((string)($in['color'] ?? '')),
        'sku'          => strtoupper(trim((string)($in['sku'] ?? ''))),
        'price'        => trim((string)($in['price'] ?? '')),
        'quantity'     => trim((string)($in['quantity'] ?? '')),
        'description'  => trim((string)($in['description'] ?? '')),
        'status'       => trim((string)($in['status'] ?? 'active')),
    ];

    if ($data['product_name'] === '' || mb_strlen($data['product_name']) > 150) {
        $errors[] = 'Product name is required (maximum 150 characters).';
    }
    if ($data['brand'] === '' || mb_strlen($data['brand']) > 100) {
        $errors[] = 'Brand is required (maximum 100 characters).';
    }
    if (!in_array($data['category'], CATEGORIES, true)) {
        $errors[] = 'Please choose a valid category.';
    }
    if (!in_array($data['size'], SIZES, true)) {
        $errors[] = 'Please choose a valid size.';
    }
    if ($data['color'] === '' || mb_strlen($data['color']) > 50) {
        $errors[] = 'Color is required (maximum 50 characters).';
    }
    if (!preg_match('/^[A-Z0-9-]{3,40}$/', $data['sku'])) {
        $errors[] = 'SKU must be 3 to 40 characters: letters, numbers, and hyphens only.';
    }
    if (!is_numeric($data['price']) || (float)$data['price'] < 0 || (float)$data['price'] > 9999999.99) {
        $errors[] = 'Price must be a number between 0 and 9,999,999.99 PKR.';
    }
    if (!ctype_digit($data['quantity']) || (int)$data['quantity'] > 100000) {
        $errors[] = 'Quantity must be a whole number from 0 to 100,000.';
    }
    if (mb_strlen($data['description']) > 2000) {
        $errors[] = 'Description must be 2000 characters or fewer.';
    }
    if (!in_array($data['status'], STATUSES, true)) {
        $errors[] = 'Status must be active or inactive.';
    }

    $data['price']    = round((float)$data['price'], 2);
    $data['quantity'] = (int)$data['quantity'];
    return $data;
}

/**
 * Validates and stores an uploaded image.
 * Returns the stored relative path, or null when no file was sent.
 * Throws RuntimeException with a user-friendly message on failure.
 */
function handle_image_upload(): ?string
{
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES['image'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image upload failed. Please try again.');
    }
    if ($file['size'] > MAX_IMAGE_BYTES) {
        throw new RuntimeException('Image must be 2 MB or smaller.');
    }

    // Check the real file content, not the browser-supplied type or extension.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
        throw new RuntimeException('Only JPG, JPEG, PNG, and WebP images are allowed.');
    }
    if (@getimagesize($file['tmp_name']) === false) {
        throw new RuntimeException('The uploaded file is not a valid image.');
    }

    $dir = __DIR__ . '/images/uploads';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        throw new RuntimeException('Image storage folder could not be created.');
    }

    // Random, server-generated filename prevents collisions and path tricks.
    $filename = 'product_' . bin2hex(random_bytes(12)) . '.' . ALLOWED_IMAGE_TYPES[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
        throw new RuntimeException('The image could not be saved on the server.');
    }

    return 'images/uploads/' . $filename;
}

/** Deletes an uploaded image file. Sample images are never removed. */
function delete_uploaded_image(?string $path): void
{
    if ($path && str_starts_with($path, 'images/uploads/')) {
        $full = __DIR__ . '/' . $path;
        if (is_file($full)) {
            unlink($full);
        }
    }
}

function fetch_product_by_id(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function parse_id(): int
{
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        fail(422, 'A valid product ID is required.');
    }
    return (int)$id;
}

// ---------------------------------------------------------------------------
// Routing
// ---------------------------------------------------------------------------

$action = (string)($_GET['action'] ?? '');

try {
    $pdo = get_pdo();
} catch (PDOException $e) {
    error_log('DB connection failed: ' . $e->getMessage());
    fail(503, 'The database is currently unavailable. Please try again later.');
}

try {
    switch ($action) {

        // ----- Public -----------------------------------------------------
        case 'public_products':
            require_method('GET');
            $rows = $pdo->query(
                "SELECT * FROM products WHERE status = 'active' ORDER BY id ASC"
            )->fetchAll();
            respond(200, ['success' => true, 'products' => array_map('format_product', $rows)]);

        // ----- Authentication ---------------------------------------------
        case 'login':
            require_method('POST');
            require_csrf();

            $email    = strtolower(trim((string)($_POST['email'] ?? '')));
            $password = (string)($_POST['password'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
                fail(422, 'Please enter a valid email and password.');
            }

            $stmt = $pdo->prepare('SELECT id, name, email, password FROM admins WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $admin = $stmt->fetch();

            // Same generic message for unknown email and wrong password.
            if (!$admin || !password_verify($password, $admin['password'])) {
                fail(401, 'Invalid email or password.');
            }

            session_regenerate_id(true);
            $_SESSION['admin_id']    = (int)$admin['id'];
            $_SESSION['admin_name']  = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];

            respond(200, ['success' => true, 'message' => 'Login successful.']);

        case 'logout':
            require_method('POST');
            require_csrf();
            log_out_admin();
            respond(200, ['success' => true, 'message' => 'You have been logged out.']);

        // ----- Admin-only -------------------------------------------------
        case 'products':
            require_method('GET');
            require_admin();
            $rows = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
            respond(200, ['success' => true, 'products' => array_map('format_product', $rows)]);

        case 'stats':
            require_method('GET');
            require_admin();
            $stats = $pdo->query(
                "SELECT
                    COUNT(*)                                          AS total_products,
                    COUNT(CASE WHEN status = 'active' THEN 1 END)     AS active_products,
                    COUNT(CASE WHEN quantity = 0 THEN 1 END)          AS out_of_stock,
                    COALESCE(SUM(quantity), 0)                        AS total_quantity
                 FROM products"
            )->fetch();
            respond(200, [
                'success' => true,
                'stats'   => [
                    'total_products'     => (int)$stats['total_products'],
                    'active_products'    => (int)$stats['active_products'],
                    'out_of_stock'       => (int)$stats['out_of_stock'],
                    'total_quantity'     => (int)$stats['total_quantity'],
                ],
            ]);

        case 'create_product':
            require_method('POST');
            require_admin();
            require_csrf();

            $errors = [];
            $data = clean_product_input($_POST, $errors);
            if ($errors) {
                fail(422, implode(' ', $errors));
            }

            $imagePath = handle_image_upload();

            try {
                $sql = 'INSERT INTO products
                        (product_name, brand, category, size, color, sku, price, quantity, description, status, image)
                     VALUES
                        (:product_name, :brand, :category, :size, :color, :sku, :price, :quantity, :description, :status, :image)';
                if (db_driver() === 'pgsql') {
                    $stmt = $pdo->prepare($sql . ' RETURNING id');
                    $stmt->execute(product_params($data, $imagePath));
                    $newId = (int)$stmt->fetchColumn();
                } else {
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(product_params($data, $imagePath));
                    $newId = (int)$pdo->lastInsertId();
                }
            } catch (PDOException $e) {
                delete_uploaded_image($imagePath); // keep storage clean if the insert failed
                if (is_duplicate_key($e)) {
                    fail(409, 'A product with this SKU already exists.');
                }
                throw $e;
            }

            respond(201, [
                'success' => true,
                'message' => 'Product added successfully.',
                'product' => format_product(fetch_product_by_id($pdo, $newId)),
            ]);

        case 'update_product':
            require_method('POST');
            require_admin();
            require_csrf();

            $id = parse_id();
            $existing = fetch_product_by_id($pdo, $id);
            if (!$existing) {
                fail(404, 'Product not found.');
            }

            $errors = [];
            $data = clean_product_input($_POST, $errors);
            if ($errors) {
                fail(422, implode(' ', $errors));
            }

            $newImage = handle_image_upload();
            $imagePath = $newImage ?? $existing['image'];

            try {
                $stmt = $pdo->prepare(
                    'UPDATE products SET
                        product_name = :product_name, brand = :brand, category = :category,
                        size = :size, color = :color, sku = :sku, price = :price,
                        quantity = :quantity, description = :description, status = :status,
                        image = :image
                     WHERE id = :id'
                );
                $stmt->execute(product_params($data, $imagePath, $id));
            } catch (PDOException $e) {
                delete_uploaded_image($newImage);
                if (is_duplicate_key($e)) {
                    fail(409, 'A product with this SKU already exists.');
                }
                throw $e;
            }

            // Remove the old uploaded file only after the database update succeeded.
            if ($newImage && $existing['image'] !== $newImage) {
                delete_uploaded_image($existing['image']);
            }

            respond(200, [
                'success' => true,
                'message' => 'Product updated successfully.',
                'product' => format_product(fetch_product_by_id($pdo, $id)),
            ]);

        case 'delete_product':
            require_method('POST');
            require_admin();
            require_csrf();

            $id = parse_id();
            $existing = fetch_product_by_id($pdo, $id);
            if (!$existing) {
                fail(404, 'Product not found.');
            }

            $pdo->prepare('DELETE FROM products WHERE id = :id')->execute([':id' => $id]);
            delete_uploaded_image($existing['image']);

            respond(200, ['success' => true, 'message' => 'Product deleted successfully.']);

        default:
            fail(400, 'Unknown action.');
    }
} catch (RuntimeException $e) {
    // Expected, user-facing validation or upload problems.
    fail(422, $e->getMessage());
} catch (Throwable $e) {
    error_log('API error: ' . $e->getMessage());
    fail(500, 'An unexpected server error occurred. Please try again.');
}
