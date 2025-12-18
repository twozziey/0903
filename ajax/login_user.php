<?php
session_start();
include("../settings/connect_datebase.php");

$login = $_POST['login'];
$password = $_POST['password'];

// Ищем пользователя по логину
$query_user = $mysqli->prepare("SELECT `id`, `password` FROM `users` WHERE `login` = ?");
$query_user->bind_param("s", $login);
$query_user->execute();
$result = $query_user->get_result();

$id = -1;
$user_password = null;

while ($user_read = $result->fetch_assoc()) {
    $id = $user_read['id'];
    $user_password = $user_read['password'];
}

// Проверяем пароль
if ($id != -1 && password_verify($password, $user_password)) {
    $_SESSION['user'] = $id;

    // Логирование и работа с сессией
    $ip = $_SERVER["REMOTE_ADDR"];
    $date_start = date("Y-m-d H:i:s");

    $sql = "INSERT INTO `session`(`id_user`, `ip`, `date_start`, `date_now`) VALUES (?, ?, ?, ?)";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("isss", $id, $ip, $date_start, $date_start);
    $stmt->execute();

    $sql = "SELECT `id` FROM `session` WHERE `date_start` = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $date_start);
    $stmt->execute();
    $read = $stmt->get_result()->fetch_assoc();
    $_SESSION['idSession'] = $read["id"];

    $sql = "INSERT INTO `logs`(`ip`, `id_user`, `date`, `time_online`, `event`) VALUES (?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($sql);
    $event = "Пользователь {$login} авторизовался.";
    $stmt->bind_param("sisss", $ip, $id, $date_start, "00:00:00", $event);
    $stmt->execute();

    echo md5(md5($id));
} else {
    // Возвращаем сообщение об ошибке
    echo "error";
}
?>
