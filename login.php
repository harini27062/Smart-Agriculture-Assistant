<?php
include("db.php");

$message = "";

/* LOGIN */
if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $query = mysqli_query($conn, $sql);

    if(mysqli_num_rows($query) > 0)
    {
        echo "<script>
                alert('Login Successful!');
                window.location.href='dashboard.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Invalid Email or Password');
              </script>";
    }
}


/* FORGOT PASSWORD */
if(isset($_POST['reset']))
{
    $reset_email = $_POST['reset_email'];
    $new_password = $_POST['new_password'];

    $check_sql = "SELECT * FROM users WHERE email='$reset_email'";
    $check_query = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_query) > 0)
    {
        $update_sql = "UPDATE users 
                       SET password='$new_password' 
                       WHERE email='$reset_email'";

        if(mysqli_query($conn, $update_sql))
        {
            echo "<script>
                    alert('Password Changed Successfully! Please Login.');
                  </script>";
        }
        else
        {
            echo "<script>
                    alert('Password Reset Failed!');
                  </script>";
        }
    }
    else
    {
        echo "<script>
                alert('Email Address Not Found!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Farmer Login - AgriSmart</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    min-height:100vh;
    background:#eaf6ec;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* MAIN LOGIN BOX */

.login-wrapper{
    width:900px;
    min-height:540px;
    background:white;
    border-radius:22px;
    overflow:hidden;
    display:flex;
    box-shadow:0 12px 35px rgba(0,0,0,0.15);
}

/* LEFT IMAGE */

.left-section{
    width:48%;
    position:relative;
    background-image:
        linear-gradient(
            rgba(15,90,40,0.65),
            rgba(15,90,40,0.65)
        ),
        url("chat.jpeg");

    background-size:cover;
    background-position:center;

    color:white;
    padding:45px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

/* LEFT CONTENT */

.logo{
    position:absolute;
    top:35px;
    left:40px;
    font-size:27px;
    font-weight:bold;
}

.left-section h1{
    font-size:38px;
    line-height:1.2;
    margin-bottom:18px;
}

.left-section h1 span{
    color:#d9f5cf;
}

.left-section p{
    font-size:15px;
    line-height:1.7;
    max-width:330px;
    color:#f0f8f1;
}

.farming-text{
    margin-top:28px;
    background:rgba(255,255,255,0.18);
    padding:14px 18px;
    border-radius:10px;
    width:max-content;
    font-size:13px;
}

/* RIGHT SECTION */

.right-section{
    width:52%;
    padding:55px 65px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

/* ICON */

.login-icon{
    width:62px;
    height:62px;
    background:#e5f5e7;
    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:30px;
    margin-bottom:15px;
}

/* HEADING */

.right-section h2{
    color:#204b2d;
    font-size:30px;
    margin-bottom:7px;
}

.subtitle{
    color:#777;
    font-size:14px;
    margin-bottom:28px;
}

/* INPUT */

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    font-size:14px;
    font-weight:bold;
    color:#34463a;
    margin-bottom:8px;
}

.form-group input{
    width:100%;
    padding:14px;

    border:1px solid #d1dfd3;
    border-radius:8px;

    outline:none;
    font-size:14px;
    background:#fafdfa;
}

.form-group input:focus{
    border-color:#21853f;

    box-shadow:
        0 0 0 3px rgba(33,133,63,0.10);
}

/* LOGIN BUTTON */

.login-btn{
    width:100%;
    padding:14px;

    border:none;
    border-radius:8px;

    background:#21853f;
    color:white;

    font-size:16px;
    font-weight:bold;

    cursor:pointer;
    transition:0.3s;
}

.login-btn:hover{
    background:#176b35;
}


/* FORGOT PASSWORD */

.forgot{
    text-align:right;
    margin-top:10px;
    margin-bottom:15px;
}

.forgot a{
    color:#3b9b7a;
    text-decoration:none;
    font-size:14px;
    cursor:pointer;
}

.forgot a:hover{
    text-decoration:underline;
}


/* FORGOT PASSWORD BOX */

#forgotBox{
    display:none;
}

.forgot-title{
    color:#204b2d;
    font-size:30px;
    font-weight:bold;
    margin-bottom:8px;
}

.reset-btn{
    width:100%;
    padding:14px;

    border:none;
    border-radius:8px;

    background:#21853f;
    color:white;

    font-size:16px;
    font-weight:bold;

    cursor:pointer;
}

.reset-btn:hover{
    background:#176b35;
}

.back-login{
    text-align:center;
    margin-top:18px;
}

.back-login a{
    color:#21853f;
    text-decoration:none;
    font-size:14px;
    cursor:pointer;
}

.back-login a:hover{
    text-decoration:underline;
}


/* REGISTER */

.register-link{
    text-align:center;
    margin-top:22px;

    font-size:14px;
    color:#777;
}

.register-link a{
    color:#21853f;
    text-decoration:none;
    font-weight:bold;
}

.register-link a:hover{
    text-decoration:underline;
}


/* HOME */

.home-link{
    text-align:center;
    margin-top:18px;
}

.home-link a{
    text-decoration:none;
    color:#555;
    font-size:14px;
}

.home-link a:hover{
    color:#21853f;
}


/* RESPONSIVE */

@media(max-width:750px){

    .login-wrapper{
        width:92%;
        flex-direction:column;
    }

    .left-section{
        width:100%;
        min-height:300px;
        padding:35px;
    }

    .right-section{
        width:100%;
        padding:35px;
    }

    .left-section h1{
        font-size:30px;
    }

}

</style>


<script>

/* SHOW FORGOT PASSWORD */

function showForgot()
{
    document.getElementById("loginBox").style.display = "none";
    document.getElementById("forgotBox").style.display = "block";
}


/* BACK TO LOGIN */

function showLogin()
{
    document.getElementById("forgotBox").style.display = "none";
    document.getElementById("loginBox").style.display = "block";
}

</script>

</head>

<body>


<div class="login-wrapper">


    <!-- LEFT IMAGE SECTION -->

    <div class="left-section">

        <div class="logo">
            🌱 AgriSmart
        </div>

        <h1>
            Welcome Back,<br>
            <span>Farmer!</span>
        </h1>

        <p>
            Access smart farming tools and make
            better decisions for your crops with
            AgriSmart.
        </p>

        <div class="farming-text">
            🌾 Smart Farming &nbsp; • &nbsp;
            🌱 Better Decisions
        </div>

    </div>


    <!-- RIGHT SECTION -->

    <div class="right-section">


        <!-- LOGIN BOX -->

        <div id="loginBox">

            <div class="login-icon">
                👨‍🌾
            </div>

            <h2>Farmer Login</h2>

            <p class="subtitle">
                Login to access your smart agriculture dashboard
            </p>


            <form method="POST">


                <!-- EMAIL -->

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >

                </div>


                <!-- PASSWORD -->

                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <!-- LOGIN -->

                <button
                    type="submit"
                    name="login"
                    class="login-btn"
                >
                    Login →
                </button>


            </form>


            <!-- FORGOT PASSWORD LINK -->

            <div class="forgot">

                <a onclick="showForgot()">
                    Forgot Password?
                </a>

            </div>


            <!-- REGISTER -->

            <div class="register-link">

                Don't have an account?
                <a href="register.php">Register</a>

            </div>


            <!-- HOME -->

            <div class="home-link">

                <a href="index.php">
                    ← Back to Home
                </a>

            </div>

        </div>


        <!-- FORGOT PASSWORD BOX -->

        <div id="forgotBox">

            <div class="login-icon">
                🔐
            </div>

            <div class="forgot-title">
                Forgot Password?
            </div>

            <p class="subtitle">
                Reset your AgriSmart account password
            </p>


            <form method="POST">


                <!-- EMAIL -->

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="reset_email"
                        placeholder="Enter your registered email"
                        required
                    >

                </div>


                <!-- NEW PASSWORD -->

                <div class="form-group">

                    <label>New Password</label>

                    <input
                        type="password"
                        name="new_password"
                        placeholder="Enter new password"
                        required
                    >

                </div>


                <!-- RESET BUTTON -->

                <button
                    type="submit"
                    name="reset"
                    class="reset-btn"
                >
                    Reset Password
                </button>


            </form>


            <!-- BACK TO LOGIN -->

            <div class="back-login">

                <a onclick="showLogin()">
                    ← Back to Login
                </a>

            </div>

        </div>


    </div>

</div>


</body>
</html>