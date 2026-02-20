<?php include'core/init.php'?>
<?php
if (!Session::exists('id') && !Session::exists('name')) {
	header('Location: login.php');	
}
if (Session::get('role') != 'super_admin') {
	header('Location: index.php');	
}
class teamDetails {
	private $teamname;
	private $coachname;
	private $managername;

	public function teamIntodb($teamname, $managername, $coachname) {
		$this->teamname = $teamname;
		$this->coachname = $coachname;
		$this->managername = $managername;

		$sql = "INSERT INTO team(team_name, manager_name, coach_name)
		        VALUES('$this->teamname','$this->managername','$this->coachname')";
		$result = DB::getConnection()->insert($sql);
		if ($result) {
			header("Location:teamAplayers.php");
		}
	}
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$team1 = $_POST["team_name1"];
	$manager1 = $_POST["manager_name1"];
	$coach1 = $_POST["coach_name1"];

	$team2 = $_POST["team_name2"];
	$manager2 = $_POST["manager_name2"];
	$coach2 = $_POST["coach_name2"];

	$team = new teamDetails();
	$team->teamIntodb($team1, $manager1, $coach1);
	$team->teamIntodb($team2, $manager2, $coach2);
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Team Details</title>
	<link rel="stylesheet" type="text/css" href="resources/css/view.css" media="all">
	<style>
		body {
			background: #f4f6f9;
			font-family: 'Segoe UI', sans-serif;
			margin: 0;
			padding: 0;
		}
		#form_container {
			background: #fff;
			max-width: 700px;
			margin: 80px auto 40px;
			padding: 40px 50px;
			border-radius: 15px;
			box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
			position: relative;
		}
		h1 a {
			font-size: 28px;
			color: #333;
			text-decoration: none;
			font-weight: bold;
		}
		.form_description h2 {
			font-size: 22px;
			color: #444;
			margin-bottom: 10px;
		}
		.form_description p {
			color: #777;
			margin-bottom: 20px;
		}
		label.description {
			font-weight: 600;
			color: #333;
		}
		input[type="text"] {
			width: 100%;
			padding: 10px;
			margin-top: 5px;
			margin-bottom: 20px;
			border-radius: 6px;
			border: 1px solid #ccc;
			box-sizing: border-box;
			font-size: 14px;
		}
		.button_text {
			background-color: #6a5acd;
			color: white;
			border: none;
			padding: 10px 20px;
			font-size: 16px;
			border-radius: 6px;
			cursor: pointer;
			transition: background-color 0.3s ease;
		}
		.button_text:hover {
			background-color: #594bcc;
		}
		#bottom, #top {
			display: none;
		}
		.home-btn {
			position: absolute;
			top: -40px;
			right: 0;
			text-decoration: none;
			background-color: #6a5acd;
			color: white;
			padding: 8px 16px;
			border-radius: 6px;
			font-size: 14px;
			transition: background 0.3s ease;
		}
		.home-btn:hover {
			background-color: #594bcc;
		}
	</style>
	<script type="text/javascript" src="resources/js/view.js"></script>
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
	<div id="form_container">
		<a class="home-btn" href="index.php">← Back to Dashboard</a>
		<h1><a>Team Details</a></h1>
		<form id="index" class="appnitro" method="post" action="" onsubmit="return validateForm()">
			<div class="form_description">
				<h2>Team Details</h2>
				<p>Please enter proper info below:</p>
			</div>
			<ul>
				<li id="li_1">
					<label class="description" for="team_name1">Team A Name</label>
					<div>
						<input id="team_name1" name="team_name1" type="text" required />
					</div>
				</li>
				<li id="li_2">
					<label class="description" for="coach_name1">Team A Coach Name</label>
					<div>
						<input id="coach_name1" name="coach_name1" type="text" required />
					</div>
				</li>
				<li id="li_3">
					<label class="description" for="manager_name1">Team A Manager Name</label>
					<div>
						<input id="manager_name1" name="manager_name1" type="text" required />
					</div>
				</li>
				<li id="li_4">
					<label class="description" for="team_name2">Team B Name</label>
					<div>
						<input id="team_name2" name="team_name2" type="text" required />
					</div>
				</li>
				<li id="li_5">
					<label class="description" for="coach_name2">Team B Coach Name</label>
					<div>
						<input id="coach_name2" name="coach_name2" type="text" required />
					</div>
				</li>
				<li id="li_6">
					<label class="description" for="manager_name2">Team B Manager Name</label>
					<div>
						<input id="manager_name2" name="manager_name2" type="text" required />
					</div>
				</li>
				<li class="buttons">
					<input type="hidden" name="index" />
					<input id="saveForm" class="button_text" type="submit" name="submit" value="Submit" />
				</li>
			</ul>
		</form>
	</div>
</body>
</html>
