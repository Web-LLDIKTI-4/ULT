<?php

/**
 * MySQL Proxy API untuk Web-SPLT
 *
 * File ini harus di-upload ke server production: https://ult.lldikti4.id/api/mysql-proxy.php
 *
 * Fungsi:
 * - Jembatan antara aplikasi lokal dengan database production
 * - Secure access menggunakan API Token
 * - Support CRUD operations untuk tables: counters, queues
 *
 * Setup:
 * 1. Upload file ini ke server production
 * 2. Setup environment variables atau .env file
 * 3. Generate token rahasia yang kuat
 * 4. Update .env di aplikasi lokal dengan URL dan token ini
 */

// Load environment variables (jika menggunakan .env file)
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);
        
        // Remove quotes from value
        if (preg_match('/^"(.*)"$/', $value, $matches)) {
            $value = $matches[1];
        } elseif (preg_match("/^'(.*)'$/", $value, $matches)) {
            $value = $matches[1];
        }
        
        if (!array_key_exists($name, $_ENV)) {
            $_ENV[$name] = $value;
        }
    }
}

// Helper function untuk get environment variable
function env($key, $default = null) {
    return $_ENV[$key] ?? getenv($key) ?: $default;
}

// ============================================
// SECURITY SETTINGS
// ============================================
define('API_TOKEN', env('MYSQL_PROXY_API_TOKEN')); // ⚠️ Token HARUS sama dengan .env!

// ============================================
// DATABASE SETTINGS (Server Production)
// ============================================
define('DB_HOST', env('MYSQL_PROXY_DB_HOST')); // atau 127.0.0.1
define('DB_NAME', env('MYSQL_PROXY_DB_NAME'));
define('DB_USER', env('MYSQL_PROXY_DB_USER'));
define('DB_PASS', env('MYSQL_PROXY_DB_PASS'));

// ============================================
// CORS HEADERS
// ============================================
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ============================================
// AUTHENTICATION
// ============================================
$headers = getallheaders();
$token = $headers['Authorization'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$token = str_replace('Bearer ', '', $token);

if ($token !== API_TOKEN) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized - Invalid API token']);
    exit;
}

// ============================================
// DATABASE CONNECTION
// ============================================
try {
    $pdo = new PDO(
        'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed: '.$e->getMessage(),
    ]);
    exit;
}

// ============================================
// HANDLE REQUEST
// ============================================
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

try {
    switch ($action) {
        // Test connection
        case 'test':
            echo json_encode([
                'success' => true,
                'message' => 'Connection successful',
                'database' => DB_NAME,
                'server_time' => date('Y-m-d H:i:s'),
            ]);
            break;

            // Execute custom SQL query
        case 'query':
            $sql = $input['sql'] ?? '';
            $params = $input['params'] ?? [];

            if (empty($sql)) {
                throw new Exception('SQL query is required');
            }

            // Security: Only allow SELECT, INSERT, UPDATE, DELETE
            $sqlUpper = strtoupper(trim($sql));
            $allowed = ['SELECT', 'INSERT', 'UPDATE', 'DELETE', 'SHOW'];
            $isAllowed = false;
            foreach ($allowed as $cmd) {
                if (strpos($sqlUpper, $cmd) === 0) {
                    $isAllowed = true;
                    break;
                }
            }

            if (! $isAllowed) {
                throw new Exception('Only SELECT, INSERT, UPDATE, DELETE queries are allowed');
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            if (strpos($sqlUpper, 'SELECT') === 0 || strpos($sqlUpper, 'SHOW') === 0) {
                $result = $stmt->fetchAll();
            } else {
                $result = [
                    'affected_rows' => $stmt->rowCount(),
                    'last_insert_id' => $pdo->lastInsertId(),
                ];
            }

            echo json_encode([
                'success' => true,
                'data' => $result,
            ]);
            break;

            // Get all counters
        case 'counters':
            $stmt = $pdo->query('SELECT * FROM counters ORDER BY id ASC');
            $counters = $stmt->fetchAll();

            echo json_encode([
                'success' => true,
                'data' => $counters,
                'count' => count($counters),
            ]);
            break;

            // Get queues (with optional date filter)
        case 'queues':
            $date = $input['date'] ?? date('Y-m-d');
            $stmt = $pdo->prepare('SELECT * FROM queues WHERE DATE(created_at) = ? ORDER BY id DESC');
            $stmt->execute([$date]);
            $queues = $stmt->fetchAll();

            echo json_encode([
                'success' => true,
                'data' => $queues,
                'count' => count($queues),
                'date' => $date,
            ]);
            break;

            // Get single queue by ID
        case 'get_queue':
            $id = $input['id'] ?? null;
            if (! $id) {
                throw new Exception('Queue ID is required');
            }

            $stmt = $pdo->prepare('SELECT * FROM queues WHERE id = ?');
            $stmt->execute([$id]);
            $queue = $stmt->fetch();

            if (! $queue) {
                throw new Exception('Queue not found');
            }

            echo json_encode([
                'success' => true,
                'data' => $queue,
            ]);
            break;

            // Get counter by ID
        case 'get_counter':
            $id = $input['id'] ?? null;
            if (! $id) {
                throw new Exception('Counter ID is required');
            }

            $stmt = $pdo->prepare('SELECT * FROM counters WHERE id = ?');
            $stmt->execute([$id]);
            $counter = $stmt->fetch();

            if (! $counter) {
                throw new Exception('Counter not found');
            }

            echo json_encode([
                'success' => true,
                'data' => $counter,
            ]);
            break;

            // Get statistics
        case 'stats':
            $date = $input['date'] ?? date('Y-m-d');

            $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM queues WHERE DATE(created_at) = ?');
            $stmt->execute([$date]);
            $total = $stmt->fetch()['total'];

            $stmt = $pdo->prepare("SELECT COUNT(*) as waiting FROM queues WHERE DATE(created_at) = ? AND status = 'waiting'");
            $stmt->execute([$date]);
            $waiting = $stmt->fetch()['waiting'];

            $stmt = $pdo->prepare("SELECT COUNT(*) as served FROM queues WHERE DATE(created_at) = ? AND status = 'served'");
            $stmt->execute([$date]);
            $served = $stmt->fetch()['served'];

            $stmt = $pdo->prepare("SELECT COUNT(*) as finished FROM queues WHERE DATE(created_at) = ? AND status = 'finished'");
            $stmt->execute([$date]);
            $finished = $stmt->fetch()['finished'];

            echo json_encode([
                'success' => true,
                'data' => [
                    'date' => $date,
                    'total' => $total,
                    'waiting' => $waiting,
                    'served' => $served,
                    'finished' => $finished,
                ],
            ]);
            break;
        case 'settings':
            // Fetch only the first settings row
            $stmt = $pdo->prepare('SELECT * FROM settings LIMIT 1');
            $stmt->execute();
            $setting = $stmt->fetch();

            echo json_encode([
                'success' => true,
                'data' => $setting,
            ]);
            break;
        default:
            throw new Exception('Invalid action: '.$action);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error: '.$e->getMessage(),
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
    ]);
}
