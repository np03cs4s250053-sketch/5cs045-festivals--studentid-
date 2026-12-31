
<?php
require "connect.php";

// Save the new festival when the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $festival_name = trim($_POST["festival_name"] ?? "");
    $days = (int) ($_POST["days"] ?? 0);
    $city_id = (int) ($_POST["city_id"] ?? 0);

    if ($festival_name !== "" && $days > 0 && $city_id > 0) {
        $stmt = $conn->prepare("INSERT INTO festivals (festival_name, days, city_id) SELECT ?, ?, city_id FROM exam_cities WHERE city_id = ?");
        $stmt->execute([$festival_name, $days, $city_id]);
    }

    header("Location: index.php");
    exit;
}

// Get all festivals with their city names
$sql = "SELECT f.festival_name, f.days, c.city_name
        FROM festivals f
        JOIN exam_cities c ON f.city_id = c.city_id";
$festivals = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Festival</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Festival</h1>

    <form method="post" action="index.php">
        <label>Festival name:
            <input type="text" name="festival_name" required>
        </label>
        <label>Days:
            <input type="number" name="days" min="1" required>
        </label>
        <label>City ID:
            <input type="number" name="city_id" min="1" required>
        </label>
        <button type="submit">Add Festival</button>
    </form>

    <table border="1">
        <tr>
            <th>Festival Name</th>
            <th>Days</th>
            <th>City Name</th>
        </tr>
        <?php foreach ($festivals as $festival): ?>
        <tr>
            <td><?= htmlspecialchars($festival["festival_name"]) ?></td>
            <td><?= htmlspecialchars($festival["days"]) ?></td>
            <td><?= htmlspecialchars($festival["city_name"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
