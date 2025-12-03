<?php
// api/get_service_details.php
header('Content-Type: application/json; charset=utf-8');
include '../config.php';

$slug = $_GET['slug'] ?? '';
if ($slug === '') {
    http_response_code(400);
    echo json_encode(['error'=>'slug required']);
    exit;
}

$sql = "SELECT id, service_name, short_description, description, image FROM services WHERE slug = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $slug);
$stmt->execute();
$res = $stmt->get_result();
$service = $res->fetch_assoc();
if (!$service) {
    http_response_code(404);
    echo json_encode(['error'=>'service not found']);
    exit;
}

$service_id = (int)$service['id'];

// features
$sqlF = "SELECT id, title, description, icon, position FROM service_features WHERE service_id=? ORDER BY position, id";
$stmtF = $conn->prepare($sqlF);
$stmtF->bind_param('i',$service_id);
$stmtF->execute();
$features = $stmtF->get_result()->fetch_all(MYSQLI_ASSOC);

// process steps
$sqlP = "SELECT id, step_order, title, description FROM service_process_steps WHERE service_id=? ORDER BY step_order";
$stmtP = $conn->prepare($sqlP);
$stmtP->bind_param('i',$service_id);
$stmtP->execute();
$process = $stmtP->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
  'service' => $service,
  'features' => $features,
  'process' => $process
], JSON_UNESCAPED_UNICODE);
