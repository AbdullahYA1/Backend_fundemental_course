<?php
// دوال المصادقة (Authentication)
require_once 'config.php';

function register_user(string $name, string $email, string $password): array {
    $pdo = get_auth_db();

    $check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $check->execute([':email' => $email]);
    if ($check->fetch()) {
        return ['success' => false, 'error' => 'هذا الإيميل مسجّل مسبقاً'];
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT); // bcrypt

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
    $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hashed]);

    return ['success' => true, 'id' => (int) $pdo->lastInsertId()];
}

function login_user(string $email, string $password): array {
    $pdo  = get_auth_db();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'error' => 'الإيميل أو كلمة السر غلط'];
    }

    session_regenerate_id(true); // يحمي من Session Fixation

    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
    $_SESSION['logged_in']  = true;

    return ['success' => true, 'user' => $user];
}

function logout_user(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"]);
    }
    session_destroy();
}

function is_logged_in(): bool {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function require_login(string $redirect = 'login.php'): void {
    if (!is_logged_in()) {
        header("Location: $redirect");
        exit;
    }
}

function require_admin(): void {
    require_login();
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        die("<h2>غير مسموح — هذه الصفحة للمشرفين فقط</h2>");
    }
}

function current_user(): array|null {
    if (!is_logged_in()) return null;
    return [
        'id'    => $_SESSION['user_id'],
        'name'  => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role'  => $_SESSION['user_role'],
    ];
}
