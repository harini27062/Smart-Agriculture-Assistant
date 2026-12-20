<!DOCTYPE html>
<html>
<head>
    <title>Farmer Dashboard</title>

    <style>
        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
            font-family:Arial, sans-serif;
        }

        body{
            background:#eef5ef;
        }

        /* SIDEBAR */
        .sidebar{
            width:220px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#164d2b;
            color:white;
            padding:25px 15px;
            overflow-y:auto;
            overflow-x:hidden;
        }

        .logo{
            text-align:center;
            font-size:25px;
            font-weight:bold;
            margin-bottom:45px;
        }

        .logo span{
            color:#b7df65;
        }

        .menu a{
            display:block;
            color:white;
            text-decoration:none;
            padding:13px 10px;
            margin:7px 0;
            border-radius:8px;
            font-size:15px;
        }

        .menu a:hover{
            background:#286c3d;
        }

        /* MAIN CONTENT */
        .main{
            margin-left:220px;
            padding:25px;
        }

        /* TOP BAR */
        .topbar{
            background:white;
            padding:20px 25px;
            border-radius:12px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 3px 10px rgba(0,0,0,0.08);
            margin-bottom:28px;
        }

        .topbar h1{
            color:#26352b;
            font-size:30px;
        }

        .welcome{
            font-weight:bold;
            color:#26352b;
        }

        /* MODULE CARDS */
        .cards{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }

        .card{
            background:white;
            min-height:175px;
            border-radius:15px;
            padding:25px;
            text-align:center;
            box-shadow:0 3px 12px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .icon{
            font-size:42px;
            margin-bottom:12px;
        }

        .card h2{
            font-size:18px;
            color:#26352b;
            margin-bottom:18px;
        }

        .open-btn{
            display:inline-block;
            background:#238b45;
            color:white;
            text-decoration:none;
            padding:9px 25px;
            border-radius:6px;
            font-size:14px;
        }

        .open-btn:hover{
            background:#176c34;
        }

        /* EXTRA INFORMATION */
        .section-title{
            margin-top:35px;
            margin-bottom:15px;
            color:#26352b;
            font-size:22px;
        }

        .info-section{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }

        .info-card{
            background:white;
            padding:22px;
            border-radius:14px;
            box-shadow:0 3px 12px rgba(0,0,0,0.08);
        }

        .info-card h3{
            color:#238b45;
            margin-bottom:12px;
            font-size:18px;
        }

        .info-card p{
            color:#555;
            line-height:1.6;
            font-size:14px;
        }

        .highlight{
            font-size:25px;
            font-weight:bold;
            color:#26352b;
            margin:8px 0;
        }

        /* RESPONSIVE */
        @media(max-width:900px){
            .cards,
            .info-section{
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:650px){
            .sidebar{
                width:180px;
            }

            .main{
                margin-left:180px;
            }

            .cards,
            .info-section{
                grid-template-columns:1fr;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        🌱 Smart<br>
        <span>Agriculture</span>
    </div>

    <div class="menu">

        <a href="dashboard.php">🏠 Dashboard</a>

        <a href="crop.php">
            🌱 Crop Recommendation
        </a>

        <a href="weather.php">
            ☁️ Weather Information
        </a>

        <a href="fertilizer.php">
            🧪 Fertilizer
        </a>

        <a href="crop_calendar.php">
            📅 Crop Calendar
        </a>

        <a href="market.php">
            📊 Market Analysis
        </a>

        <a href="scheme.php">
            🏛️ Government Schemes
        </a>

        <a href="about.php">
            ℹ️ About Us
        </a>

        <a href="feedback.php">
            📝 Feedback
        </a>

        <a href="logout.php">
            🚪 Logout
        </a>

    </div>
</div>


<!-- MAIN -->
<div class="main">

    <!-- TOP BAR -->
    <div class="topbar">

        <h1>👨‍🌾 Farmer Dashboard</h1>

        <div class="welcome">
            🌱 Welcome Farmer
        </div>

    </div>


    <!-- MAIN MODULES -->
    <div class="cards">

        <!-- Crop -->
        <div class="card">

            <div class="icon">🌱</div>

            <h2>Crop Recommendation</h2>

            <a href="crop.php"
               class="open-btn">
                Open
            </a>

        </div>


        <!-- Weather -->
        <div class="card">

            <div class="icon">☁️</div>

            <h2>Weather Information</h2>

            <a href="weather.php"
               class="open-btn">
                Open
            </a>

        </div>


        <!-- Fertilizer -->
        <div class="card">

            <div class="icon">🧪</div>

            <h2>Fertilizer</h2>

            <a href="fertilizer.php"
               class="open-btn">
                Open
            </a>

        </div>


        <!-- Calendar -->
        <div class="card">

            <div class="icon">📅</div>

            <h2>Crop Calendar</h2>

            <a href="calendar.php"
               class="open-btn">
                Open
            </a>

        </div>


        <!-- Market -->
        <div class="card">

            <div class="icon">📈</div>

            <h2>Market Analysis</h2>

            <a href="market.php"
               class="open-btn">
                Open
            </a>

        </div>


        <!-- Government -->
        <div class="card">

            <div class="icon">🏛️</div>

            <h2>Government Schemes</h2>

            <a href="scheme.php"
               class="open-btn">
                Open
            </a>

        </div>

    </div>


    <!-- EXTRA INFORMATION -->
    <h2 class="section-title">
        🌾 Today's Farming Highlights
    </h2>

    <div class="info-section">

        <!-- Weather -->
        <div class="info-card">

            <h3>☀️ Today's Weather</h3>

            <div class="highlight">
                32°C
            </div>

            <p>
                Sunny weather is suitable for
                regular field activities.
            </p>

        </div>


        <!-- Farming Tip -->
        <div class="info-card">

            <h3>🌱 Farming Tip</h3>

            <p>
                Choose crops according to soil
                condition, season and available
                water resources for better yield.
            </p>

        </div>


        <!-- Market -->
        <div class="info-card">

            <h3>📊 Market Update</h3>

            <div class="highlight">
                Check Prices
            </div>

            <p>
                View current crop market prices
                before selling your produce.
            </p>

        </div>

    </div>

</div>

</body>
</html