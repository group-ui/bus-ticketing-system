<?php
header("Content-Type: application/json");
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed. Use POST."]);
    exit;
}

$rawInput = file_get_contents("php://input");
$contentType = $_SERVER["CONTENT_TYPE"] ?? "";
$input = [];

if (stripos($contentType, "application/json") !== false) {
    $input = json_decode($rawInput, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($input)) {
        http_response_code(400);
        echo json_encode(["error" => "Request body contains invalid JSON."]);
        exit;
    }
} else {
    $input = $_POST;
}

$busId = isset($input["busId"]) ? (int)$input["busId"] : 0;
$seatNumber = isset($input["seatNumber"]) ? (int)$input["seatNumber"] : 0;
$passengerName = isset($input["passengerName"]) ? trim($input["passengerName"]) : "";
$passengerPhone = isset($input["passengerPhone"]) ? trim($input["passengerPhone"]) : "";

if ($busId <= 0 || $seatNumber <= 0 || $passengerName === "" || $passengerPhone === "") {
    http_response_code(400);
    echo json_encode(["error" => "busId, seatNumber, passengerName, and passengerPhone are required."]);
    exit;
}

try {
    $pdo->beginTransaction();

    $busStmt = $pdo->prepare("SELECT id, route, fare FROM buses WHERE id = :id");
    $busStmt->execute([":id" => $busId]);
    $bus = $busStmt->fetch();

    if (!$bus) {
        $pdo->rollBack();
        http_response_code(404);
        echo json_encode(["error" => "Bus not found."]);
        exit;
    }

    $checkStmt = $pdo->prepare("SELECT id FROM bookings WHERE bus_id = :bus_id AND seat_number = :seat_number");
    $checkStmt->execute([
        ":bus_id" => $busId,
        ":seat_number" => $seatNumber
    ]);

    if ($checkStmt->fetch()) {
        $pdo->rollBack();
        http_response_code(409);
        echo json_encode(["error" => "Seat $seatNumber is already booked."]);
        exit;
    }

    $ticketCode = "SHG-" . random_int(100000, 999999);

    $insertStmt = $pdo->prepare("
        INSERT INTO bookings (bus_id, seat_number, passenger_name, passenger_phone, ticket_code)
        VALUES (:bus_id, :seat_number, :passenger_name, :passenger_phone, :ticket_code)
    ");
    $insertStmt->execute([
        ":bus_id" => $busId,
        ":seat_number" => $seatNumber,
        ":passenger_name" => $passengerName,
        ":passenger_phone" => $passengerPhone,
        ":ticket_code" => $ticketCode
    ]);

    $pdo->commit();

    echo json_encode([
        "success" => true,
        "ticketCode" => $ticketCode,
        "booking" => [
            "busId" => $busId,
            "route" => $bus["route"],
            "seatNumber" => $seatNumber,
            "passengerName" => $passengerName,
            "passengerPhone" => $passengerPhone,
            "fare" => (int)$bus["fare"]
        ]
    ]);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($e->getCode() === "23000") {
        http_response_code(409);
        echo json_encode(["error" => "Seat $seatNumber is already booked."]);
    } else {
        http_response_code(500);
       echo json_encode(["error" => "Booking failed. Please try again."]);
    }
}



?>