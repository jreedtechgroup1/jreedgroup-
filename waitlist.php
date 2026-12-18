<?php
// JReed Tech Group waiting-list handler. Requires PHP 7.4+.
// Entries are stored in a private CSV file in the _private directory.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
function back($status) { header('Location: index.html?waitlist=' . $status . '#waitlist', true, 303); exit; }
// Basic bot trap.
if (!empty($_POST['website'])) { back('success'); }
$name = trim((string)($_POST['name'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$phone = trim((string)($_POST['phone'] ?? ''));
$business = trim((string)($_POST['business'] ?? ''));
$interest = trim((string)($_POST['interest'] ?? ''));
$consent = (string)($_POST['consent'] ?? '');
$allowed = ['HustleGuard early access','JReed business management solutions','Business partnership','Investment opportunities','Company news and updates'];
if ($name === '' || strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen($phone) > 30 || strlen($business) > 120 || !in_array($interest, $allowed, true) || $consent !== 'yes') { back('error'); }
$privateDir = __DIR__ . '/_private';
if (!is_dir($privateDir) && !mkdir($privateDir, 0750, true)) { back('error'); }
$csv = $privateDir . '/waiting-list.csv';
$fp = fopen($csv, 'c+');
if (!$fp) { back('error'); }
if (!flock($fp, LOCK_EX)) { fclose($fp); back('error'); }
$existing = [];
rewind($fp);
while (($row = fgetcsv($fp)) !== false) { if (isset($row[1])) $existing[] = strtolower($row[1]); }
if (in_array($email, $existing, true)) { flock($fp, LOCK_UN); fclose($fp); back('duplicate'); }
if (filesize($csv) === 0) { fputcsv($fp, ['submitted_at_utc','email','full_name','phone','business_name','interest','consent']); }
fseek($fp, 0, SEEK_END);
fputcsv($fp, [gmdate('c'), $email, $name, $phone, $business, $interest, 'yes']);
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);
back('success');
?>
