<?php
/**
 * Registrants list (admin only).
 *
 * Protected by the ADMIN_PASSWORD environment variable. If it is not set,
 * the page stays locked. Login is kept in a signed cookie, so it works even
 * when the site runs on several servers (no PHP session files needed).
 */
require __DIR__ . '/db.php';

const COOKIE_NAME = 'sr_admin';
const LOGIN_HOURS = 8;

$adminPassword = (string)(getenv('ADMIN_PASSWORD') ?: '');

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function isHttps(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function makeToken(string $password, int $expires): string
{
    return $expires . '.' . hash_hmac('sha256', 'admin|' . $expires, $password);
}

function hasValidToken(string $password): bool
{
    $token = $_COOKIE[COOKIE_NAME] ?? '';
    $parts = explode('.', $token, 2);

    if (count($parts) !== 2 || !ctype_digit($parts[0]) || (int)$parts[0] < time()) {
        return false;
    }

    return hash_equals(makeToken($password, (int)$parts[0]), $token);
}

function setLoginCookie(string $value, int $expires): void
{
    setcookie(COOKIE_NAME, $value, [
        'expires' => $expires,
        'path' => '/',
        'secure' => isHttps(),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
}

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$error = '';
$action = $_GET['action'] ?? '';

// Log out
if ($action === 'logout') {
    setLoginCookie('', time() - 3600);
    header('Location: registrations.php');
    exit;
}

// Log in
if ($adminPassword !== '' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (hash_equals($adminPassword, (string)($_POST['password'] ?? ''))) {
        $expires = time() + LOGIN_HOURS * 3600;
        setLoginCookie(makeToken($adminPassword, $expires), $expires);
        header('Location: registrations.php');
        exit;
    }

    sleep(1); // slow down password guessing
    $error = 'Incorrect password.';
}

$loggedIn = $adminPassword !== '' && hasValidToken($adminPassword);

// Load registrations
$rows = [];
$dbError = '';

if ($loggedIn) {
    try {
        $rows = getDatabase()
            ->query('SELECT * FROM registrations ORDER BY registered_at DESC, id DESC')
            ->fetchAll();
    } catch (Throwable $e) {
        error_log('Database error: ' . $e->getMessage());
        $dbError = 'Could not load registrations from the database.';
    }

    // CSV download
    if ($action === 'csv' && $dbError === '') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="registrations.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Full name', 'Email', 'Phone', 'Date of birth', 'Gender', 'Course', 'Address', 'Registered at'], ',', '"', '');

        foreach ($rows as $r) {
            $line = [$r['id'], $r['full_name'], $r['email'], $r['phone'], $r['dob'], $r['gender'], $r['course'], $r['address'], $r['registered_at']];
            // Stop spreadsheet apps from running cell values as formulas
            $line = array_map(fn($v) => preg_match('/^[=+\-@\t\r]/', (string)$v) ? "'" . $v : $v, $line);
            fputcsv($out, $line, ',', '"', '');
        }

        fclose($out);
        exit;
    }
}

function formatDateTime($value): string
{
    $ts = strtotime((string)$value . (preg_match('/[zZ]|[+-]\d{2}(:?\d{2})?$/', (string)$value) ? '' : ' UTC'));
    if ($ts === false) {
        return (string)$value;
    }

    return (new DateTime('@' . $ts))
        ->setTimezone(new DateTimeZone('Asia/Kolkata'))
        ->format('d M Y, h:i A');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Registrants · Student Registration</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <main class="page<?= $loggedIn ? ' page-wide' : '' ?>">

        <section class="form-card">
            <div class="brand-mark">SR</div>
            <p class="eyebrow">ADMIN</p>

<?php if ($adminPassword === ''): ?>

            <h1>Registrants</h1>
            <p class="subtitle">
                This page is locked. Set an <strong>ADMIN_PASSWORD</strong> environment variable
                on the server to enable it.
            </p>

<?php elseif (!$loggedIn): ?>

            <h1>Registrants</h1>
            <p class="subtitle">Enter the admin password to view registered students.</p>

            <form method="post" action="registrations.php" class="login-form">
                <div class="field">
                    <label for="password">Admin password</label>
                    <input type="password" id="password" name="password" required autofocus
                           autocomplete="current-password">
                </div>

                <?php if ($error): ?>
                    <p class="message error"><?= h($error) ?></p>
                <?php endif; ?>

                <button type="submit" id="submitBtn">View registrants</button>
            </form>

<?php else: ?>

            <div class="list-header">
                <div>
                    <h1>Registrants</h1>
                    <p class="subtitle">
                        <?= count($rows) ?> student<?= count($rows) === 1 ? '' : 's' ?> registered
                    </p>
                </div>
                <div class="list-actions">
                    <?php if ($rows): ?>
                        <a class="secondary-btn" href="registrations.php?action=csv">Download CSV</a>
                    <?php endif; ?>
                    <a class="link-btn" href="registrations.php?action=logout">Log out</a>
                </div>
            </div>

            <?php if ($dbError): ?>
                <p class="message error"><?= h($dbError) ?></p>
            <?php elseif (!$rows): ?>
                <p class="empty-state">No registrations yet.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="registrants">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Date of birth</th>
                                <th>Gender</th>
                                <th>Course</th>
                                <th>Address</th>
                                <th>Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td class="num"><?= h($r['id']) ?></td>
                                <td class="strong"><?= h($r['full_name']) ?></td>
                                <td><?= h($r['email']) ?></td>
                                <td class="num"><?= h($r['phone']) ?></td>
                                <td class="num"><?= h(date('d M Y', strtotime((string)$r['dob']))) ?></td>
                                <td><?= h($r['gender']) ?></td>
                                <td class="course"><?= h($r['course']) ?></td>
                                <td class="address"><?= h($r['address']) ?></td>
                                <td class="num nowrap"><?= h(formatDateTime($r['registered_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

<?php endif; ?>
        </section>

        <footer>
            <a href="./">← Back to registration form</a>
        </footer>

    </main>

</body>
</html>
