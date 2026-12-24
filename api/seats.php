<?php
require_once __DIR__ . "/db.php";

$busId = isset($_GET["busId"]) ? (int)$_GET["busId"] : 0;

if ($busId <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid or missing busId"]);
    exit;
}

$busStmt = $pdo->prepare("SELECT id, route, origin, destination, departure_time, fare FROM buses WHERE id = :id");
$busStmt->execute([":id" => $busId]);
$bus = $busStmt->fetch();

if (!$bus) {
    http_response_code(404);
    echo json_encode(["error" => "Bus not found"]);
    exit;
}

$seatStmt = $pdo->prepare("SELECT seat_number FROM bookings WHERE bus_id = :bus_id ORDER BY seat_number ASC");
$seatStmt->execute([":bus_id" => $busId]);
$bookedSeats = array_map("intval", array_column($seatStmt->fetchAll(), "seat_number"));

echo json_encode([
    "bus" => $bus,
    "bookedSeats" => $bookedSeats
]);



?>