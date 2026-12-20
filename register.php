<?php
include("db.php");

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(name,email,mobile,password)
            VALUES('$name','$email','$mobile','$password')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
                alert('Registration Successful!');
                window.location.href='login.php';
              </script>";
    }
    else
    {
        echo "<script>
                alert('Registration Failed!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Farmer Registration - AgriSmart</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    min-height:100vh;
    background:#eaf6ec;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* MAIN BOX */

.register-wrapper{
    width:950px;
    min-height:570px;
    background:white;
    border-radius:22px;
    overflow:hidden;
    display:flex;
    box-shadow:0 12px 35px rgba(0,0,0,0.15);
}

/* LEFT IMAGE */

.left-section{
    width:46%;
    position:relative;

    background-image:
        linear-gradient(
            rgba(15,90,40,0.62),
            rgba(15,90,40,0.62)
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

.logo{
    position:absolute;
    top:35px;
    left:40px;

    font-size:27px;
    font-weight:bold;
}

.left-section h1{
    font-size:36px;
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

/* RIGHT */

.right-section{
    width:54%;
    padding:45px 60px;

    display:flex;
    flex-direction:column;
    justify-content:center;
}

/* ICON */

.register-icon{
    width:58px;
    height:58px;

    background:#e5f5e7;
    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:29px;

    margin-bottom:12px;
}

/* HEADING */

.right-section h2{
    color:#204b2d;
    font-size:29px;
    margin-bottom:6px;
}

.subtitle{
    color:#777;
    font-size:13px;
    margin-bottom:22px;
}

/* FORM */

.form-group{
    margin-bottom:14px;
}

.form-group label{
    display:block;

    font-size:13px;
    font-weight:bold;

    color:#34463a;

    margin-bottom:6px;
}

.form-group input{
    width:100%;

    padding:12px 13px;

    border:1px solid #d1dfd3;
    border-radius:8px;

    outline:none;

    font-size:13px;

    background:#fafdfa;
}

.form-group input:focus{
    border-color:#21853f;

    box-shadow:
        0 0 0 3px rgba(33,133,63,0.10);
}

/* REGISTER BUTTON */

.register-btn{
    width:100%;

    padding:13px;

    border:none;
    border-radius:8px;

    background:#21853f;
    color:white;

    font-size:15px;
    font-weight:bold;

    cursor:pointer;

    margin-top:5px;

    transition:0.3s;
}

.register-btn:hover{
    background:#176b35;
}

/* LOGIN LINK */

.login-link{
    text-align:center;

    margin-top:17px;

    font-size:13px;
    color:#777;
}

.login-link a{
    color:#21853f;
    text-decoration:none;
    font-weight:bold;
}

.login-link a:hover{
    text-decoration:underline;
}

/* HOME */

.home-link{
    text-align:center;
    margin-top:14px;
}

.home-link a{
    text-decoration:none;
    color:#555;
    font-size:13px;
}

.home-link a:hover{
    color:#21853f;
}

/* MOBILE */

@media(max-width:750px){

    .register-wrapper{
        width:92%;
        flex-direction:column;
    }

    .left-section{
        width:100%;
        min-height:280px;
        padding:35px;
    }

    .right-section{
        width:100%;
        padding:35px;
    }

    .left-section h1{
        font-size:29px;
    }

}

</style>

</head>

<body>


<div class="register-wrapper">


    <!-- LEFT IMAGE -->

    <div class="left-section">

        <div class="logo">
            🌱 AgriSmart
        </div>

        <h1>
            Start Your<br>
            <span>Smart Farming</span>
            Journey
        </h1>

        <p>
            Create your farmer account and
            access smart agriculture tools
            designed to support better farming
            decisions.
        </p>

        <div class="farming-text">
            🌾 Smart Farming &nbsp; • &nbsp;
            🌱 Better Future
        </div>

    </div>


    <!-- RIGHT REGISTER -->

    <div class="right-section">

        <div class="register-icon">
                      👨‍🌾
        </div>

        <h2>Farmer Registration</h2>

        <p class="subtitle">
            Create your account to get started
        </p>


        <form method="POST">


            <!-- NAME -->

            <div class="form-group">

                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

            </div>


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


            <!-- MOBILE -->

            <div class="form-group">

                <label>Mobile Number</label>

                <input
                    type="tel"
                    name="mobile"
                    placeholder="Enter your mobile number"
                    required
                >

            </div>


            <!-- PASSWORD -->

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Create a password"
                    required
                >

            </div>


            <!-- BUTTON -->

            <button
                type="submit"
                name="register"
                class="register-btn"
            >
                Create Account →
            </button>


        </form>


        <!-- LOGIN -->

        <div class="login-link">

            Already have an account?
            <a href="login.php">Login</a>

        </div>


        <!-- HOME -->

        <div class="home-link">

            <a href="index.php">
                ← Back to Home
            </a>

        </div>

    </div>


</div>


</body>
</html>