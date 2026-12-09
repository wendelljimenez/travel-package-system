<?php
$host     = 'localhost';
$dbName   = 'jimenez2450362';
$username = 'jimenez2450362';
$password = 'jimenez2450362';

$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        $pdoOptions
    );
} catch (PDOException $e) {
    try {
        $pdo = new PDO(
            "mysql:host=127.0.0.1;dbname=$dbName;charset=utf8mb4",
            $username,
            $password,
            $pdoOptions
        );
    } catch (PDOException $inner) {
        exit('Database connection failed. Check jimenez2450362 credentials in config.php.');
    }
}

// CREATE TABLE ONLY (No CREATE DATABASE / USE to avoid #1044 Access Denied)
$pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    available_seats INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

$rowCount = (int)$pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
if ($rowCount === 0) {
    $pdo->exec(<<<'SQL'
INSERT INTO packages (package_name, category, price, available_seats) VALUES
('Weekend City Tour', 'Local Tour', 750.50, 20),
('Samal Island Hopping', 'Beach & Marine', 1499.00, 15),
('Bukidnon Highland Escape', 'Mountain Adventure', 2850.75, 12);
SQL);
}
