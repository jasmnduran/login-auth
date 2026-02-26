<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e7e34 0%, #2d9a5a 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }
        .welcome-container {
            background: white;
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 500px;
        }
        h2 {
            color: #1e7e34;
            margin-bottom: 25px;
            font-size: 28px;
        }
        p {
            color: #555;
            font-size: 16px;
            margin-bottom: 15px;
            padding: 10px 0;
        }
        a {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #1e7e34 0%, #2d9a5a 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        a:hover {
            background: linear-gradient(135deg, #155a27 0%, #1e7e34 100%);
            box-shadow: 0 5px 15px rgba(30, 126, 52, 0.4);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
        <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>