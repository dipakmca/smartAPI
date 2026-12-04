<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=utf-8");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once "../configuration/dbConnection.php";
require_once "auth.php";

$config = parse_ini_file(__DIR__ . '/../configuration/config.properties');
//print_r($config);
//echo $config[(string)$userid] ?? null;
$userId = 1003;
$token=$config[(string)$userId] ?? null;
    if (!verifyToken($conn, $userId, $token)) {
        echo json_encode([
            "status" => false,
            "message" => "Invalid or expired bearer token"
        ]);
        exit;
    }
 else {// Fetch all student registration records
$sql = "SELECT * FROM student_registration ORDER BY 1 DESC";

$result = $conn->query($sql);

if ($result) {

    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode([
        "success" => true,
        "total_records" => count($students),
        "data" => $students
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);
}


 $conn->close();       
}
    

    
?>