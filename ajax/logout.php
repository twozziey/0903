<?php
	session_start();
	
	require_once("../settings/connect_datebase.php");
	

	$idUser = $_SESSION['user'];
	$idSession = $_SESSION['idSession'];

	$sql = "SELECT `session`.*, `users`.`login` FROM `session` `session` JOIN `users` `users` ON `users`.`id` = `session`.`id_user` WHERE `session`.`id` = {$idSession}";

	$res = $mysqli->query($sql);
	$read = $res->fetch_array();
	$time_start = strtotime($read['date_start']);
	$time_now = time();
	$ip = $read['ip'];
	$time_delta = gmdate("H:i:s", ($time_now - $time_start));
	$date = date("Y-m-d H:i:s");
	$login = $read['login'];

	$sql = "INSERT INTO `logs`(`ip`, `id_user`, `date`, `time_online`, `event`) VALUES ('{$ip}',{$idUser},'{$date}','{$time_delta}','Пользователь {$login} вышел.')";
	$mysqli->query($sql);


	session_destroy();
?>