<?php

require_once __DIR__ . '/vendor/autoload.php';

$host = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$username = getenv('DB_USER');
$password = getenv('DB_PASS');
$port = getenv('DB_PORT') ?: '3306';

header('Content-Type: application/json; charset=utf-8');

try {

    if (!$host || !$dbname || !$username || $password === false) {
        throw new RuntimeException('Missing database environment variables');
    }

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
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

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Database connection failed'
    ]);
}

?>