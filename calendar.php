<?php
$result="";

if(isset($_POST['submit']))
{
    $crop=$_POST['crop'];

    switch($crop)
    {
        case "Rice":
            $result="🌾 Rice\n\nSowing: June - July\nHarvest: October - November";
            break;

        case "Wheat":
            $result="🌾 Wheat\n\nSowing: November - December\nHarvest: March - April";
            break;

        case "Maize":
            $result="🌽 Maize\n\nSowing: June - July\nHarvest: September - October";
            break;

        case "Groundnut":
            $result="🥜 Groundnut\n\nSowing: June - July\nHarvest: October";
            break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Crop Calendar</title>

<style>
body{
    margin:0;
    background:
        linear-gradient(rgba(20,70,35,0.55), rgba(20,70,35,0.55)),
        url("calendar.png");

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}
.container{
    width:450px;
    margin:60px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px black;
}
h2{
    text-align:center;
    color:green;
}
select,button{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    background:green;
    color:white;
    border:none;
}
.result{
    background:#d4edda;
    color:green;
    padding:15px;
    border-radius:5px;
    white-space:pre-line;
}
</style>

</head>
<body>

<div class="container">

<h2>📅 Crop Calendar</h2>

<form method="POST">

<select name="crop" required>
<option value="">Select Crop</option>
<option>Rice</option>
<option>Wheat</option>
<option>Maize</option>
<option>Groundnut</option>
</select>

<button type="submit" name="submit">View Calendar</button>

</form>

<?php
if($result!="")
{
    echo "<div class='result'>$result</div>";
}
?>

<br>
<center>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</center>

</div>

</body>
</html>