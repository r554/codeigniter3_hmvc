<?php
$conn = new mysqli('localhost', 'root', '', 'admin_bro');
if ($conn->connect_error) {
    die('DB error: ' . $conn->connect_error);
}

$username = 'admin';
$password = md5('admin');
$nama = 'Administrator';
$email = 'admin@admin.com';
$grup_id = 1;
$status = 3;
$hidden = 1;

$check = $conn->prepare('SELECT id FROM admin WHERE username = ? LIMIT 1');
$check->bind_param('s', $username);
$check->execute();
$result = $check->get_result();

if ($row = $result->fetch_assoc()) {
    $stmt = $conn->prepare('UPDATE admin SET password = ?, status = ?, hidden = ?, grup_id = ? WHERE id = ?');
    $stmt->bind_param('siiii', $password, $status, $hidden, $grup_id, $row['id']);
    $stmt->execute();
    echo "OK — akun admin diaktifkan dan password direset. ID: " . $row['id'];
} else {
    $stmt = $conn->prepare('INSERT INTO admin (username, password, nama, email, grup_id, hidden, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssiii', $username, $password, $nama, $email, $grup_id, $hidden, $status);
    $stmt->execute();
    echo "OK — akun admin dibuat. ID: " . $conn->insert_id;
}

$conn->close();
