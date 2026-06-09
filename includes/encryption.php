<?php
// Hashing
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verifying
function verifyPassword($password, $hashedPassword) {
    return password_verify($password, $hashedPassword);
}
?>

