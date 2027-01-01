<?php
if (file_exists(__DIR__ . '/config.php')) { require_once __DIR__ . '/config.php'; }
foreach (['DB_HOST'=>'localhost','DB_NAME'=>'','DB_USER'=>'','DB_PASS'=>'','DB_CHARSET'=>'utf8mb4','ADMIN_NOTIFICATION_EMAIL'=>''] as $k=>$v) { if (!defined($k)) define($k,$v); }
if (!defined('JWT_SECRET') || JWT_SECRET === '') {
    $secretFile = __DIR__ . '/data/.jwt_secret';
    if (!is_dir(__DIR__ . '/data')) { @mkdir(__DIR__ . '/data', 0755, true); }
    $secret = file_exists($secretFile) ? trim((string)file_get_contents($secretFile)) : '';
    if ($secret === '') { $secret = bin2hex(random_bytes(32)); @file_put_contents($secretFile, $secret, LOCK_EX); @chmod($secretFile, 0600); }
    if (!defined('JWT_SECRET')) define('JWT_SECRET', $secret);
}

// Set JSON headers and CORS headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Respond immediately to preflight OPTIONS requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

/**
 * Returns a singleton PDO database connection.
 * Primary: MySQL
 * Fallback: SQLite (ensures the site works even before MySQL database is created in hPanel)
 */
function getDbConnection() {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $mysqlError = null;

    // 1. Try MySQL Connection
    if (defined('DB_NAME') && DB_NAME !== '' && DB_NAME !== 'u698961719_utility_placeholder') {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            return $pdo;
        } catch (\PDOException $e) {
            $mysqlError = $e->getMessage();
        }
    }

    // 2. Fallback to SQLite
    try {
        $sqliteDir = __DIR__ . '/data';
        if (!is_dir($sqliteDir)) {
            @mkdir($sqliteDir, 0755, true);
        }
        $sqlitePath = $sqliteDir . '/utilitytools.sqlite';
        $pdo = new PDO("sqlite:" . $sqlitePath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Ensure tables exist in SQLite fallback
        initSqliteTables($pdo);

        return $pdo;
    } catch (\Exception $e) {
        http_response_code(500);
        echo json_encode([
            'code' => 500,
            'message' => 'Database connection failed.',
            'mysql_error' => $mysqlError,
            'sqlite_error' => $e->getMessage(),
            'hint' => 'Please configure MySQL credentials in api/config.php or ensure writable directory for SQLite.'
        ]);
        exit;
    }
}

/**
 * Automatically initializes SQLite fallback schema if MySQL is not yet configured.
 */
function initSqliteTables($pdo) {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id TEXT PRIMARY KEY,
            email TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            role TEXT DEFAULT 'admin',
            name TEXT DEFAULT 'Admin',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS admin_settings (
            id TEXT PRIMARY KEY,
            google_ads_account_id TEXT DEFAULT '',
            google_ads_client_id TEXT DEFAULT '',
            google_ads_unit_ids TEXT DEFAULT '',
            google_ads_enabled INTEGER DEFAULT 0,
            ad_network TEXT DEFAULT 'adsense',
            ad_network_api_key TEXT DEFAULT '',
            gsc_verification_code TEXT DEFAULT '',
            gsc_property_url TEXT DEFAULT '',
            ga4_tracking_id TEXT DEFAULT '',
            ga4_property_id TEXT DEFAULT '',
            facebook_pixel_id TEXT DEFAULT '',
            facebook_pixel_enabled INTEGER DEFAULT 0,
            ad_networks TEXT DEFAULT '{}',
            social_media_links TEXT DEFAULT '{}',
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS ads (
            id TEXT PRIMARY KEY,
            title TEXT NOT NULL,
            description TEXT DEFAULT '',
            link TEXT DEFAULT '',
            image TEXT DEFAULT '',
            placement TEXT DEFAULT 'home_sidebar',
            active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS calculator_usage (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            calculator_name TEXT NOT NULL,
            user_session_id TEXT DEFAULT '',
            category TEXT DEFAULT '',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS ad_analytics (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ad_id TEXT DEFAULT '',
            ad_title TEXT DEFAULT '',
            placement TEXT DEFAULT '',
            impressions INTEGER DEFAULT 0,
            clicks INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS contact_submissions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            phone TEXT DEFAULT 'Not provided',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Default admin seeding removed for security (1 Jan 2027). Create admin manually.

    // Seed default settings if missing
    $stmt2 = $pdo->query("SELECT COUNT(*) FROM admin_settings");
    if ($stmt2->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO admin_settings (id, google_ads_enabled, facebook_pixel_enabled, ad_networks, social_media_links) VALUES ('cfg_default0001', 0, 0, '{}', '{\"facebook\":\"\",\"twitter\":\"\",\"instagram\":\"\",\"linkedin\":\"\",\"youtube\":\"\",\"tiktok\":\"\"}')");
    }
}

/**
 * Generates random 15-character ID
 */
function generateId($length = 15) {
    return substr(bin2hex(random_bytes(10)), 0, $length);
}

/**
 * Reads JSON payload from php://input
 */
function getJsonInput() {
    $raw = file_get_contents('php://input');
    if (empty($raw)) {
        return $_POST;
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

/**
 * Creates a lightweight signed token for admin session
 */
function createAuthToken($payload) {
    $header = base64_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
    $body = base64_encode(json_encode($payload));
    $signature = hash_hmac('sha256', "$header.$body", JWT_SECRET, true);
    $signatureEnc = base64_encode($signature);
    return "$header.$body.$signatureEnc";
}

/**
 * Validates bearer token
 */
function verifyAuthToken($token) {
    if (!$token) return false;
    $parts = explode('.', $token);
    if (count($parts) !== 3) return false;
    list($header, $body, $sig) = $parts;
    $expectedSig = base64_encode(hash_hmac('sha256', "$header.$body", JWT_SECRET, true));
    if (!hash_equals($expectedSig, $sig)) return false;
    $payload = json_decode(base64_decode($body), true);
    if (!$payload) return false;
    if (isset($payload['exp']) && $payload['exp'] < time()) return false;
    return $payload;
}

/**
 * Extracts Bearer token from headers
 */
function getBearerToken() {
    $headers = getallheaders();
    if (isset($headers['Authorization'])) {
        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            return $matches[1];
        }
    }
    return null;
}
