<?php
$result="";

if(isset($_POST['submit']))
{
    $crop=$_POST['crop'];

    if($crop=="Rice")
        $result="🌾 Recommended Fertilizer: Urea + DAP";
    elseif($crop=="Wheat")
        $result="🌾 Recommended Fertilizer: NPK 20:20:20";
    elseif($crop=="Maize")
        $result="🌽 Recommended Fertilizer: Nitrogen Fertilizer";
    elseif($crop=="Groundnut")
        $result="🥜 Recommended Fertilizer: Gypsum + SSP";
    else
        $result="🌱 Organic Compost Recommended";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Fertilizer Recommendation</title>

<style>
    
body{
    margin:0;
    background:
        linear-gradient(rgba(20,70,35,0.55), rgba(20,70,35,0.55)),
        url("fertilizer.jpeg");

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

select{
    width:100%;
    padding:10px;
    margin:15px 0;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
    cursor:pointer;
}

.result{
    margin-top:20px;
    background:#d4edda;
    padding:15px;
    border-radius:5px;
    text-align:center;
    font-size:18px;
    color:green;
}
</style>

</head>
<body>

<div class="container">

<h2>🧪 Fertilizer Recommendation</h2>

<form method="POST">

<select name="crop" required>
<option value="">Select Crop</option>
<option>Rice</option>
<option>Wheat</option>
<option>Maize</option>
<option>Groundnut</option>
</select>

<button type="submit" name="submit">Get Recommendation</button>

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