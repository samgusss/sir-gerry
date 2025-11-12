<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Manage Keys</title>
</head>
<body>
    <h2>Change Encryption Keys</h2>

    <form method="POST">
        <table>
            <tr><th>Original</th><th>Encrypted</th></tr>
            <?php
            $result = $conn->query("SELECT * FROM encryption_keys ORDER BY original_char ASC");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['original_char']}</td>
                    <td><input type='text' name='key_{$row['id']}' value='{$row['encrypted_char']}' maxlength='1'></td>
                </tr>";
            }
            ?>
        </table>
        <input type="submit" value="Save Changes">
    </form>
    <br>
    <a href="index.php">Back to Dashboard</a>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect all new values
    $newValues = [];
    $result = $conn->query("SELECT id FROM encryption_keys ORDER BY original_char ASC");
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $newValues[$id] = strtolower(trim($_POST["key_$id"]));
    }

    // Check for duplicates (excluding blanks)
    $filtered = array_filter($newValues); // remove empty
    $duplicates = array_diff_assoc($filtered, array_unique($filtered));

    if (!empty($duplicates)) {
        echo "<p class='error'>❌ Duplicate values found! Each encrypted key must be unique.</p>";
    } else {
        // Update keys in the database
        foreach ($newValues as $id => $newValue) {
            if ($newValue != '') {
                $conn->query("UPDATE encryption_keys SET encrypted_char='$newValue' WHERE id=$id");
            }
        }
        echo "<p class='success'>✅ Keys updated successfully!</p>";
    }
}
?>
</body>
</html>
