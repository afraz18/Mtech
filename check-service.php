<?php
require 'config.php'; // must set $conn (mysqli)
header('Content-Type: text/plain; charset=utf-8');
if (!($conn instanceof mysqli)) { echo "DB not connected\n"; exit; }
$q = "SELECT id, slug, service_name FROM services ORDER BY created_at DESC LIMIT 100";
$res = $conn->query($q);
if (!$res) { echo "Query failed: ".$conn->error; exit; }
while($r = $res->fetch_assoc()){
  echo "[{$r['id']}] {$r['slug']} — {$r['service_name']}\n";
}
