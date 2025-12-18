<?php
session_start();
include("../settings/connect_datebase.php");

function validatePassword($password) {
    if (strlen($password) <= 8) {
        return "Пароль должен содержать более 8 символов.";
    }
    if (!preg_match('/[a-zA-Z]/', $password)) {
        return "Пароль должен содержать латинские буквы.";
    }
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
        return "Пароль должен содержать хотя бы один символ.";
    }
    if (!preg_match('/[0-9]/', $password)) {
        return "Пароль должен содержать хотя бы одну цифру.";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return "Пароль должен содержать хотя бы одну заглавную букву.";
    }
    return null;
}

$login = $_POST['login'];
$password = $_POST['password'];

$passwordError = validatePassword($password);
if ($passwordError) {
    echo json_encode(["error" => $passwordError]);
    exit;
}

// Проверяем, существует ли пользователь с таким логином
$query = $mysqli->prepare("SELECT `id` FROM `users` WHERE `login` = ?");
$query->bind_param("s", $login);
$query->execute();
$result = $query->get_result();

if ($result->num_rows > 0) {
    echo -1; // Пользователь уже существует
    exit;
}

// Хэшируем пароль
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Сохраняем пользователя с хэшированным паролем
$stmt = $mysqli->prepare("INSERT INTO `users` (`login`, `password`, `roll`) VALUES (?, ?, 0)");
$stmt->bind_param("ss", $login, $hashedPassword);
$stmt->execute();

echo $mysqli->insert_id;
?>
