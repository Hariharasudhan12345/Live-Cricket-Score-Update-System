<?php include'core/init.php';?>
<?php
if (!Session::exists('id') && !Session::exists('name')) {
	header('Location: login.php');	
}
if (Session::get('role') != 'super_admin') {
	header('Location: index.php');	
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	Session::set('ngame', $_POST['nofmatch']);
	header("Location: creatematch.php");
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Team Details</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="resources/css/bootstrap.css">
	<link rel="stylesheet" type="text/css" href="resources/css/view.css" media="all">
	<script type="text/javascript" src="resources/js/view.js"></script>
	<style>
		body {
			background: #f4f6f9;
			font-family: 'Segoe UI', sans-serif;
			margin: 0;
			padding: 0;
		}
		#form_container {
			background: #fff;
			max-width: 600px;
			margin: 60px auto;
			padding: 40px;
			border-radius: 10px;
			box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
		}
		h2 {
			color: #333;
			text-align: center;
			font-size: 24px;
			margin-bottom: 20px;
		}
		.form_description p {
			color: #666;
			font-size: 14px;
			text-align: center;
			margin-bottom: 30px;
		}
		ul {
			list-style: none;
			padding: 0;
		}
		label.description {
			font-weight: bold;
			margin-bottom: 10px;
			display: block;
			color: #444;
		}
		input[type="text"] {
			width: 100%;
			padding: 10px 15px;
			border-radius: 6px;
			border: 1px solid #ccc;
			font-size: 16px;
		}
		.button_text {
			background-color: #6a5acd;
			color: white;
			border: none;
			padding: 12px 25px;
			font-size: 16px;
			border-radius: 6px;
			cursor: pointer;
			display: block;
			margin: 20px auto 0;
			transition: background-color 0.3s ease;
		}
		.button_text:hover {
			background-color: #594bcc;
		}
		.back-link {
			max-width: 600px;
			margin: 30px auto 0 auto;
			text-align: left;
		}
		.btn-dashboard {
			background: linear-gradient(135deg, #6a5acd, #836fff);
			color: white;
			padding: 10px 20px;
			border-radius: 8px;
			text-decoration: none;
			font-weight: 600;
			font-size: 14px;
			box-shadow: 0 4px 12px rgba(0,0,0,0.1);
			transition: all 0.3s ease;
			display: inline-block;
		}
		.btn-dashboard:hover {
			background: linear-gradient(135deg, #594bcc, #715aff);
			box-shadow: 0 6px 16px rgba(0,0,0,0.2);
			transform: translateY(-2px);
		}
	</style>
	<script>
	function validateForm() {
		var x = document.forms["index"]["team_name1"].value;
		if (x == "") {
			alert("Team A Name must be filled out");
			return false;
		}
	}
	</script>
</head>
<body id="main_body">

	<!-- Dashboard back button -->
	<div class="back-link">
		<a href="index.php" class="btn-dashboard">← Back to Dashboard</a>
	</div>

	<img id="top" src="top.png" alt="">

	<div id="form_container">
		<h1><a>Games</a></h1>

		<form id="index" class="appnitro" method="post" action="" onsubmit="return validateForm()">
			<div class="form_description">
				<h2>Today's Game Number</h2>
				<p>Please enter proper info below:</p>
			</div>

			<ul>
				<li id="li_1">
					<label class="description" for="nofmatch">Game Number</label>
					<div>
						<input id="nofmatch" name="nofmatch" class="element text medium" type="text" maxlength="255" value="" required />
					</div>
				</li>
			</ul>

			<li class="buttons">
				<input type="hidden" name="index1" />
				<input id="saveForm" class="button_text" type="submit" name="submit" value="Submit" />
			</li>
		</form>
	</div>
</body>
</html>
