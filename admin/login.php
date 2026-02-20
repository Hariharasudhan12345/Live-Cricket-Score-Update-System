<?php
include 'core/init.php';

$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$username = $_POST['username'];
	$password = $_POST['password'];

	if (!empty($username) && !empty($password)) {
		$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
		$result = DB::getConnection()->selectFirstRow($sql);

		if ($result && $result['role'] !== null) {
			Session::set('id', $result["id"]);
			Session::set('name', $result['firstname']);
			Session::set('role', $result["role"]);
			header('Location: index.php');
			exit;
		} else {
			$errorMsg = "Username or Password is incorrect.";
		}
	} else {
		$errorMsg = "Username and Password cannot be empty.";
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Login</title>

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

	<!-- Inline CSS -->
	<style>
		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
			font-family: 'Poppins', sans-serif;
		}
		body {
			display: flex;
			height: 100vh;
			align-items: center;
			justify-content: center;
			background: #f3f4f6;
		}
		.login-container {
			display: flex;
			width: 800px;
			box-shadow: 0 10px 25px rgba(0,0,0,0.1);
			border-radius: 16px;
			overflow: hidden;
			background: #fff;
		}
		.form-section {
			width: 50%;
			padding: 40px 30px;
			background: #fff;
		}
		.form-section h2 {
			margin-bottom: 25px;
			color: #5e35b1;
			font-weight: 600;
			text-align: center;
		}
		.form-group {
			margin-bottom: 20px;
			text-align: left;
		}
		.form-group label {
			display: block;
			margin-bottom: 8px;
			font-weight: 500;
		}
		.form-group input {
			width: 100%;
			padding: 10px 14px;
			border: 1px solid #ccc;
			border-radius: 8px;
			font-size: 16px;
		}
		.login-btn {
			width: 100%;
			padding: 12px;
			background: #5e35b1;
			color: white;
			font-size: 16px;
			border: none;
			border-radius: 8px;
			cursor: pointer;
			transition: background 0.3s ease;
		}
		.login-btn:hover {
			background: #4527a0;
		}
		.extra-links {
			margin-top: 15px;
			text-align: center;
			font-size: 14px;
		}
		.extra-links a {
			color: #5e35b1;
			text-decoration: none;
			font-weight: 500;
		}
		.image-section {
			width: 50%;
			background: linear-gradient(to bottom right, #5e35b1, #43cea2);
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.image-section img {
			width: 80%;
			max-width: 300px;
		}
		.error-message {
			color: red;
			text-align: center;
			margin-bottom: 15px;
			font-size: 14px;
		}
	</style>
</head>
<body>

<div class="login-container">
	<div class="form-section">
		<h2>Welcome Back!</h2>

		<?php if (!empty($errorMsg)) echo '<p class="error-message">'.$errorMsg.'</p>'; ?>

		<form method="POST">
			<div class="form-group">
				<label for="username">Username</label>
				<input type="text" name="username" id="username" placeholder="Enter username" required>
			</div>
			<div class="form-group">
				<label for="password">Password</label>
				<input type="password" name="password" id="password" placeholder="Enter password" required>
			</div>
			<div class="form-group">
				<input type="submit" value="LOG IN" class="login-btn" />
			</div>
			<div class="extra-links">
				<p><a href="register.php">Don't have an account? Sign up</a></p>
			</div>
		</form>
	</div>

	<div class="image-section">
		<img src="https://www.shutterstock.com/image-vector/cricket-player-logo-design-vector-600nw-2334167363.jpg" alt="Cricket Logo" />
	</div>
</div>

</body>
</html>
