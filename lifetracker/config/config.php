<?php
date_default_timezone_set('Asia/Jakarta');
define('AVATAR_DIR', __DIR__ . '/../uploads/avatars/');

$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        throw new RuntimeException('File .env tidak dapat dibaca.');
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if (!preg_match('/^[A-Z_][A-Z0-9_]*$/', $key)) {
            continue;
        }
        if (
            strlen($value) >= 2 &&
            (($value[0] === '"' && substr($value, -1) === '"') ||
                ($value[0] === "'" && substr($value, -1) === "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        // Environment variable dari server/deployment lebih diutamakan dari .env.
        if (getenv($key) === false && !isset($_ENV[$key]) && !isset($_SERVER[$key])) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

function env_val(string $key, string $default = ''): string
{
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return (string) $value;
    }
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return (string) $_ENV[$key];
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return (string) $_SERVER[$key];
    }
    return $default;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $host = env_val('DB_HOST', '127.0.0.1');
        $port = env_val('DB_PORT', '3306');
        $name = env_val('DB_NAME', 'life_tracker');
        $user = env_val('DB_USER', 'root');
        $password = env_val('DB_PASSWORD');

        $pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $pdo;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function rupiah(float|int|string $amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function check_csrf(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf(), $token)) {
        http_response_code(403);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

function flash(string $type = '', string $message = ''): ?array
{
    if ($type !== '') {
        $_SESSION['flash'] = [$type, $message];
        return null;
    }
    $value = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($value) ? $value : null;
}

function user(): ?array
{
    if (empty($_SESSION['uid'])) {
        return null;
    }
    $query = db()->prepare(
        'SELECT id, name, email, password_hash AS password, avatar FROM users WHERE id = :id'
    );
    $query->execute(['id' => $_SESSION['uid']]);
    $currentUser = $query->fetch();
    if (!$currentUser) {
        unset($_SESSION['uid']);
        return null;
    }
    return $currentUser;
}

function require_login(): void
{
    if (!user()) {
        redirect('login.php');
    }
}

function find_user_by_email(string $email): ?array
{
    $query = db()->prepare(
        'SELECT id, name, email, password_hash AS password, avatar FROM users WHERE email = :email'
    );
    $query->execute(['email' => $email]);
    $foundUser = $query->fetch();
    return $foundUser ?: null;
}

function create_user(string $name, string $email, string $password): void
{
    $query = db()->prepare(
        'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password)'
    );
    $query->execute([
        'name' => $name,
        'email' => strtolower($email),
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ]);
}

function store_get(string $store): array
{
    $stores = ['habits', 'habit_logs', 'tasks', 'expenses', 'journal'];
    if (!in_array($store, $stores, true)) {
        throw new InvalidArgumentException('Jenis data tidak dikenal.');
    }
    if (empty($_SESSION['uid'])) {
        return [];
    }

    $query = db()->prepare(
        'SELECT data FROM app_data WHERE user_id = :user_id AND store_name = :store_name'
    );
    $query->execute(['user_id' => $_SESSION['uid'], 'store_name' => $store]);
    $json = $query->fetchColumn();
    if ($json === false) {
        return [];
    }

    $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($data)) {
        throw new UnexpectedValueException("Data {$store} harus berbentuk object atau array JSON.");
    }
    return $data;
}

function store_put(string $store, array $data): void
{
    if (empty($_SESSION['uid'])) {
        throw new RuntimeException('Sesi pengguna tidak tersedia.');
    }

    if ($store === 'user') {
        $query = db()->prepare(
            'UPDATE users SET name = :name, password_hash = :password, avatar = :avatar WHERE id = :id'
        );
        $query->execute([
            'name' => $data['name'],
            'password' => $data['password'],
            'avatar' => $data['avatar'] ?? '',
            'id' => $_SESSION['uid'],
        ]);
        return;
    }

    $stores = ['habits', 'habit_logs', 'tasks', 'expenses', 'journal'];
    if (!in_array($store, $stores, true)) {
        throw new InvalidArgumentException('Jenis data tidak dikenal.');
    }

    $query = db()->prepare(
        'INSERT INTO app_data (user_id, store_name, data) VALUES (:user_id, :store_name, :data) '
        . 'ON DUPLICATE KEY UPDATE data = VALUES(data)'
    );
    $query->execute([
        'user_id' => $_SESSION['uid'],
        'store_name' => $store,
        'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
    ]);
}