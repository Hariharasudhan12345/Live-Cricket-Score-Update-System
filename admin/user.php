<?php include 'core/init.php'; ?>
<?php
if (!Session::exists('id') && !Session::exists('name')) {
	header('Location: login.php');	
}
if (Session::get('role') != 'super_admin') {
	header('Location: index.php');	
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Panel - Users</title>
	<link rel="stylesheet" href="resources/css/bootstrap.css">
    <link rel="stylesheet" href="resources/css/style.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background-color: #6a5acd;
            border: none;
            border-radius: 0;
        }
        .navbar .navbar-brand,
        .navbar .nav > li > a,
        .navbar .navbar-right li a {
            color: #fff !important;
            font-weight: bold;
        }
        .navbar .nav > li.active > a {
            background-color: #594bcc !important;
        }
        .container {
            margin-top: 40px;
        }
        .table {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        th {
            background-color: #6a5acd;
            color: white;
        }
        td {
            vertical-align: middle !important;
        }
        .btn-custom {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-admin {
            background-color: #28a745;
            color: white;
        }
        .btn-remove {
            background-color: #dc3545;
            color: white;
        }
        .alert {
            margin: 20px auto;
            max-width: 600px;
            text-align: center;
        }
    </style>
</head>
<body>
	<nav class="navbar navbar-default">
  		<div class="container-fluid">
	    	<div class="navbar-header">
	      		<a class="navbar-brand" href="#">Score Update</a>
	    	</div>
	    	<ul class="nav navbar-nav">
	      		<li class="active"><a href="index.php">Home</a></li>
<?php
if (Session::get('role') == 'super_admin') {
	echo '<li><a href="freeadmin.php">Create Match</a></li>';
	echo '<li><a href="user.php">Users</a></li>';
} else {
	echo '<li><a href="#">Direct Match</a></li>';
}
?>
	    	</ul>
	    	<ul class="nav navbar-nav navbar-right">
	      		<li><a href="#"><span class="glyphicon glyphicon-user"></span> <?php echo Session::get('name');?></a></li>
	      		<li><a href="logout.php"><span class="glyphicon glyphicon-log-in"></span> Logout</a></li>
	    	</ul>
  		</div>
	</nav>

	<div class="container">

<?php
if (isset($_GET['made_admin']) && !empty($_GET['made_admin'])) {
	$id = $_GET['made_admin'];
	$result = DB::getConnection()->update("UPDATE admin SET role='admin' WHERE id = $id");
	if ($result) {
		echo '<div class="alert alert-success">Admin role assigned successfully.</div>';
	} else {
		echo '<div class="alert alert-danger">Failed to assign role.</div>';
	}
}

if (isset($_GET['remove_admin']) && !empty($_GET['remove_admin'])) {
	$id = $_GET['remove_admin'];
	$result = DB::getConnection()->update("UPDATE admin SET role=NULL WHERE id = $id");
	if ($result) {
		echo '<div class="alert alert-success">Admin role removed successfully.</div>';
	} else {
		echo '<div class="alert alert-danger">Failed to remove role.</div>';
	}
}
?>

		<table class="table table-bordered table-hover">
			<tr>
				<th>Name</th>
				<th>Username</th>
				<th>Email</th>
				<th>Role</th>
				<th colspan="2" class="text-center">Operation</th>
			</tr>
<?php
$result = DB::getConnection()->select("SELECT * FROM admin WHERE role != 'super_admin' OR role IS NULL");

foreach ($result as $value) {
	echo "<tr>";
	echo "<td>" . $value['firstname'] . "</td>";
	echo "<td>" . $value['username'] . "</td>";
	echo "<td>" . $value['email'] . "</td>";
	echo "<td>" . ($value['role'] ?? 'Not Assigned') . "</td>";
	echo "<td><a href='user.php?made_admin=" . $value['id'] . "' class='btn btn-admin btn-custom'>Make Admin</a></td>";
	echo "<td><a href='user.php?remove_admin=" . $value['id'] . "' class='btn btn-remove btn-custom'>Remove Admin</a></td>";
	echo "</tr>";
}
?>
		</table>		
	</div>

	<script src="resources/js/jquery-1.11.3.min.js"></script>
	<script src="resources/js/bootstrap.js"></script>
</body>
</html>
