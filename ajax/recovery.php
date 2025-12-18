<?php
	session_start();
	include("../settings/connect_datebase.php");
	
	$login = $_POST['login'];
	
	// ищем пользователя
	$query_user = $mysqli->query("SELECT * FROM `users` WHERE `login`='".$login."';");
	
	$id = -1;
	if($user_read = $query_user->fetch_row()) {
		// создаём новый пароль
		$id = $user_read[0];
	}
	
	function PasswordGeneration() {
		// создаём пароль
		$chars="qazxswedcvfrtgbnhyujmkiolp1234567890QAZXSWEDCVFRTGBNHYUJMKIOLP"; // матрица
		$max=10; // количество
		$size=StrLen($chars)-1; // Определяем количество символов в $chars
		$password="";
		
		while($max--) {
			$password.=$chars[rand(0,$size)];
		}
		
		return $password;
	}
	
	if($id != 0) {
		//обновляем пароль
		$password = PasswordGeneration();;
		// проверяем не используется ли пароль 
		$query_password = $mysqli->query("SELECT * FROM `users` WHERE `password`= '".md5($password)."';");
		while($password_read = $query_password->fetch_row()) {
			// создаём новый пароль
			$password = PasswordGeneration();
		}
		// обновляем пароль
		$mysqli->query("UPDATE `users` SET `password`='".md5($password)."' WHERE `login` = '".$login."'");
		// отсылаем на почту
		//mail($login, 'Безопасность web-приложений КГАПОУ "Авиатехникум"', "Ваш пароль был только что изменён. Новый пароль: ".$password);

		$ip = $_SERVER["REMOTE_ADDR"];
		$date_start = date("Y-m-d- H:i:s");

		$sql  = "INSERT INTO `session`(`id_user`, `ip`, `date_start`, `date_now`) VALUES ({$id},'{$ip}','{$date_start}','{$date_start}')";
		$mysqli->query($sql);

		$sql = "SELECT `id` FROM `session` WHERE `date_start` = '{$date_start}'";
		$read = $mysqli->query($sql);
		$read = $read->fetch_assoc();
		$_SESSION['idSession'] = $read["id"]; 



		$sql = "INSERT INTO `logs`(`ip`, `id_user`, `date`, `time_online`, `event`) VALUES ('{$ip}',{$id},'{$date_start}','00:00:00','Пользователь {$login} восстановил пароль.')";
		$mysqli->query($sql);
	}
	
	echo $id;
?>