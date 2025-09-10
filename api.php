<?php
header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set("display_errors", 1);

$token = "ba67df6a-a17c-476f-8e95-bcdb75ed3958";
$apiBase = "https://crm.belmar.pro/api/v1/";

$action = $_GET['action'] ?? null;

if ($action === "addlead") {
    $input = json_decode(file_get_contents("php://input"), true);

    $data = [
        "firstName"   => $input["firstName"] ?? "",
        "lastName"    => $input["lastName"] ?? "",
        "phone"       => $input["phone"] ?? "",
        "email"       => $input["email"] ?? "",
        "box_id"      => 28,
        "offer_id"    => 5,
        "countryCode" => "GB",
        "language"    => "en",
        "password"    => "qwerty12",
        "ip"          => $_SERVER['REMOTE_ADDR'],
        "landingUrl"  => $_SERVER['HTTP_HOST'],
    ];

    echo callApi("addlead", $data, $token, $apiBase);
    exit;
}

if ($action === "getstatuses") {
    $input = json_decode(file_get_contents("php://input"), true);

    $data = [
        "date_from" => $input["date_from"] ?? date("Y-m-d 00:00:00", strtotime("-30 days")),
        "date_to"   => $input["date_to"] ?? date("Y-m-d 23:59:59"),
        "page"      => 0,
        "limit"     => 100
    ];

    echo callApi("getstatuses", $data, $token, $apiBase);
    exit;
}

echo json_encode(["status" => false, "error" => "Unknown action"]);

function callApi($endpoint, $data, $token, $apiBase){
    $ch = curl_init($apiBase . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "token: $token"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $result = curl_exec($ch);

    if ($result === false) {
        $error = curl_error($ch);
        curl_close($ch);
        return json_encode([
            "status" => false,
            "error" => "cURL error: $error",
            "debug" => [
                "endpoint" => $endpoint,
                "data" => $data
            ]
        ]);
    }

    curl_close($ch);
    return $result;
}
