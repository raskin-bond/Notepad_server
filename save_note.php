<?php
// Database config
$host = "127.0.0.1";
$port = "3306";
$dbname = "testdb";
$username = "admin";
$password = "RaSk#5170";

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: notes.html");
    exit;
}

$title   = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($content === '') {
    header("Location: notes.html?error=empty");
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ]
    );

    $stmt = $pdo->prepare(
        "INSERT INTO notes (title, content, ip_address)
         VALUES (:title, :content, :ip)"
    );

    $stmt->execute([
        ':title'   => $title,
        ':content' => $content,
        ':ip'      => $_SERVER['REMOTE_ADDR']
    ]);

    // Redirect back after save
    header("Location: view_notes.php");
    exit;

} catch (PDOException $e) {
    error_log("Notes error: " . $e->getMessage());
    echo "Database error";
}
?>
