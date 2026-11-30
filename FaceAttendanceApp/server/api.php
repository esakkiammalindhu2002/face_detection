<?php
// Upload this file next to index.html (for example public_html/face/api.php)
header('Content-Type: application/json');

// Allow the Android app to call this file (needed because the app is not on your domain)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

// 1. Connect to the database (copy these 3 values from hPanel > Databases)
$db = new mysqli('localhost', 'u916859548_iot_project26', 'Edot@2586885', 'u916859548_iot_project26');

// 2. Read what the page sent
$data = json_decode(file_get_contents('php://input'), true);
$action = $_GET['action'] ?? '';

// 3. Small helper: send an answer back and stop
function reply($ok, $msg, $extra = []) {
  echo json_encode(array_merge(['ok' => $ok, 'msg' => $msg], $extra));
  exit;
}

// 4. Compare two faces: a small number means "same person"
function faceDistance($a, $b) {
  $sum = 0;
  for ($i = 0; $i < 128; $i++) {
    $diff = $a[$i] - $b[$i];
    $sum += $diff * $diff;
  }
  return sqrt($sum);
}

// ---------- REGISTER ----------
if ($action == 'register') {
  $name = $data['username'];
  $code = $data['userId'];
  $face = json_encode($data['face']);          // 128 numbers saved as text
  $st = $db->prepare('INSERT INTO userss (username, user_code, face_vector) VALUES (?, ?, ?)');
  $st->bind_param('sss', $name, $code, $face);
  if ($st->execute()) reply(true, 'Registered successfully');
  reply(false, 'Username or ID already used');
}

// ---------- LOGIN ----------
if ($action == 'login') {
  $st = $db->prepare('SELECT id, username FROM userss WHERE username = ? AND user_code = ?');
  $st->bind_param('ss', $data['username'], $data['userId']);
  $st->execute();
  $user = $st->get_result()->fetch_assoc();
  if ($user) reply(true, 'Login successful', ['user' => $user]);
  reply(false, 'Wrong username or ID');
}

// ---------- ATTENDANCE ----------
if ($action == 'attendance') {
  $id = (int)$data['id'];
  $st = $db->prepare('SELECT face_vector FROM userss WHERE id = ?');
  $st->bind_param('i', $id);
  $st->execute();
  $row = $st->get_result()->fetch_assoc();
  if (!$row) reply(false, 'User not found');

  $saved = json_decode($row['face_vector'], true);
  if (faceDistance($saved, $data['face']) > 0.5) reply(false, 'Face does not match');

  // one attendance per person per day
  $st = $db->prepare('INSERT IGNORE INTO face_attendance (user_id, att_date) VALUES (?, CURDATE())');
  $st->bind_param('i', $id);
  $st->execute();
  if ($st->affected_rows == 0) reply(true, 'Attendance already registered today');
  reply(true, 'Attendance registered');
}

reply(false, 'Unknown action');
