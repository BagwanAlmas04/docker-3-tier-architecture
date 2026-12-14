<?php
$dbHost = getenv('DB_HOST') ?: 'db';
$dbName = getenv('DB_NAME') ?: 'myappdb';
$dbUser = getenv('DB_USER') ?: 'myappuser';
$dbPass = getenv('DB_PASS') ?: 'myapppassword';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

if ($mysqli->connect_errno) {
    die("Database connection failed");
}

$result = $mysqli->query("SELECT id, name, message FROM greetings ORDER BY id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html>
<head>
    <title>MyApp 3 Tier</title>
</head>
<body>
    <h1>Greetings from the Database</h1>

    <?php while ($row = $result->fetch_assoc()): ?>
        <p>
            <?php echo htmlspecialchars($row['name']); ?> -
            <?php echo htmlspecialchars($row['message']); ?>
        </p>
    <?php endwhile; ?>

</body>
</html>
