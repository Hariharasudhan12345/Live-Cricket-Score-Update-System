<?php 
include 'core/init.php'; 
if (!Session::exists('id') && !Session::exists('name')) {
    header('Location: login.php');	
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Panel</title>
	<link rel="stylesheet" href="resources/css/bootstrap.css">
    <link rel="stylesheet" href="resources/css/style.css">
    <link rel="stylesheet" href="resources/css/view.css">
    <style>
        body {
            background: #f4f6f9;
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

        /* 🔥 Remove underline and hover styles for nav links */
        .navbar .nav > li > a,
        .navbar .nav > li > a:hover,
        .navbar .nav > li > a:focus,
        .navbar .nav > li.active > a,
        .navbar .nav > li.active > a:hover {
            text-decoration: none !important;
            box-shadow: none !important;
        }

        .card-box {
            margin-top: 60px;
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .card {
            background: #ffffff;
            border-radius: 15px;
            padding: 40px 30px;
            width: 260px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        .card h4 {
            font-size: 22px;
            color: #333;
            margin: 0;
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
	      		<li class="active"><a href="#">Dashboard</a></li>
	    	</ul>
	    	<ul class="nav navbar-nav navbar-right">
	      		<li><a href="#"><span class="glyphicon glyphicon-user"></span> <?php echo Session::get('name'); ?></a></li>
	      		<li><a href="logout.php"><span class="glyphicon glyphicon-log-in"></span> Logout</a></li>
	    	</ul>
  		</div>
	</nav>

	<div class="container">
		<div class="card-box">
<?php if (Session::get('role') == 'super_admin') { ?>
			<a href="selectadmin.php" class="card">
				<h4>Assign Admin</h4>
			</a>
			<a href="freeadmin.php" class="card">
				<h4>Create Match</h4>
			</a>
			<a href="user.php" class="card">
				<h4>View Users</h4>
			</a>
<?php } else { ?>
			<a href="checkisadminisselected.php" class="card">
				<h4>Direct Match</h4>
			</a>
<?php } ?>
		</div>
	</div>

	<script src="resources/js/jquery-1.11.3.min.js"></script>
	<script src="resources/js/bootstrap.js"></script>
	<script src="resources/js/view.js"></script>
</body>
</html>
