<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-align: center;
        }
        button {
            padding: 10px 20px;
            margin-top: 20px;
            border: none;
            background: #ff5252;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #ff1744;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, <span id="userName"></span>!</h2>
        <p>Email: <span id="userEmail"></span></p>
        <button onclick="logout()">Logout</button>
    </div>

<script>
window.onload = function() {
    
    if (!localStorage.getItem("isLoggedIn")) {
        window.location.href = "login.html"; // redirect if not logged in
    } else {
        document.getElementById("userName").innerText = localStorage.getItem("userName");
        document.getElementById("userEmail").innerText = localStorage.getItem("userEmail");
    }
};

function logout() {
    localStorage.removeItem("isLoggedIn"); 
    window.location.href = "login.html"; 
}
</script>
</body>
</html> -->

<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}

$userName = $_SESSION["name"]??"User";
$userEmail = $_SESSION["email"]??"Not provided";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container {
            max-width: 500px;
            margin: 100px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-align: center;
        }
        button {
            padding: 10px 20px;
            margin-top: 20px;
            border: none;
            background: #ff5252;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #ff1744;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, <?= htmlspecialchars($userName) ?>!</h2>
        <p>Email: <?= htmlspecialchars($userEmail) ?></p>
        <button onclick="logout()">Logout</button>
        <button onclick="window.location.href='../dashboard.php'">User Dashboard</button>
        
<script>
function logout() {
    fetch("../logout.php")
        .then(() => {
            window.location.href = "login.html";
        });
}
</script>

    </div>
</body>
</html>
