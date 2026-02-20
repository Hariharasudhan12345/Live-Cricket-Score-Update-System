<?php include'core/init.php';?>
<?php
if (!Session::exists('id') && !Session::exists('name')) {
	header('Location: login.php');	
}
if (Session::get('role') != 'super_admin') {
	header('Location: index.php');	
}

class cancelAdmin {
	private $matchid;
	public function changeAdmin($matchid) {
		$this->matchid = $matchid;
		$sql = "UPDATE m_atch SET admin_name='NULL', isSelect=0, adminid=NULL WHERE match_id=$this->matchid";
		$result = DB::getConnection()->update($sql);
	}
	public function getselectedMatch() {
		$sql = "SELECT * FROM m_atch WHERE isSelect=1 AND isActive=1";
		return DB::getConnection()->select($sql);
	}
}

if (isset($_GET['cancel_admin'])) {
	$match = new cancelAdmin();
	$match->changeAdmin($_GET["cancel_admin"]);
}
$match1 = new cancelAdmin();
$result1 = $match1->getselectedMatch();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Cancel Match Admin</title>
	<link rel="stylesheet" href="resources/css/bootstrap.css">
	<link rel="stylesheet" href="resources/css/view.css">
	<style>
		body {
			background-color: #f4f6f9;
			font-family: 'Segoe UI', sans-serif;
			margin: 0;
			padding: 0;
		}
		#form_container {
			background: #fff;
			max-width: 900px;
			margin: 60px auto;
			padding: 40px 50px;
			border-radius: 12px;
			box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
		}
		h1 a {
			color: #333;
			font-size: 26px;
			text-decoration: none;
			font-weight: 600;
		}
		.back-button {
			text-align: left;
			margin-bottom: 20px;
		}
		.back-button a {
			background-color: #6a5acd;
			color: white;
			padding: 8px 16px;
			text-decoration: none;
			border-radius: 6px;
			display: inline-block;
			font-weight: 500;
			transition: background 0.3s ease;
		}
		.back-button a:hover {
			background-color: #594bcc;
		}
		.form_description h2 {
			font-size: 22px;
			color: #555;
			margin-bottom: 10px;
		}
		.table {
			margin-top: 20px;
			background: #fff;
			border-radius: 8px;
			overflow: hidden;
			box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
		}
		.table th {
			background-color: #6a5acd;
			color: white;
			text-align: center;
		}
		.table td {
			text-align: center;
			vertical-align: middle;
		}
		.cancel-link {
			background-color: #dc3545;
			color: white;
			padding: 6px 12px;
			border-radius: 4px;
			text-decoration: none;
			font-weight: 500;
			display: inline-block;
			transition: background 0.3s ease;
		}
		.cancel-link:hover {
			background-color: #c82333;
		}
	</style>
</head>
<body id="main_body">

	<div id="form_container">
		<div class="back-button">
			<a href="selectadmin.php">← Back to Select Admin</a>
		</div>

		<h1><a>Cancel Admin</a></h1>

		<form id="index3" class="appnitro" method="post" action="">
			<div class="form_description">
				<h2>Selected Matches</h2>
				<p>Click "Cancel Admin" to unassign admins from ongoing matches.</p>
			</div>
			<ul>
				<li id="li_1">
					<div>
						<table class="table table-bordered table-hover">
							<tr>
								<th>Match</th>
								<th>Admin</th>
								<th>Operation</th>
							</tr>
<?php
if ($result1) {
	foreach ($result1 as $value) {
		$output = "<tr>";
		$output .= "<td>" . $value['team_Aname'] . " Vs " . $value['team_Bname'] . "</td>";
		$output .= "<td>" . $value['admin_name'] . "</td>";
		$output .= "<td><a class='cancel-link' href='?cancel_admin=" . $value['match_id'] . "'>Cancel Admin</a></td>";
		$output .= "</tr>";
		echo $output;
	}
}
?>
						</table> 
					</div> 
				</li>
			</ul>
		</form>
	</div>

</body>
</html>
