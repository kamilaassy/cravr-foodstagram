<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);
}
function isLoggedIn(): bool { return !empty($_SESSION['user_id']); }
function requireLogin(): void { if (!isLoggedIn()) { header('Location: ' . BASE_URL . '/login.php'); exit; } }
function currentUser(): ?array { return $_SESSION['user'] ?? null; }
function currentUserId(): int { return (int)($_SESSION['user_id'] ?? 0); }

function loginUser(PDO $pdo, string $login, string $password): bool {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :e OR username = :u LIMIT 1');
    $stmt->execute([':e' => $login, ':u' => $login]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user']    = $user;
        return true;
    }
    return false;
}
function refreshSession(PDO $pdo): void {
    if (!isLoggedIn()) return;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([currentUserId()]);
    $user = $stmt->fetch();
    if ($user) $_SESSION['user'] = $user;
}
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
