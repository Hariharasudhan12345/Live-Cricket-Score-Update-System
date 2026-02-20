<?php include 'core/init.php'; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $v = new Validation();
    if ($v->check(array($first_name, $last_name, $email, $username, $password, $confirm_password))) {
        if ($password === $confirm_password) {
            $first_name = $first_name . ' ' . $last_name;
            $sql = "INSERT INTO admin(firstname,username,password,email,role,isPresent)
                    VALUES('$first_name','$username','$password','$email','aaa',1)";
            $result = DB::getConnection()->insert($sql);
            if ($result) {
                $message = '<p class="alert alert-success">Registration Successful.</p>';
                Session::set('message', $message);
                header('Location: login.php');
            } else {
                echo '<p class="alert alert-danger">Registration Failed.</p>';
            }
        } else {
            echo '<p class="alert alert-danger">Passwords do not match.</p>';
        }
    } else {
        echo '<p class="alert alert-danger">All fields are required.</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name='viewport' content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="resources/css/bootstrap.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f2f3f7;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .form-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 480px;
        }
        .form-container h2 {
            text-align: center;
            color: #6a5acd;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px;
        }
        .btn-custom {
            width: 100%;
            background-color: #6a5acd;
            border: none;
            color: white;
            font-size: 16px;
            padding: 12px;
            border-radius: 10px;
            margin-top: 15px;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background-color: #594bcc;
        }
        .form-footer {
            text-align: center;
            margin-top: 15px;
        }
        .form-footer a {
            color: #6a5acd;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Create Account</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="first_name">First Name</label>
                <input type="text" name="first_name" placeholder="Enter first name" class="form-control"/>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" name="last_name" placeholder="Enter last name" class="form-control"/>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" placeholder="Enter email" class="form-control"/>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" placeholder="Enter username" class="form-control"/>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" placeholder="Enter password" class="form-control"/>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm password" class="form-control"/>
            </div>
            <button type="submit" name="register" class="btn btn-custom">Sign Up</button>
            <div class="form-footer">
                <p>Already have an account? <a href="login.php">Log in</a></p>
            </div>
        </form>
    </div>

    <script src="resources/js/jquery-1.11.3.min.js"></script>
    <script src="resources/js/bootstrap.js"></script>
</body>
</html>
