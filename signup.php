<?php
header('Content-Type: application/json');

$host     = 'localhost';
$dbname   = 'olddream';
$username = 'root';
$password = '';

try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$username    = trim($data['username'] ?? '');
$email       = trim($data['email'] ?? '');
$password    = $data['password'] ?? '';
$confirm     = $data['confirm'] ?? '';

// Validation
if (!$username || !$email || !$password || !$confirm) {
  echo json_encode(['success' => false, 'message' => 'All fields are required.']);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
  exit;
}

if (strlen($password) < 8) {
  echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters.']);
  exit;
}

if ($password !== $confirm) {
  echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
  exit;
}

// Check if username already exists
$stmt = $pdo->prepare("SELECT userID FROM Users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
  echo json_encode(['success' => false, 'message' => 'Username already taken.']);
  exit;
}

// Check if email already exists
$stmt = $pdo->prepare("SELECT userID FROM Users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
  echo json_encode(['success' => false, 'message' => 'Email already registered.']);
  exit;
}

// Hash password and insert
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO Users (username, email, password) VALUES (?, ?, ?)");
$stmt->execute([$username, $email, $hashedPassword]);

echo json_encode(['success' => true, 'message' => "Welcome to The Old Dream, $username. Your hunt begins."]);