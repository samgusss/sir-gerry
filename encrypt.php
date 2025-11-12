<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Encrypt Message</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Encrypt Message</h2>
    <form method="POST">
        <textarea name="message" placeholder="Enter message..."></textarea><br><br>
        <input type="submit" value="Encrypt">
    </form>
    <br>
    <a href="index.php">Back to Dashboard</a>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = strtolower($_POST['message']);
    $encrypted = "";

    // Get keys from database
    $result = $conn->query("SELECT * FROM encryption_keys");
    $keys = [];
    while ($row = $result->fetch_assoc()) {
        $keys[$row['original_char']] = $row['encrypted_char'];
    }

    // Encrypt letter by letter
    for ($i = 0; $i < strlen($message); $i++) {
        $char = $message[$i];
        $encrypted .= $keys[$char] ?? $char; // if no key, keep the same
    }

    echo "<h3>Encrypted Message:</h3>";
    echo "<textarea readonly>$encrypted</textarea>";
}
?>
</body>
</html>
