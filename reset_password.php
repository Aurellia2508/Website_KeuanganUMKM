
<?php
require_once 'config/database.php';

$username = 'admin';
$passwordBaru = 'password123';

// Buat hash password otomatis
$hash = password_hash($passwordBaru, PASSWORD_BCRYPT);

// Perbarui password admin
$stmt = $pdo->prepare(
    "UPDATE users SET password = ? WHERE username = ?"
);

$stmt->execute([$hash, $username]);

if ($stmt->rowCount() > 0) {
    echo "Password berhasil diperbarui!";
} else {
    echo "Admin tidak ditemukan atau password sudah sama.";
}

echo "<br>Username: admin";
echo "<br>Password baru: password123";
?>
