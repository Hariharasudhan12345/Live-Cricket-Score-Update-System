<!DOCTYPE html>
<html>
<head>
	<title>Live Scores & Updates</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
	<style>
		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
			font-family: 'Segoe UI', sans-serif;
		}

		html, body {
			width: 100%;
			height: 100%;
			background: #f4f6f9;
		}

		body {
			display: flex;
			flex-direction: column;
		}

		div {
			width: 100%;
		}

		header {
			background: #6a5acd;
			padding: 20px;
			text-align: center;
			width: 100%;
		}

		header h1 {
			color: #fff;
			font-size: 2.5rem;
			margin: 0;
		}

		nav {
			background-color: #574b90;
			width: 100%;
		}

		nav ul {
			list-style-type: none;
			display: flex;
			justify-content: space-around;
			align-items: center;
			padding: 15px 0;
			margin: 0;
			width: 100%;
		}

		nav ul li {
			display: inline;
		}

		nav ul li a {
			text-decoration: none;
			color: #fff;
			font-size: 18px;
			font-weight: bold;
			padding: 8px 16px;
			border-radius: 5px;
			transition: background-color 0.3s ease;
		}

		nav ul li a:hover {
			background-color: #786fa6;
		}

		section {
			flex: 1;
			display: flex;
			justify-content: center;
			align-items: center;
			padding: 40px 20px;
			width: 100%;
		}

		.card-container {
			display: flex;
			gap: 30px;
			flex-wrap: wrap;
			justify-content: center;
			width: 100%;
			max-width: 1200px;
		}

		.card {
			background: white;
			padding: 30px 40px;
			border-radius: 14px;
			box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
			text-align: center;
			font-size: 20px;
			cursor: pointer;
			transition: all 0.3s ease;
			min-width: 180px;
			text-decoration: none;
			color: black;
		}

		.card:hover {
			transform: translateY(-5px);
			background-color: #f0f0ff;
		}

		footer {
			background: #6a5acd;
			color: #fff;
			text-align: center;
			padding: 15px;
			font-size: 14px;
			width: 100%;
		}

		@media (max-width: 768px) {
			nav ul {
				flex-direction: column;
				gap: 10px;
			}

			.card-container {
				flex-direction: column;
			}
		}
	</style>
</head>
<body>
	<div>
		<header>
			<h1>Live Scores</h1>
		</header>


		<section>
			<div class="card-container">
				<a href="liveScores.php" target="_blank" class="card">Live Score</a>
				<a href="about.php" class="card">About</a>
			</div>
		</section>
	</div>
</body>
</html>
