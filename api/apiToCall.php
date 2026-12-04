<?php

$url = "http://localhost/allApi/studentRelated/api/studentRegistration.php";

$token = "bc6b7e54763f3bfe1afffebb96aea1ba8f6bc4b3fcaf8c1fabf42d2bbd674db7";

<<<<<<< OURS
// 3. Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "status" => false,
        "message" => "Only POST method is allowed"
    ]);
    exit();
}

// 4. Read JSON data from Angular
$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Invalid JSON data"
    ]);
    exit();
}

// 5. Get parameters
$studentName = trim($input['studentName'] ?? '');
$emailId     = trim($input['email'] ?? '');
$password    = $input['password'] ?? '';
$mobileNo    = trim($input['mobile'] ?? '');

// 6. Validate fields
if (
    $studentName === '' ||
    $emailId === '' ||
    $password === '' ||
    $mobileNo === ''
) {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "All fields are required"
    ]);
    exit();
}

// 7. API configuration
$url = "http://localhost/smartAPI/api/studentRegistration.php";

$config = parse_ini_file(__DIR__ . '/../configuration/config.properties');
//print_r($config);
$userid = 1003;

// 8. Prepare JSON data
=======
>>>>>>> THEIRS
$data = [
    "userId" => 1003,
    "studentName" => "Rahul Kumar",
     "emailId" => "santa@gmail.com",
     "password" => "suravei",
     "mobileNo" => "9692833923",
];

$jsonData = json_encode($data);

$options = [
    "http" => [
        "method"  => "POST",
        "header"  => 
            "Authorization: Bearer " . $token . "\r\n" .
            "Content-Type: application/json\r\n" .
            "Content-Length: " . strlen($jsonData) . "\r\n",
        "content" => $jsonData,
        "ignore_errors" => true,
        "timeout" => 30
    ]
];

$context = stream_context_create($options);

$response = file_get_contents($url, false, $context);

if ($response === false) {

    echo json_encode([
        "status" => false,
        "message" => "Unable to connect to API"
    ]);

    exit;
}

// API response
echo $response;