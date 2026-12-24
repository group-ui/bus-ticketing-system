<?php
require_once __DIR__ . "/db.php";

$origin = isset($_GET["origin"]) ? trim($_GET["origin"]) : "";
$destination = isset($_GET["destination"]) ? trim($_GET["destination"]) : "";

$sql = "SELECT id, route, origin, destination, departure_time, fare FROM buses WHERE 1=1";
$params = [];

if ($origin !== "") {
    $sql .= " AND origin = :origin";
    $params[":origin"] = $origin;
}

if ($destination !== "") {
    $sql .= " AND destination = :destination";
    $params[":destination"] = $destination;
}

$sql .= " ORDER BY id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$buses = $stmt->fetchAll();

echo json_encode(["buses" => $buses]);



?>