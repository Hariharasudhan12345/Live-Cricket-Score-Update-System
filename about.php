<!DOCTYPE html>
<html>
<head>
  <title>About - Cricket Rules</title>
  <link rel="stylesheet" href="css/style.css" type="text/css">
  <style>
    * {
      margin: 0; padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    html, body {
      width: 100%;
      height: 100%;
      background: #f4f6f9;
    }

    header {
      background: #6a5acd;
      padding: 30px 0;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      width: 100%;
    }

    header h1 {
      color: white;
      font-size: 2.5rem;
    }

    nav {
      background: #574b90;
      box-shadow: 0 2px 5px rgba(0,0,0,0.08);
      width: 100%;
    }

    nav ul {
      list-style: none;
      display: flex;
      justify-content: center;
      padding: 15px 0;
      gap: 40px;
    }

    nav ul li a {
      text-decoration: none;
      color: #fff;
      font-weight: 600;
      font-size: 16px;
      padding: 8px 12px;
      border-radius: 6px;
      transition: 0.3s ease;
    }

    nav ul li a:hover {
      background-color: #786fa6;
    }

    section {
      flex: 1;
      width: 100%;
      padding: 20px 80px;
      background: #fff;
      border-radius: 0;
      box-shadow: none;
      margin-top: 0;
    }

    h2 {
      color: #333;
      margin-bottom: 20px;
    }

    ul {
      margin-left: 20px;
      color: #444;
      line-height: 1.8;
      font-size: 18px;
    }

    .back-btn {
      margin-top: 30px;
      text-align: left;
    }

    .back-btn a {
      background-color: #6a5acd;
      color: #fff;
      padding: 10px 20px;
      font-size: 16px;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.3s ease;
      display: inline-block;
    }

    .back-btn a:hover {
      background-color: #5946b2;
    }

    footer {
      background: #6a5acd;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      margin-top: 60px;
      width: 100%;
    }

    @media (max-width: 768px) {
      section {
        padding: 30px 20px;
      }

      ul {
        font-size: 16px;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>About Cricket</h1>
  </header>

  <section>
    <h2>Rules and Regulations of Cricket</h2>
    <ul>
      <li>A standard cricket match is played between two teams of 11 players each.</li>
      <li>Each team takes turns to bat and bowl (field).</li>
      <li>The team batting aims to score as many runs as possible, while the bowling team tries to restrict runs and take wickets.</li>
      <li>A match consists of a fixed number of overs, such as 20 (T20), 50 (ODI), or unlimited (Test).</li>
      <li>An over has 6 legal deliveries.</li>
      <li>Runs are scored by running between the wickets or hitting the ball to the boundary (4 runs) or over the boundary without bouncing (6 runs).</li>
      <li>Dismissals include bowled, caught, LBW, run out, stumped, and more.</li>
      <li>The team with the most runs at the end of both innings wins.</li>
      <li>Umpires control the match and enforce the rules.</li>
      <li>Fair play, sportsmanship, and the spirit of the game are core to cricket.</li>
    </ul>

    <div class="back-btn">
      <a href="index.php">← Back to Home</a>
    </div>
  </section>

</body>
</html>
