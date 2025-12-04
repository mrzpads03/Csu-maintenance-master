<?php
session_start();

/*=========================================
  DATABASE CONNECTION
=========================================*/
$dsn  = 'mysql:host=localhost;port=3307;dbname=csu_maintenance;charset=utf8mb4';
$user = 'root';
$pass = ''; // XAMPP default

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("<h3 style='font-family:sans-serif;color:#b91c1c'>
            ❌ Database connection failed:
         </h3>" . htmlspecialchars($e->getMessage()));
}

/*=========================================
  HELPER FUNCTIONS
=========================================*/

if (!function_exists('current_user')) {
    function current_user() {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('current_user_id')) {
    function current_user_id() {
        return $_SESSION['user']['id'] ?? null;
    }
}

if (!function_exists('has_role')) {
    function has_role($role) {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === $role;
    }
}

if (!function_exists('any_role')) {
    function any_role(...$roles) {
        return isset($_SESSION['user']) && in_array($_SESSION['user']['role'], $roles, true);
    }
}

if (!function_exists('require_login')) {
    function require_login() {
        if (!isset($_SESSION['user'])) {
            header("Location: login.php");
            exit;
        }
    }
}

if (!function_exists('require_role')) {
    /**
     * Ensures user has specific role(s)
     * Usage:
     *   require_role('admin');
     *   require_role(['admin', 'lead_maintenance']);
     */
    function require_role($roles) {
        require_login();
        $userRole = $_SESSION['user']['role'] ?? '';

        if (is_array($roles)) {
            if (!in_array($userRole, $roles, true)) {
                http_response_code(403);
                echo '<h2 style="font-family:sans-serif;color:#b91c1c">🚫 Forbidden</h2>
                      <p style="font-family:sans-serif;color:#475569">
                      You do not have permission to access this page.</p>';
                exit;
            }
        } else {
            if ($userRole !== $roles) {
                http_response_code(403);
                echo '<h2 style="font-family:sans-serif;color:#b91c1c">🚫 Forbidden</h2>
                      <p style="font-family:sans-serif;color:#475569">
                      You do not have permission to access this page.</p>';
                exit;
            }
        }
    }
}
?>
