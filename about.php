<!DOCTYPE html>
<html>
<head>

<title>About Us - Smart Agriculture</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:
    linear-gradient(rgba(232,245,233,0.82),rgba(232,245,233,0.82)),
    url("farm-bg.jpg");
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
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
}

.navbar a:hover{
    color:#8bc34a;
}


/* MAIN BOX */

.container{
    width:75%;
    max-width:1150px;
    min-height:700px;
    margin:60px auto;
    background:rgba(255,255,255,0.96);
    border-radius:22px;
    padding:50px 60px;
    text-align:center;
    box-shadow:0 8px 30px rgba(0,0,0,0.15);
}


/* TITLE */

h1{
    color:#145c2a;
    font-size:52px;
    margin-bottom:15px;
}

.leaf{
    font-size:45px;
    color:#4caf50;
}

.line{
    width:110px;
    height:5px;
    background:#8bc34a;
    border-radius:10px;
    margin:15px auto 35px;
}


/* CONTENT */

.content{
    max-width:850px;
    margin:auto;
}

.content p{
    color:#34495e;
    font-size:20px;
    line-height:1.8;
    margin-bottom:25px;
}

.content b{
    color:#145c2a;
}


/* FARMER IMAGE */

.farmer-image{
    position:absolute;
    left:12%;
    margin-top:20px;
    width:280px;
    height:430px;
    object-fit:cover;
    border-radius:0 180px 180px 0;
}


/* INFORMATION BOX */

.info{
    width:65%;
    margin:40px auto 30px;
    padding:20px;
    background:#e8f5e9;
    border-radius:30px;
    color:#145c2a;
    font-size:20px;
    font-weight:bold;
}


/* BUTTON */

.back{
    display:inline-block;
    margin-top:15px;
    padding:15px 35px;
    background:#145c2a;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-size:17px;
    font-weight:bold;
    transition:0.3s;
}

.back:hover{
    background:#2e7d32;
    transform:scale(1.05);
}


/* FOOTER */

footer{
    background:#145c2a;
    color:white;
    text-align:center;
    padding:25px;
    font-size:16px;
}


/* MOBILE */

@media(max-width:900px){

    .navbar{
        padding:0 4%;
    }

    .navbar a{
        margin-left:12px;
        font-size:14px;
    }

    .container{
        width:90%;
        padding:35px 20px;
    }

    h1{
        font-size:38px;
    }

    .content p{
        font-size:16px;
    }

    .farmer-image{
        display:none;
    }

    .info{
        width:90%;
        font-size:16px;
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

    <div class="leaf">🌿</div>

    <h1>About Us</h1>

    <div class="line"></div>


    <div class="content">

        <p>
            <b>Smart Agriculture Assistant & Farmer Support Portal</b>
            is a simple digital platform designed to provide essential
            agricultural information to farmers in one place.
        </p>

        <p>
            Our portal helps farmers with
            <b>crop recommendations, weather information,
            fertilizer guidance, crop calendar, market analysis
            and government schemes.</b>
        </p>


        <div class="info">

            🌱 Smart Information
            &nbsp;&nbsp; | &nbsp;&nbsp;
            🌾 Better Farming

        </div>


        <a href="index.php" class="back">
            ⬅ Back to Home
        </a>

    </div>

</div>


<!-- FOOTER -->

<footer>

    © 2026 Smart Agriculture Assistant & Farmer Support Portal

</footer>


</body>
</html>