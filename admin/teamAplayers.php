<?php include 'core/init.php'; ?>
<?php
if (!Session::exists('id') && !Session::exists('name')) {
	header('Location: login.php');	
}
if (Session::get('role') != 'super_admin') {
	header('Location: index.php');	
}

class Players {
	private $pname;
	private $teamid;

	public function playersIntodb($pname, $teamid) {
		$this->pname = $pname;
		$this->teamid = $teamid;
		$sql = "INSERT INTO players(player_name, tem_id) VALUES('$this->pname', '$this->teamid')";
		$result = DB::getConnection()->insert($sql);
		header("Location:teamBplayers.php");
	}
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$sql = "SELECT * FROM team";
	$result = DB::getConnection()->select($sql);
	if ($result) {
		foreach ($result as $value) {
			$teamid = $value['team_id'];
		}
	}
	$teamid--; // Team A is assumed to be the second-last inserted

	$player = new Players();
	for ($i = 1; $i <= 12; $i++) {
		$name = $_POST["p_name$i"] ?? '';
		if (!empty($name)) {
			$player->playersIntodb($name, $teamid);
		}
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Team A Player Details</title>
	<link rel="stylesheet" type="text/css" href="resources/css/view.css" media="all">
	<style>
		body {
			background: #f0f2f5;
			font-family: 'Segoe UI', sans-serif;
			margin: 0;
		}
		#form_container {
			background: #fff;
			max-width: 700px;
			margin: 80px auto;
			padding: 40px 50px;
			border-radius: 15px;
			box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
			position: relative;
		}
		h1 a {
			font-size: 26px;
			color: #333;
			text-decoration: none;
			font-weight: bold;
		}
		.form_description h2 {
			font-size: 20px;
			color: #444;
			margin-bottom: 10px;
		}
		.form_description p {
			color: #777;
			margin-bottom: 25px;
		}
		label.description {
			display: block;
			font-weight: 600;
			margin-bottom: 6px;
			color: #333;
		}
		input[type="text"] {
			width: 100%;
			padding: 10px;
			border-radius: 6px;
			border: 1px solid #ccc;
			font-size: 14px;
			margin-bottom: 20px;
			box-sizing: border-box;
		}
		.button_text {
			background-color: #6a5acd;
			color: #fff;
			border: none;
			padding: 10px 20px;
			font-size: 16px;
			border-radius: 6px;
			cursor: pointer;
			transition: background 0.3s ease;
		}
		.button_text:hover {
			background-color: #594bcc;
		}
		#bottom, #top {
			display: none;
		}
		.back-button {
			position: absolute;
			top: -45px;
			right: 0;
			background-color: #6a5acd;
			color: white;
			padding: 8px 16px;
			border-radius: 6px;
			text-decoration: none;
			font-size: 14px;
			transition: background 0.3s ease;
		}
		.back-button:hover {
			background-color: #594bcc;
		}
	</style>
</head>
<body id="main_body">
	<div id="form_container">
		<a class="back-button" href="index.php">← Back to Dashboard</a>
		<h1><a>Team A Player Details</a></h1>
		<form id="index1" class="appnitro" method="post" action="">
			<div class="form_description">
				<h2>Team A Player Details</h2>
				<p>Please enter the proper info below:</p>
			</div>
			<ul>
				<?php
				for ($i = 1; $i <= 12; $i++) {
					$label = ($i == 12) ? "Substitute Player Name" : "Player $i Name";
					echo '
					<li id="li_' . $i . '">
						<label class="description" for="p_name' . $i . '">' . $label . '</label>
						<div>
							<input id="p_name' . $i . '" name="p_name' . $i . '" class="element text medium" type="text" maxlength="255" required />
						</div>
					</li>';
				}
				?>
				<li class="buttons">
					<input type="hidden" name="index1" />
					<input id="saveForm" class="button_text" type="submit" name="submit" value="Submit" />
				</li>
			</ul>
		</form>
	</div>
</body>
</html>
