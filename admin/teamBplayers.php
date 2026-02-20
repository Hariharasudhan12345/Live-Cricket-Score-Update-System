<?php include'core/init.php';?>
<?php
if (!Session::exists('id') && !Session::exists('name') ) {
	header('Location: ' . 'login.php');	
}
if(Session::get('role')!='super_admin') {
	header('Location: ' . 'index.php');	
}
class Players {
	private $pname;
	private $teamid;

	public function playersIntodb($pname, $teamid) {
		$this->pname = $pname;
		$this->teamid = $teamid;
		$sql = "INSERT INTO players(player_name, tem_id) VALUES('$this->pname','$this->teamid')";
		$result = DB::getConnection()->insert($sql);
		header("Location:toss.php");
	}
}
if($_SERVER["REQUEST_METHOD"]=="POST") {
	$teamid;
	$sql = "SELECT * FROM team";
	$result = DB::getConnection()->select($sql);
	if($result) {
		foreach($result as $value) {
			$teamid = $value['team_id'];
		}
	}
	$player = new Players();
	for ($i = 1; $i <= 12; $i++) {
		$pname = $_POST["p_name$i"];
		$player->playersIntodb($pname, $teamid);
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Team B Player Details</title>
<link rel="stylesheet" type="text/css" href="resources/css/view.css" media="all">
<script type="text/javascript" src="resources/js/view.js"></script>
<style>
	body {
		background: #f9f9fb;
		font-family: 'Segoe UI', sans-serif;
		margin: 0;
		padding: 0;
	}
	#form_container {
		background: #ffffff;
		max-width: 750px;
		margin: 80px auto;
		padding: 40px 50px;
		border-radius: 12px;
		box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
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
		color: white;
		border: none;
		padding: 10px 25px;
		font-size: 16px;
		border-radius: 6px;
		cursor: pointer;
		margin-top: 15px;
	}
	.button_text:hover {
		background-color: #5848c2;
	}
	.buttons {
		list-style: none;
		text-align: left;
	}
</style>
</head>
<body id="main_body">
	<img id="top" src="top.png" alt="">
	<div id="form_container">
		<h1><a>Team B Player Details</a></h1>
		<form id="index1" class="appnitro" method="post" action="">
			<div class="form_description">
				<h2>Team B Player Details</h2>
				<p>Please enter the proper info below:</p>
			</div>						
			<ul>
				<?php for ($i = 1; $i <= 12; $i++): ?>
				<li id="li_<?php echo $i; ?>">
					<label class="description" for="p_name<?php echo $i; ?>">
						<?php
							if ($i <= 11) echo "Player $i Name";
							else echo "Substitute Player Name";
						?>
					</label>
					<div>
						<input id="p_name<?php echo $i; ?>" name="p_name<?php echo $i; ?>" class="element text medium" type="text" maxlength="255" value="" <?php if ($i <= 11) echo "required"; ?> /> 
					</div> 
				</li>
				<?php endfor; ?>
				<li class="buttons">
					<input type="hidden" name="index1"/>
					<input id="saveForm" class="button_text" type="submit" name="submit" value="Submit" />
				</li>
			</ul>
		</form>
	</div>
	<img id="bottom" src="bottom.png" alt="">
</body>
</html>
