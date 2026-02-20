<?php include 'core/init.php'; 
if (!Session::exists('id') && !Session::exists('name')) {
    header('Location: login.php');	
}
if (Session::get('role') != 'super_admin') {
    header('Location: index.php');	
}

class selectadmin {
	private $matchid;
	private $adminid;
	private $adminname;

	public function match_Admin_active($matchid, $adminid) {
		$this->matchid = $matchid;
		$this->adminid = $adminid;

		$sql = "UPDATE admin SET isActive=1 WHERE id=$this->adminid";
		DB::getConnection()->update($sql);

		$sql = "SELECT username FROM admin WHERE id=$this->adminid";
		$result = DB::getConnection()->select($sql);
		if ($result) {
			foreach ($result as $value) {
				$this->adminname = $value['username'];
			}
		}

		$sql = "UPDATE m_atch SET admin_name='$this->adminname', isSelect=1, adminid=$this->adminid WHERE match_id=$this->matchid";
		DB::getConnection()->update($sql);
	}

	public function selectMatch() {
		$sql = "SELECT * FROM m_atch WHERE isActive=1 AND isSelect=0";
		return DB::getConnection()->select($sql);
	}

	public function selectAdmin() {
		$sql = "SELECT * FROM admin WHERE isActive=0 AND role='admin'";
		return DB::getConnection()->select($sql);
	}
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$match = new selectadmin();
	$match->match_Admin_active($_POST["element_1"], $_POST["element_2"]);
}

$match1 = new selectadmin();
$result1 = $match1->selectMatch();
$result2 = $match1->selectAdmin();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Select Match And Admin</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="resources/css/bootstrap.css">
	<style>
		body {
			background: #f7f9fc;
			font-family: 'Segoe UI', sans-serif;
			margin: 0;
			padding: 0;
		}
		.navbar {
			background-color: #6a5acd;
			border: none;
			border-radius: 0;
			margin-bottom: 30px;
		}
		.navbar .navbar-brand, 
		.navbar .navbar-nav > li > a {
			color: white !important;
			font-weight: bold;
		}
		#form_container {
			background: #fff;
			max-width: 600px;
			margin: auto;
			padding: 30px;
			border-radius: 10px;
			box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
		}
		#form_container h2 {
			text-align: center;
			margin-bottom: 30px;
		}
		ul {
			list-style: none;
			padding: 0;
		}
		ul li {
			margin-bottom: 20px;
		}
		label.description {
			font-weight: bold;
			margin-bottom: 10px;
			display: block;
		}
		select {
			width: 100%;
			padding: 8px 12px;
			border: 1px solid #ccc;
			border-radius: 5px;
			font-size: 16px;
		}
		.button_text {
			background-color: #6a5acd;
			color: white;
			border: none;
			padding: 10px 25px;
			font-size: 16px;
			border-radius: 5px;
			cursor: pointer;
			display: block;
			margin: auto;
			transition: background-color 0.3s;
		}
		.button_text:hover {
			background-color: #594bcc;
		}
		.cancel-admin {
			text-align: right;
			margin-top: -20px;
			margin-bottom: 20px;
		}
		.cancel-admin a {
			color: #6a5acd;
			text-decoration: none;
			font-weight: bold;
		}
		.back-link {
			max-width: 600px;
			margin: 0 auto 20px auto;
			text-align: left;
		}
		.btn-dashboard {
			background: linear-gradient(135deg, #6a5acd, #836fff);
			color: white;
			padding: 12px 24px;
			border-radius: 8px;
			text-decoration: none;
			font-weight: 600;
			font-size: 15px;
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
			transition: all 0.3s ease;
			display: inline-block;
		}
		.btn-dashboard:hover {
			background: linear-gradient(135deg, #594bcc, #715aff);
			box-shadow: 0 6px 16px rgba(0,0,0,0.2);
			transform: translateY(-2px);
		}
	</style>
</head>
<body>

	<nav class="navbar navbar-default">
		<div class="container-fluid">
			<div class="navbar-header">
				<a class="navbar-brand" href="index.php">Score Update</a>
			</div>
			<ul class="nav navbar-nav navbar-right">
				<li><a href="#"><span class="glyphicon glyphicon-user"></span> <?php echo Session::get('name'); ?></a></li>
				<li><a href="logout.php"><span class="glyphicon glyphicon-log-in"></span> Logout</a></li>
			</ul>
		</div>
	</nav>

	<!-- Back to Dashboard button -->
	<div class="back-link">
		<a href="index.php" class="btn-dashboard">← Back to Dashboard</a>
	</div>

	<!-- Main Form Container -->
	<div id="form_container">
		<h2>Select Match And Admin</h2>

		<div class="cancel-admin">
			<a href="canceladmin.php">Cancel Admin</a>	
		</div>

		<form id="index3" class="appnitro" method="post" action="">
			<ul>
				<li id="li_1">
					<label class="description" for="element_1">Match</label>
					<div>
						<select class="element select medium" id="element_1" name="element_1" required> 
							<?php foreach ($result1 as $value) { ?>
								<option value="<?= $value['match_id'] ?>">
									<?= $value['team_Aname'] . " Vs " . $value['team_Bname'] ?>
								</option>
							<?php } ?>
						</select>
					</div> 
				</li>

				<li id="li_2">
					<label class="description" for="element_2">Admin</label>
					<div>
						<select class="element select medium" id="element_2" name="element_2" required> 
							<?php foreach ($result2 as $value) { ?>
								<option value="<?= $value['id'] ?>">
									<?= $value['username'] ?>
								</option>
							<?php } ?>
						</select>
					</div> 
				</li>

				<li class="buttons">
					<input type="hidden" name="batsmen" />
					<input id="saveForm" class="button_text" type="submit" name="submit" value="Submit" />
				</li>
			</ul>
		</form>	
	</div>

</body>
</html>
