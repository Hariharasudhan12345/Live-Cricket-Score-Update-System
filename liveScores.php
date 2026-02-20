<?php include'admin/core/init.php'; ?>
<?php
class activeMatch {
   public function activeTeam() {
     $sql = "SELECT * FROM m_atch WHERE isActive=1";
     return $result = DB::getConnection()->select($sql);
   }
}
$active = new activeMatch();
$result1 = $active->activeTeam();
?>
<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="refresh" content="5;url=http://localhost/cricinfo/liveScores.php" />
  <title>Live Scores</title>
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
    }

    header h1 {
      color: #fff;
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
      transition: all 0.3s ease;
    }

    nav ul li a:hover {
      background-color: #786fa6;
    }

    section {
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 100%;
    }

    .back-button {
      width: 90%;
      max-width: 650px;
      margin-bottom: 20px;
      align-self: flex-start;
    }

    .back-button a {
      display: inline-block;
      background-color: #6a5acd;
      color: white;
      padding: 10px 18px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .back-button a:hover {
      background-color: #574b90;
    }

    .match {
      background: #fff;
      width: 90%;
      max-width: 650px;
      margin: 20px 0;
      padding: 25px 30px;
      border-radius: 14px;
      box-shadow: 0 6px 12px rgba(0,0,0,0.08);
      transition: 0.3s ease;
    }

    .match h1 a {
      text-decoration: none;
      color: #2c2c2c;
      font-size: 22px;
    }

    .match p {
      font-size: 18px;
      margin-top: 12px;
      color: #444;
    }

    .match:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.12);
      background-color: #f0f0ff;
    }

    footer {
      background: #6a5acd;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      font-size: 14px;
      width: 100%;
      margin-top: auto;
    }

    @media (max-width: 768px) {
      nav ul {
        flex-direction: column;
        gap: 10px;
      }
      .match {
        width: 95%;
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
    <div class="back-button">
      <a href="index.php">&larr; Back to Home</a>
    </div>

    <?php
      foreach ($result1 as $value) {
        $matchid = $value['match_id'];
        $tossid = $value['toss'];
        $teamAid = $value['team_Aid'];
        $teamBid = $value['team_Bid'];
        $teamAname = $value['team_Aname'];
        $teamBname = $value['team_Bname'];
        $teamAruns = 0;
        $teamBruns = 0;
        $teamAwickets = 0;
        $teamBwickets = 0;
        $extrawicket = 0;
        $overs = 0;

        echo '<div class="match">';
        echo "<h1><a href='details.php?match_id=" . $matchid . "'>" . $teamAname . " Vs " . $teamBname . "</a></h1>";

        echo "<p>";
        echo ($tossid == $teamAid) ? $teamAname : $teamBname;

        $sql = "SELECT * FROM status WHERE match_id=$matchid AND toss!=$tossid";
        $result2 = DB::getConnection()->select($sql);

        if ($result2) {
          foreach ($result2 as $value1) {
            $teamAruns += $value1['bowlruns'];
            $teamAwickets += $value1['wicket'];
            $extrawicket += $value1['extra_wicket'];
            $overs += $value1['bowled_overs'];
          }
          $ov = $overs % 6;
          $over = intval($overs / 6);
          $teamAwickets += $extrawicket;
          echo " $teamAruns / $teamAwickets (Ovs $over.$ov)</p>";
        }

        $sql = "SELECT * FROM status WHERE match_id=$matchid AND toss=$tossid";
        $result2 = DB::getConnection()->select($sql);

        if ($result2) {
          $extrawicket = 0;
          $overs = 0;
          foreach ($result2 as $value1) {
            $teamBruns += $value1['bowlruns'];
            $teamBwickets += $value1['wicket'];
            $extrawicket += $value1['extra_wicket'];
            $overs += $value1['bowled_overs'];
          }
          $ov = $overs % 6;
          $over = intval($overs / 6);
          $teamBwickets += $extrawicket;

          if (($tossid != $teamAid && ($teamBruns > 0 || $overs > 0))) {
            echo "<p>$teamAname $teamBruns / $teamBwickets (Ovs $over.$ov)</p>";
          } else if (($tossid != $teamBid && ($teamBruns > 0 || $overs > 0))) {
            echo "<p>$teamBname $teamBruns / $teamBwickets (Ovs $over.$ov)</p>";
          }
        }

        echo '</div>';
      }
    ?>
    <div style="clear: both;"></div>
  </section>

</div>
</body>
</html>
