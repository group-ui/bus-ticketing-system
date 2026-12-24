<?php
/*
    Run this SQL once in phpMyAdmin:

    CREATE DATABASE shaggar_bus_db;
    USE shaggar_bus_db;
    CREATE TABLE buses (
            bus_no  INT PRIMARY KEY,
            route   VARCHAR(100) NOT NULL,
            driver  VARCHAR(100) NOT NULL,
            seats   INT NOT NULL
    );
*/

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
        $conn = new mysqli("localhost", "root", "", "shaggar_bus_db");
        $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        die("Could not connect to the database.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = $_POST["action"] ?? "";
        $no     = (int) ($_POST["bus_no"] ?? 0);
        $route  = trim($_POST["route"] ?? "");
        $driver = trim($_POST["driver"] ?? "");
        $seats  = (int) ($_POST["seats"] ?? 0);
        $valid  = $no > 0 && $route !== "" && $driver !== "" && $seats > 0;

        try {
                if ($action === "delete") {
                        $stmt = $conn->prepare("DELETE FROM buses WHERE bus_no = ?");
                        $stmt->bind_param("i", $no);
                        $stmt->execute();
                        $message = $stmt->affected_rows ? "Bus deleted." : "No bus has that number.";
                } elseif (!$valid) {
                        $message = "Fill in every field.";
                } elseif ($action === "add") {
                        $stmt = $conn->prepare("INSERT INTO buses (bus_no, route, driver, seats) VALUES (?, ?, ?, ?)");
                        $stmt->bind_param("issi", $no, $route, $driver, $seats);
                        $stmt->execute();
                        $message = "Bus added.";
                } elseif ($action === "update") {
                        $stmt = $conn->prepare("UPDATE buses SET route = ?, driver = ?, seats = ? WHERE bus_no = ?");
                        $stmt->bind_param("ssii", $route, $driver, $seats, $no);
                        $stmt->execute();
                        $message = $stmt->affected_rows ? "Bus updated." : "Nothing changed. Check the bus number.";
                }
        } catch (mysqli_sql_exception $e) {
                error_log($e->getMessage());
                $message = $e->getCode() === 1062 ? "That bus number already exists." : "The database could not save this.";
        }
}

$buses = $conn->query("SELECT * FROM buses ORDER BY bus_no")->fetch_all(MYSQLI_ASSOC);
$conn->close();

function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shaggar Bus management</title>
    <style>
        body  { font-family: system-ui, sans-serif; max-width: 40rem; margin: 2rem auto; padding: 0 1rem; }
        label { display: block; margin: .6rem 0; }
        input { display: block; width: 100%; padding: .4rem; box-sizing: border-box; }
        button { padding: .4rem 1rem; margin-right: .5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { border-bottom: 1px solid #ccc; padding: .4rem; text-align: left; }
    </style>
</head>
<body>
    <h1>Shaggar Bus management</h1>
    <p><strong><?= e($message) ?></strong></p>

    <form method="post">
        <label>Bus number <input type="number" name="bus_no" min="1" required></label>
        <label>Route (from and to) <input type="text" name="route" maxlength="100"></label>
        <label>Driver name <input type="text" name="driver" maxlength="100"></label>
        <label>Seats <input type="number" name="seats" min="1"></label>
        <button name="action" value="add">Add</button>
        <button name="action" value="update">Update</button>
        <button name="action" value="delete">Delete (number only)</button>
    </form>

    <table>
        <tr><th>Bus number</th><th>Route</th><th>Driver</th><th>Seats</th></tr>
        <?php foreach ($buses as $b): ?>
            <tr>
                <td><?= e($b["bus_no"]) ?></td>
                <td><?= e($b["route"]) ?></td>
                <td><?= e($b["driver"]) ?></td>
                <td><?= e($b["seats"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
