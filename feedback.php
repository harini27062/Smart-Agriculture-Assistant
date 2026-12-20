<?php
include("db.php");

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $feedback = $_POST['feedback'];

    $sql = "INSERT INTO feedback(name, email, feedback)
            VALUES('$name', '$email', '$feedback')";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>alert('Feedback Submitted Successfully');</script>";
    }
    else
    {
        echo "<script>alert('Submission Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Feedback - Smart Agriculture</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background:
    linear-gradient(rgba(232,245,233,0.85),rgba(232,245,233,0.85)),
    url("farm-bg.jpg");
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}


/* NAVBAR */

.navbar{
    height:80px;
    background:#145c2a;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 7%;
    color:white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.logo{
    font-size:28px;
    font-weight:bold;
}

.logo span{
    color:#8bc34a;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:38px;
    font-size:17px;
    font-weight:bold;
    transition: 0.3s;
}

.navbar a:hover{
    color:#8bc34a;
}


/* MAIN CONTAINER */

.container{
    width:100%;
    max-width:650px;
    margin:40px auto;
    background:rgba(255,255,255,0.97);
    border-radius:24px;
    padding:45px 55px;
    box-shadow:0 12px 35px rgba(20, 92, 42, 0.15);
    border: 1px solid rgba(139, 195, 74, 0.3);
}


/* TITLE & HEADER */

.header-section{
    text-align: center;
    margin-bottom: 30px;
}

h2{
    color:#145c2a;
    font-size:34px;
    margin-top: 10px;
    font-weight: 800;
}

.leaf-icon{
    font-size:42px;
    color:#4caf50;
    background: #e8f5e9;
    width: 75px;
    height: 75px;
    line-height: 75px;
    border-radius: 50%;
    margin: 0 auto;
    box-shadow: 0 4px 10px rgba(76, 175, 80, 0.2);
}

.line{
    width:90px;
    height:5px;
    background:#8bc34a;
    border-radius:10px;
    margin:15px auto 0;
}


/* FORM FIELDS */

.form-group{
    margin-bottom: 22px;
}

label{
    display:block;
    color:#145c2a;
    font-weight:600;
    margin-bottom:8px;
    font-size:15px;
}

input, textarea{
    width:100%;
    padding:14px 18px;
    border:2px solid #d0e1d4;
    border-radius:12px;
    font-size:16px;
    outline:none;
    background: #fafdfa;
    transition:all 0.3s ease;
}

input:focus, textarea:focus{
    border-color:#145c2a;
    background: #fff;
    box-shadow: 0 0 8px rgba(20, 92, 42, 0.15);
}

textarea{
    height:130px;
    resize:none;
}


/* SUBMIT BUTTON */

button{
    width:100%;
    padding:15px;
    background:#145c2a;
    color:white;
    border:none;
    border-radius:12px;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition:all 0.3s ease;
    box-shadow: 0 5px 15px rgba(20, 92, 42, 0.2);
}

button:hover{
    background:#2e7d32;
    transform:translateY(-2px);
    box-shadow: 0 7px 20px rgba(20, 92, 42, 0.3);
}


/* BACK LINK */

.back-link{
    display:block;
    text-align:center;
    margin-top:25px;
    text-decoration:none;
    color:#145c2a;
    font-weight:bold;
    font-size:16px;
    transition: 0.3s;
}

.back-link:hover{
    color: #2e7d32;
    text-decoration: underline;
}


/* FOOTER */

footer{
    background:#145c2a;
    color:white;
    text-align:center;
    padding:25px;
    font-size:16px;
    width: 100%;
}


/* MOBILE RESPONSIVE */

@media(max-width:768px){
    .container{
        width:90%;
        padding:30px 20px;
        margin: 20px auto;
    }
    .navbar{
        padding:0 4%;
    }
    .navbar a{
        margin-left:10px;
        font-size:13px;
    }
    h2{
        font-size:26px;
    }
}

</style>

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">
    <div class="logo">
        🌱 Smart <span>Agriculture</span>
    </div>
    <div>
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="#">Services</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</div>


<!-- MAIN CONTENT -->

<div class="container">

    <div class="header-section">
        <div class="leaf-icon">📝</div>
        <h2>Farmer Feedback</h2>
        <div class="line"></div>
    </div>

    <form method="POST">

        <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email address" required>
        </div>

        <div class="form-group">
            <label>Feedback / Message</label>
            <textarea name="feedback" placeholder="Write your valuable feedback here..." required></textarea>
        </div>

        <button type="submit" name="submit">Submit Feedback</button>

    </form>

    <a href="dashboard.php" class="back-link">⬅ Back to Dashboard</a>

</div>


<!-- FOOTER -->

<footer>
    © 2026 Smart Agriculture Assistant & Farmer Support Portal
</footer>

</body>
</html>