<?php
// report.php - accept report and save to DB with PDO prepared statements
$dsn = 'mysql:host=localhost;dbname=police_reports;charset=utf8mb4';
$dbuser = 'root';
$dbpass = '';

try {
    $pdo = new PDO($dsn, $dbuser, $dbpass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    die('DB connection error: ' . htmlspecialchars($e->getMessage()));
}

// Basic server-side validation
$location = trim($_POST['location'] ?? '');
$incident_type = trim($_POST['incident_type'] ?? '');
$description = trim($_POST['description'] ?? '');
$privacy = $_POST['privacy'] ?? 'public';
$reporter_name = trim($_POST['reporter_name'] ?? '');
$contact = trim($_POST['contact'] ?? '');

if(!$location || !$incident_type || !$description){
    die('Missing required fields.');
}

// create a case id like C-YYYY-XXXX
$year = date('Y');
$rand = str_pad(mt_rand(1,9999),4,'0',STR_PAD_LEFT);
$case_id = 'C-' . $year . '-' . $rand;

$stmt = $pdo->prepare('INSERT INTO cases (case_id, reporter_name, contact, location, incident_type, description, privacy, status) VALUES (?,?,?,?,?,?,?,?)');
$stmt->execute([$case_id, $reporter_name, $contact, $location, $incident_type, $description, $privacy, 'Open']);

// Redirect to a simple confirmation page
header('Location: confirm.php?case_id=' . urlencode($case_id));
exit;
?>
