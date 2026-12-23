<?php

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '.env.local');
$dotenv->load();

$host = $_ENV['DB_HOST'];
$dbname = $_ENV['DB_NAME'];
$username = $_ENV['DB_USER'];
$password = $_ENV['DB_PASS'];

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = new PDO(
        "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $q = trim($_GET['q'] ?? '');

    if (strlen($q) > 100) {
        http_response_code(400);
        echo json_encode(['error' => 'Query too long']);
        exit;
    }

    $sql = "SELECT word, synonym
            FROM wordnet_pairs";

    if ($q !== '') {
        $sql .= " WHERE LOWER(word) = LOWER(:word)";
    }

    $sql .= " ORDER BY synonym";

    $stmt = $pdo->prepare($sql);

    if ($q !== '') {
        $stmt->execute(['word' => $q]);
    } else {
        $stmt->execute();
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $items = [];

    foreach ($rows as $row) {
        $items[] = [
            'name' => $row['synonym'],
            'note' => 'Synonym'
        ];
    }

    echo json_encode([
        'count' => count($items),
        'items' => $items
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Database connection failed'
    ]);
}

?>