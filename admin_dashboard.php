<?php

// DATABASE CONNECTION
$conn = mysqli_connect("localhost:3307", "root", "", "smart_agriculture");


// TOTAL FARMERS COUNT
$sql = "SELECT COUNT(*) AS total FROM users";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$total_farmers = $row['total'];


// TOTAL FEEDBACK COUNT
$sql = "SELECT COUNT(*) AS total FROM feedback";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$total_feedback = $row['total'];


// TOTAL GOVERNMENT SCHEMES COUNT
$sql = "SELECT COUNT(*) AS total FROM schemes";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$total_schemes = $row['total'];

?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard - Smart Agriculture</title>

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
            width:230px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#164d2b;
            color:white;
            padding:25px 15px;
        }


        .logo{
            text-align:center;
            font-size:24px;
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
            padding:13px 12px;
            margin:7px 0;
            border-radius:8px;
            font-size:15px;
        }


        .menu a:hover{
            background:#286c3d;
        }


        /* MAIN CONTENT */

        .main{
            margin-left:230px;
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
            margin-bottom:30px;
        }


        .topbar h1{
            color:#26352b;
            font-size:28px;
        }


        .admin{
            color:#238b45;
            font-weight:bold;
        }


        /* STATISTICS CARDS */

        .cards{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:20px;
        }


        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            text-align:center;
            box-shadow:0 3px 12px rgba(0,0,0,0.08);
            transition:0.3s;
        }


        .card:hover{
            transform:translateY(-5px);
        }


        .icon{
            font-size:38px;
            margin-bottom:12px;
        }


        .card h3{
            color:#26352b;
            font-size:17px;
            margin-bottom:10px;
        }


        .number{
            font-size:28px;
            font-weight:bold;
            color:#238b45;
        }


        /* MANAGEMENT SECTION */

        .section-title{
            margin-top:40px;
            margin-bottom:18px;
            color:#26352b;
            font-size:22px;
        }


        .manage-section{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        }


        .manage-card{
            background:white;
            padding:25px;
            border-radius:14px;
            text-align:center;
            box-shadow:0 3px 12px rgba(0,0,0,0.08);
            transition:0.3s;
        }


        .manage-card:hover{
            transform:translateY(-5px);
        }


        .manage-card h3{
            color:#238b45;
            margin:12px 0;
        }


        .manage-card p{
            color:#666;
            font-size:14px;
            line-height:1.6;
            margin-bottom:18px;
        }


        .btn{
            display:inline-block;
            background:#238b45;
            color:white;
            text-decoration:none;
            padding:10px 22px;
            border-radius:6px;
            font-size:14px;
        }


        .btn:hover{
            background:#176c34;
        }


        /* RESPONSIVE */

        @media(max-width:1000px){

            .cards{
                grid-template-columns:repeat(2,1fr);
            }

            .manage-section{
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
            .manage-section{
                grid-template-columns:1fr;
            }

            .topbar h1{
                font-size:20px;
            }

        }

    </style>

</head>


<body>


<!-- SIDEBAR -->

<div class="sidebar">


    <!-- LOGO -->

    <div class="logo">

        👨‍💼 Admin<br>

        <span>Smart Agriculture</span>

    </div>


    <!-- MENU -->

    <div class="menu">


        <a href="admin_dashboard.php">

            📊 Dashboard Overview

        </a>


        <a href="farmers.php">

            👨‍🌾 Manage Farmers

        </a>


        <a href="manage_schemes.php">

            🏛️ Manage Government Schemes

        </a>


        <a href="admin_feedback.php">

            📝 View Feedback

        <a href="manage_market_prices.php">
            📈 Market Analysis

</a>


        <a href="logout.php">

            🚪 Logout

        </a>


    </div>


</div>


<!-- MAIN CONTENT -->

<div class="main">


    <!-- TOP BAR -->

    <div class="topbar">


        <h1>📊 Admin Dashboard</h1>


        <div class="admin">

            👨‍💼 Welcome Admin

        </div>


    </div>


    <!-- STATISTICS CARDS -->

    <div class="cards">


        <!-- TOTAL FARMERS -->

        <div class="card">

            <div class="icon">

                👨‍🌾

            </div>


            <h3>Total Farmers</h3>


            <div class="number">

                <?php echo $total_farmers; ?>

            </div>


        </div>


        <!-- GOVERNMENT SCHEMES -->

        <div class="card">

            <div class="icon">

                🏛️

            </div>


            <h3>Government Schemes</h3>


            <div class="number">

                <?php echo $total_schemes; ?>

            </div>


        </div>


        <!-- TOTAL FEEDBACK -->

        <div class="card">

            <div class="icon">

                📝

            </div>


            <h3>Total Feedback</h3>


            <div class="number">

                <?php echo $total_feedback; ?>

            </div>


        </div>


        <!-- ACTIVE SERVICES -->

        <div class="card">

            <div class="icon">

                🌱

            </div>


            <h3>Active Services</h3>


            <div class="number">

                6

            </div>


        </div>


    </div>


    <!-- MANAGEMENT PANEL -->

    <h2 class="section-title">

        ⚙️ Management Panel

    </h2>


    <div class="manage-section">


        <!-- MANAGE FARMERS -->

        <div class="manage-card">


            <div class="icon">

                👨‍🌾

            </div>


            <h3>Manage Farmers</h3>


            <p>

                View and manage registered farmer
                details in the system.

            </p>


            <a href="farmers.php" class="btn">

                Manage Farmers

            </a>


        </div>


        <!-- MANAGE SCHEMES -->

        <div class="manage-card">


            <div class="icon">

                🏛️

            </div>


            <h3>Manage Government Schemes</h3>


            <p>

                Add, edit and delete government
                schemes for farmers.

            </p>


            <a href="manage_schemes.php" class="btn">

                Manage Schemes

            </a>


        </div>


        <!-- VIEW FEEDBACK -->

        <div class="manage-card">


            <div class="icon">

                📝

            </div>


            <h3>View Feedback</h3>


            <p>

                View feedback and suggestions
                submitted by farmers.

            </p>


            <a href="admin_feedback.php" class="btn">

                View Feedback

            </a>
            

        </div>


    </div>


</div>


</body>

</html>