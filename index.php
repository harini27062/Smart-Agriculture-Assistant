<!DOCTYPE html>
<html>
<head>

<title>AgriSmart - Smart Agriculture</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f5faf6;
    color:#26352b;
}

/* NAVBAR */

.navbar{
    height:75px;
    background:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 7%;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-icon{
    font-size:38px;
}

.logo h2{
    color:#1d6b35;
    font-size:25px;
}

.logo p{
    font-size:11px;
    color:#777;
}

.nav-links{
    display:flex;
    align-items:center;
    gap:35px;
}

.nav-links a{
    text-decoration:none;
    color:#26352b;
    font-weight:bold;
    font-size:14px;
}

.nav-links a:hover{
    color:#21853f;
}

.btn{
    padding:11px 22px;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;
}

.register{
    background:#21853f;
    color:white !important;
}

.login{
    border:1px solid #21853f;
    color:#21853f !important;
}

/* HERO */

.hero{
    min-height:440px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:55px 7%;
    background:linear-gradient(
        120deg,
        #eaf9e8,
        #2a993e
    );
}

.hero-content{
    width:46%;
}

.small-title{
    display:inline-block;
    background:#e2f3e4;
    color:#3c8d45;
    padding:8px 15px;
    border-radius:20px;
    font-size:14px;
    font-weight:bold;
    margin-bottom:18px;
}

.hero h1{
    font-size:48px;
    line-height:1.15;
    color:#174d2b;
    margin-bottom:15px;
}

.hero h2{
    color:#238542;
    font-size:22px;
    margin-bottom:18px;
}

.hero p{
    color:#555;
    font-size:16px;
    line-height:1.7;
    max-width:570px;
}

.hero-buttons{
    margin-top:25px;
}

.get-started{
    display:inline-block;
    background:#21853f;
    color:white;
    padding:13px 27px;
    border-radius:7px;
    text-decoration:none;
    font-weight:bold;
    margin-right:10px;
}

.learn{
    display:inline-block;
    border:1px solid #21853f;
    color:#21853f;
    padding:12px 27px;
    border-radius:7px;
    text-decoration:none;
    font-weight:bold;
}

/* HERO IMAGE */

.hero-image{
    width:47%;
}

.hero-image img{
    width:100%;
    height:350px;
    object-fit:cover;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
}

/* FEATURES */

.features{
    padding:45px 7%;
    background:white;
}

.section-heading{
    text-align:center;
    margin-bottom:30px;
}

.section-heading h2{
    font-size:30px;
    color:#26352b;
}

.section-heading span{
    color:#21853f;
}

.section-heading p{
    color:#777;
    margin-top:8px;
}

.feature-container{
    display:grid;
    grid-template-columns:repeat(6,1fr);
    gap:15px;
}

.feature{
    background:#fbfefb;
    border:1px solid #dcebdc;
    border-radius:12px;
    padding:22px 12px;
    text-align:center;
    min-height:190px;
}

.feature-icon{
    width:58px;
    height:58px;
    margin:0 auto 15px;
    border-radius:50%;
    background:#e9f6e9;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
}

.feature h3{
    font-size:15px;
    margin-bottom:10px;
    color:#26352b;
}

.feature p{
    font-size:12px;
    line-height:1.6;
    color:#666;
}

/* FOOTER */

.footer{
    background:#155d2d;
    color:white;
    padding:35px 7% 15px;
}

.footer-container{
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1fr;
    gap:35px;
}

.footer h2{
    margin-bottom:10px;
}

.footer h3{
    margin-bottom:12px;
    font-size:16px;
}

.footer p{
    font-size:13px;
    line-height:1.7;
    color:#d8eadb;
}

.footer a{
    display:block;
    text-decoration:none;
    color:#d8eadb;
    font-size:13px;
    margin:8px 0;
}

.footer a:hover{
    color:white;
}

.copyright{
    border-top:1px solid rgba(255,255,255,0.2);
    margin-top:25px;
    padding-top:15px;
    text-align:center;
    font-size:12px;
    color:#d8eadb;
}

/* RESPONSIVE */

@media(max-width:1000px){

    .feature-container{
        grid-template-columns:repeat(3,1fr);
    }

    .hero{
        gap:30px;
    }

}

@media(max-width:750px){

    .nav-links{
        gap:10px;
    }

    .nav-links a:not(.btn){
        display:none;
    }

    .hero{
        flex-direction:column;
    }

    .hero-content,
    .hero-image{
        width:100%;
    }

    .hero h1{
        font-size:38px;
    }

    .feature-container{
        grid-template-columns:repeat(2,1fr);
    }

    .footer-container{
        grid-template-columns:1fr 1fr;
    }

}

</style>

</head>

<body>


<!-- NAVBAR -->

<div class="navbar">

    <div class="logo">

        <div class="logo-icon">🌱</div>

        <div>
            <h2>AgriSmart</h2>
            <p>Smart Farming, Better Tomorrow</p>
        </div>

    </div>


    <div class="nav-links">

        <a href="index.php">Home</a>

        <a href="about.php">About Us</a>

        <a href="service.php">Services</a>

        <a href="contact.php">Contact Us</a>

        <a href="register.php" class="btn register">
            Register
        </a>

        <a href="login.php" class="btn login">
            Login
        </a>

    </div>

</div>


<!-- HERO SECTION -->

<section class="hero">

    <div class="hero-content">

        <div class="small-title">
            🌱 Welcome to AgriSmart
        </div>

        <h1>
            AI-Based Smart<br>
            Agriculture Assistant
        </h1>

        <h2>
            Smart Farming, Better Decisions
        </h2>

        <p>
            A smart farming support portal designed to help
            farmers with crop recommendations, weather
            information, fertilizer suggestions, crop calendar,
            market analysis and government schemes.
        </p>


        <div class="hero-buttons">

            <a href="register.php" class="get-started">
                Get Started →
            </a>

            <a href="about.php" class="learn">
                🌱 Learn More
            </a>

        </div>

    </div>


    <div class="hero-image">

        <img src="img.jpeg" alt="Smart Agriculture">

    </div>

</section>


<!-- FEATURES -->

<section class="features">

    <div class="section-heading">

        <h2>
            Our Key <span>Features</span>
        </h2>

        <p>
            Smart tools designed to support better farming decisions
        </p>

    </div>


    <div class="feature-container">


        <!-- 1 -->

        <div class="feature">

            <div class="feature-icon">
                🌱
            </div>

            <h3>
                Crop Recommendation
            </h3>

            <p>
                Get suitable crop suggestions
                based on soil and environment.
            </p>

        </div>


        <!-- 2 -->

        <div class="feature">

            <div class="feature-icon">
                ☁️
            </div>

            <h3>
                Weather Information
            </h3>

            <p>
                Get weather updates for
                better farming decisions.
            </p>

        </div>


        <!-- 3 -->

        <div class="feature">

            <div class="feature-icon">
                🧪
            </div>

            <h3>
                Fertilizer Suggestion
            </h3>

            <p>
                Find suitable fertilizers
                for better crop growth.
            </p>

        </div>


        <!-- 4 -->

        <div class="feature">

            <div class="feature-icon">
                📅
            </div>

            <h3>
                Crop Calendar
            </h3>

            <p>
                Plan farming activities
                according to the season.
            </p>

        </div>


        <!-- 5 -->

        <div class="feature">

            <div class="feature-icon">
                📊
            </div>

            <h3>
                Market Analysis
            </h3>

            <p>
                Check market prices and
                make better selling decisions.
            </p>

        </div>


        <!-- 6 -->

        <div class="feature">

            <div class="feature-icon">
                🏛️
            </div>

            <h3>
                Government Schemes
            </h3>

            <p>
                Explore useful agricultural
                government schemes.
            </p>

        </div>


    </div>

</section>


<!-- FOOTER -->

<footer class="footer">

    <div class="footer-container">


        <div>

            <h2>🌱 AgriSmart</h2>

            <p>
                Empowering farmers with technology
                for a smarter and greener future.
            </p>

            <p>
                🌱 Smart Farming • Better Tomorrow
            </p>

        </div>


        <div>

            <h3>Quick Links</h3>

            <a href="index.php">Home</a>

            <a href="about.php">About Us</a>

            <a href="login.php">Login</a>

            <a href="register.php">Register</a>

        </div>


        <div>

            <h3>Our Services</h3>

            <a href="#">Crop Recommendation</a>

            <a href="#">Weather Information</a>

            <a href="#">Fertilizer Suggestion</a>

            <a href="#">Market Analysis</a>

        </div>


        <div>

            <h3>Contact Us</h3>

            <p>
                📧 Email: info@agrismart.com
            </p>

            <p>
                📞 Phone: +91 98765 43210
            </p>

            <p>
                📍 Location: India
            </p>

        </div>


    </div>


    <div class="copyright">

        © 2026 AgriSmart. All Rights Reserved.

    </div>

</footer>


</body>
</html>