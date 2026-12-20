<?php

// ===============================
// DATABASE CONNECTION
// ===============================

$conn = mysqli_connect(
    "localhost:3307",
    "root",
    "",
    "smart_agriculture"
);

if(!$conn)
{
    die("Database Connection Failed: " . mysqli_connect_error());
}


// ===============================
// UPDATE MARKET PRICE
// ===============================

if(isset($_POST['update']))
{
    $id = $_POST['id'];
    $price = $_POST['price'];
    $demand = $_POST['demand'];
    $market = $_POST['market'];

    $sql = "UPDATE market_prices
            SET price='$price',
                demand='$demand',
                market='$market'
            WHERE id='$id'";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>
                alert('Market Price Updated Successfully!');
                window.location='manage_market_prices.php';
              </script>";
    }
    else
    {
        echo "Update Error: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Market Prices</title>

<style>

*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family:Arial,sans-serif;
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
    padding:30px;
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


/* TABLE BOX */

.box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 12px rgba(0,0,0,0.08);
    overflow-x:auto;
}

.box h2{
    color:#238b45;
    margin-bottom:20px;
}


/* TABLE */

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#164d2b;
    color:white;
    padding:14px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f1f8f2;
}


/* INPUT */

input,
select{
    padding:8px;
    border:1px solid #aaa;
    border-radius:5px;
    width:130px;
}


/* UPDATE BUTTON */

.update-btn{
    background:#238b45;
    color:white;
    border:none;
    padding:9px 15px;
    border-radius:6px;
    cursor:pointer;
}

.update-btn:hover{
    background:#176c34;
}


/* BACK BUTTON */

.back{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#238b45;
    font-weight:bold;
}

</style>

</head>


<body>


<!-- ===============================
     SIDEBAR
================================ -->

<div class="sidebar">

    <div class="logo">

        👨‍💼 Admin<br>

        <span>Smart Agriculture</span>

    </div>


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


        <a href="manage_market_prices.php">

            📈 Manage Market Prices

        </a>


        <a href="admin_feedback.php">

            📝 View Feedback

        </a>


        <a href="logout.php">

            🚪 Logout

        </a>

    </div>

</div>



<!-- ===============================
     MAIN CONTENT
================================ -->

<div class="main">


    <!-- TOP BAR -->

    <div class="topbar">

        <h1>

            📈 Manage Market Prices

        </h1>


        <div class="admin">

            👨‍💼 Welcome Admin

        </div>

    </div>



    <!-- MARKET PRICE TABLE -->

    <div class="box">

        <h2>

            🌾 Crop Market Price Details

        </h2>


        <table>

            <tr>

                <th>Crop</th>

                <th>Price / Kg</th>

                <th>Demand</th>

                <th>Market</th>

                <th>Action</th>

            </tr>


            <?php

            // GET MARKET DATA FROM DATABASE

            $sql = "SELECT * FROM market_prices";

            $result = mysqli_query($conn, $sql);


            if(mysqli_num_rows($result) > 0)
            {

                while($row = mysqli_fetch_assoc($result))
                {

            ?>


            <tr>

                <form method="POST">


                    <!-- CROP -->

                    <td>

                        <b>

                            <?php echo $row['crop']; ?>

                        </b>

                    </td>


                    <!-- PRICE -->

                    <td>

                        <input
                            type="number"
                            name="price"
                            value="<?php echo $row['price']; ?>"
                            required
                        >

                    </td>


                    <!-- DEMAND -->

                    <td>

                        <select name="demand">

                            <option value="High"
                            <?php
                            if($row['demand']=="High")
                            {
                                echo "selected";
                            }
                            ?>>

                                High

                            </option>


                            <option value="Medium"
                            <?php
                            if($row['demand']=="Medium")
                            {
                                echo "selected";
                            }
                            ?>>

                                Medium

                            </option>


                            <option value="Low"
                            <?php
                            if($row['demand']=="Low")
                            {
                                echo "selected";
                            }
                            ?>>

                                Low

                            </option>

                        </select>

                    </td>


                    <!-- MARKET -->

                    <td>

                        <input
                            type="text"
                            name="market"
                            value="<?php echo $row['market']; ?>"
                            required
                        >

                    </td>


                    <!-- UPDATE -->

                    <td>

                        <input
                            type="hidden"
                            name="id"
                            value="<?php echo $row['id']; ?>"
                        >


                        <button
                            type="submit"
                            name="update"
                            class="update-btn"
                        >

                            Update

                        </button>

                    </td>


                </form>

            </tr>


            <?php

                }

            }
            else
            {

            ?>

            <tr>

                <td colspan="5">

                    No Market Data Found

                </td>

            </tr>

            <?php

            }

            ?>

        </table>


        <a
            href="admin_dashboard.php"
            class="back"
        >

            ⬅ Back to Dashboard

        </a>

    </div>

</div>


</body>

</html>