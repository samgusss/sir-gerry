<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Decrypt Message</title>
</head>
<body>
    <h2>Decrypt Message</h2>
    <form method="POST">
        <textarea name="message" placeholder="Enter encrypted message..."></textarea><br><br>
        <input type="submit" value="Decrypt">
    </form>
    <br>
    <a href="index.php">Back to Dashboard</a>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = strtolower($_POST['message']);
    $decrypted = "";

    // Get keys from database
    $result = $conn->query("SELECT * FROM encryption_keys");
    $reverseKeys = [];
    while ($row = $result->fetch_assoc()) {
        $reverseKeys[$row['encrypted_char']] = $row['original_char'];
    }

    // Decrypt letter by letter
    for ($i = 0; $i < strlen($message); $i++) {
        $char = $message[$i];
        $decrypted .= $reverseKeys[$char] ?? $char;
    }

    echo "<h3>Decrypted Message:</h3>";
    echo "<textarea readonly>$decrypted</textarea>";
}
?>
</body>
</html>
