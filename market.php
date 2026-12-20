<?php
include("db.php");

$result = "";

if(isset($_POST['search']))
{
    $crop = $_POST['crop'];

    $sql = "SELECT * FROM market_prices WHERE crop='$crop'";
    $query = mysqli_query($conn,$sql);

    if(mysqli_num_rows($query)>0)
    {
        $result = mysqli_fetch_assoc($query);
    }
}

/* Get all crop prices for chart */
$graph_sql = "SELECT crop, price FROM market_prices";
$graph_query = mysqli_query($conn,$graph_sql);

$market_data = [];

while($row = mysqli_fetch_assoc($graph_query))
{
    $market_data[] = $row;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Market Analysis</title>

<style>

body{
    margin:0;
    background:
        linear-gradient(rgba(20,70,35,0.55), rgba(20,70,35,0.55)),
        url("market.png");

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

.container{
    width:550px;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 12px black;
}

h2{
    text-align:center;
    color:green;
    margin-bottom:25px;
}

select,button{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:6px;
    box-sizing:border-box;
}

select{
    border:1px solid #aaa;
}

button{
    background:green;
    color:white;
    border:none;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#006400;
}


/* Market Details */

.result{
    margin-top:20px;
    background:#d4edda;
    padding:20px;
    border-radius:10px;
    font-size:18px;
    line-height:1.5;
}


/* Chart Button */

.chart-btn{
    background:#2e7d32;
    margin-top:20px;
}

.chart-btn:hover{
    background:#1b5e20;
}


/* Chart Box - Hidden by default */

.chart-box{
    display:none;
    margin-top:20px;
    padding:20px;
    background:#f8fff8;
    border-radius:10px;
    border:1px solid #c8e6c9;
}

.chart-title{
    text-align:center;
    color:green;
    font-size:20px;
    font-weight:bold;
    margin-bottom:25px;
}


/* Bar Chart */

.chart{
    display:flex;
    align-items:flex-end;
    justify-content:space-around;
    height:250px;
    border-bottom:2px solid #555;
    border-left:2px solid #555;
    padding:10px;
    box-sizing:border-box;
}

.bar-container{
    width:80px;
    height:100%;
    display:flex;
    flex-direction:column;
    justify-content:flex-end;
    align-items:center;
}

.bar{
    width:45px;
    background:green;
    border-radius:5px 5px 0 0;
    transition:0.3s;
}

.bar:hover{
    background:#006400;
}

.price{
    font-weight:bold;
    margin-bottom:5px;
}

.crop-name{
    margin-top:8px;
    font-weight:bold;
    font-size:14px;
    text-align:center;
}

a{
    text-decoration:none;
    color:green;
}

</style>

</head>


<body>

<div class="container">

<h2>📊 Crop Market Price Analysis</h2>


<!-- Crop Selection -->

<form method="POST">

<select name="crop" required>

<option value="">Select Crop</option>

<option value="Rice">Rice</option>

<option value="Wheat">Wheat</option>

<option value="Maize">Maize</option>

<option value="Groundnut">Groundnut</option>

</select>

<button type="submit" name="search">
🔍 Check Market
</button>

</form>


<?php

if($result!="")
{

?>

<!-- Market Details -->

<div class="result">

<b>🌾 Crop:</b>
<?php echo $result['crop']; ?>

<br><br>

<b>💰 Market Price:</b>
₹<?php echo $result['price']; ?> / Kg

<br><br>

<b>📈 Demand:</b>
<?php echo $result['demand']; ?>

<br><br>

<b>📍 Market:</b>
<?php echo $result['market']; ?>

</div>


<!-- Chart Show Button -->

<button type="button"
class="chart-btn"
onclick="showChart()">

📊 View Market Price Chart

</button>


<!-- Hidden Chart -->

<div class="chart-box" id="chartBox">

<div class="chart-title">
📈 Market Price Comparison
</div>

<div class="chart">

<?php

/* Find highest price */

$max_price = 0;

foreach($market_data as $data)
{
    if($data['price'] > $max_price)
    {
        $max_price = $data['price'];
    }
}


/* Create bars */

foreach($market_data as $data)
{

    if($max_price > 0)
    {
        $height = ($data['price'] / $max_price) * 200;
    }
    else
    {
        $height = 0;
    }

?>

<div class="bar-container">

<div class="price">
₹<?php echo $data['price']; ?>
</div>

<div class="bar"
style="height:<?php echo $height; ?>px;">
</div>

<div class="crop-name">
<?php echo $data['crop']; ?>
</div>

</div>

<?php

}

?>

</div>

</div>

<?php

}

?>


<br>

<center>

<a href="dashboard.php">
⬅ Back to Dashboard
</a>

</center>

</div>


<script>

function showChart()
{
    var chart = document.getElementById("chartBox");

    if(chart.style.display === "none" || chart.style.display === "")
    {
        chart.style.display = "block";
    }
    else
    {
        chart.style.display = "none";
    }
}

</script>

</body>

</html>