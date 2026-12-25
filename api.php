<?php

require_once __DIR__ . '/vendor/autoload.php';

// Load local environment variables if .env.local exists
if (is_file(__DIR__ . '/.env.local')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__, '.env.local');
    $dotenv->safeLoad();
}

// Read database configuration
// Supports both local .env.local and Docker environment variables
$host = $_ENV['DB_HOST'] ?? (getenv('DB_HOST') ?: null);
$dbname = $_ENV['DB_NAME'] ?? (getenv('DB_NAME') ?: null);
$username = $_ENV['DB_USER'] ?? (getenv('DB_USER') ?: null);
$password = $_ENV['DB_PASS'] ?? (getenv('DB_PASS') !== false ? getenv('DB_PASS') : null);
$port = $_ENV['DB_PORT'] ?? (getenv('DB_PORT') ?: '3306');

header('Content-Type: application/json; charset=utf-8');

try {

    // Check required database configuration
    if (
        !$host ||
        !$dbname ||
        !$username ||
        $password === null
    ) {
        throw new RuntimeException('Missing database environment variables');
    }

    // Connect to MySQL
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get search query
    $q = trim($_GET['q'] ?? '');

    // Validate query length
    if (strlen($q) > 100) {
        http_response_code(400);

        echo json_encode([
            'error' => 'Query too long'
        ]);

        exit;
    }

    // Prepare SQL query
    $sql = "SELECT word, synonym
            FROM wordnet_pairs";

    if ($q !== '') {
        $sql .= " WHERE LOWER(word) = LOWER(:word)";
    }

    $sql .= " ORDER BY synonym";

    $stmt = $pdo->prepare($sql);

    // Execute query
    if ($q !== '') {
        $stmt->execute([
            'word' => $q
        ]);
    } else {
        $stmt->execute();
    }

    // Fetch results
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $items = [];

    foreach ($rows as $row) {
        $items[] = [
            'name' => $row['synonym'],
            'note' => 'Synonym'
        ];
    }

    // Return JSON response
    echo json_encode([
        'count' => count($items),
        'items' => $items
    ]);

} catch (Throwable $e) {

    // Log actual error for debugging
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Database connection failed'
    ]);
}

?>