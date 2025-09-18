<?php
require __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$mysqli = get_db();

$client_id = isset($_POST['client_id']) ? (int)$_POST['client_id'] : 0;
$proposal_id = isset($_POST['proposal_id']) ? (int)$_POST['proposal_id'] : 0;
$amount = isset($_POST['amount']) ? (float)$_POST['amount'] : 0.0;
$message = isset($_POST['message']) ? trim((string)$_POST['message']) : '';

// Basic validation
$errors = [];
if ($client_id <= 0) { $errors[] = 'Please select a client.'; }
if ($proposal_id <= 0) { $errors[] = 'Please select a proposal.'; }
if ($amount <= 0) { $errors[] = 'Please enter a valid offer amount greater than 0.'; }

// Validate that client and proposal exist
if ($client_id > 0) {
    $res = $mysqli->query('SELECT id FROM clients WHERE id = ' . (int)$client_id . ' LIMIT 1');
    if (!$res || $res->num_rows === 0) { $errors[] = 'Selected client does not exist.'; }
}
if ($proposal_id > 0) {
    $res = $mysqli->query('SELECT id FROM proposals WHERE id = ' . (int)$proposal_id . ' LIMIT 1');
    if (!$res || $res->num_rows === 0) { $errors[] = 'Selected proposal does not exist.'; }
}

if (!empty($errors)) {
    $msg = urlencode(implode(' ', $errors));
    header("Location: index.php?status=error&msg=$msg");
    exit;
}

// Enforce one-offer-per-client-per-proposal
// 1) Pre-check for existing offer
$checkSql = sprintf(
    "SELECT id FROM offers WHERE proposal_id=%d AND client_id=%d LIMIT 1",
    $proposal_id,
    $client_id
);
$exists = $mysqli->query($checkSql);
if ($exists && $exists->num_rows > 0) {
    $msg = urlencode('You have already submitted an offer for this proposal. Each client may submit only once per proposal.');
    header("Location: index.php?status=error&msg=$msg");
    exit;
}

// 2) Attempt insert with unique constraint fallback
$stmt = $mysqli->prepare('INSERT INTO offers (proposal_id, client_id, amount, message) VALUES (?, ?, ?, ?)');
if (!$stmt) {
    $msg = urlencode('Internal server error: failed to prepare statement.');
    header("Location: index.php?status=error&msg=$msg");
    exit;
}
$stmt->bind_param('iids', $proposal_id, $client_id, $amount, $message);

if (!$stmt->execute()) {
    // Duplicate key error code 1062 handled here as a safety net
    if ($stmt->errno === 1062) {
        $msg = urlencode('You have already submitted an offer for this proposal. Each client may submit only once per proposal.');
        header("Location: index.php?status=error&msg=$msg");
        exit;
    }
    $msg = urlencode('Failed to submit offer. Please try again later.');
    header("Location: index.php?status=error&msg=$msg");
    exit;
}

$msg = urlencode('Offer submitted successfully.');
header("Location: index.php?status=success&msg=$msg");
exit;
