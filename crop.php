<?php
$crop = "";
if(isset($_POST['recommend']))
{
    $soil=$_POST['soil'];
    $season=$_POST['season'];

    if($soil=="Clay" && $season=="Monsoon")
    {
        $crop = "🌾 Recommended Crop: Rice";
    }
    elseif($soil=="Loamy" && $season=="Winter")
    {
        $crop = "🌾 Recommended Crop: Wheat";
    }
    elseif($soil=="Sandy" && $season=="Summer")
    {
        $crop = "🌽 Recommended Crop: Maize";
    }
    elseif($soil=="Black" && $season=="Monsoon")
    {
        $crop = "🥜 Recommended Crop: Groundnut";
    }
    elseif($soil=="Clay" && $season=="Summer")
    {
        $crop = "🥕 Recommended Crop: Vegetables (Highly Recommended - Carrot)";
    }
    elseif($soil=="Loamy" && $season=="Monsoon")
    {
        $crop = "🍆 Recommended Crop: Vegetables (Highly Recommended - Brinjal)";
    }
    elseif($soil=="Sandy" && $season=="Monsoon")
    {
        $crop = "🍅 Recommended Crop: Vegetables (Highly Recommended - Tomato)";
    }
    elseif($soil=="Black" && $season=="Summer")
    {
        $crop = "🥒 Recommended Crop: Vegetables (Highly Recommended - Cucumber)";
    }
    else
    {
        $crop = "🌱 Recommended Crop: Vegetables (Highly Recommended - Tomato)";
    }
    }
?>
<!DOCTYPE html>
<html>
<head>
<title>Crop Recommendation</title>
<style>
body{
    margin:0;
    background:
        linear-gradient(rgba(20,70,35,0.55), rgba(20,70,35,0.55)),
        url("crop.png");

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}
.container{
    width:450px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 10px black;
}
h2{
    text-align:center;
    color:green;
}
label{
    font-weight:bold;
}
select{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    width:100%;
    padding:12px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
.result{
    margin-top:20px;
    padding:15px;
    background:#d4edda;
    border-radius:5px;
    color:green;
    text-align:center;
    font-size:18px;
    font-weight:bold;
}
</style>
</head>
<body>
<div class="container">
<h2>🌱 Crop Recommendation</h2>
<form method="POST">
<label>Soil Type</label>
<select name="soil" required>
<option value="">🌱   Select Soil</option>
<option>Clay</option>
<option>Loamy</option>
<option>Sandy</option>
<option>Black</option>
</select>
<label>Season</label>
<select name="season" required>
<option value="">📆   Select Season</option>
<option>Summer</option>
<option>Winter</option>
<option>Monsoon</option>
</select>
<button type="submit" name="recommend">
Recommend Crop
</button>
</form>
<?php
if($crop!="")
{
    echo "<div class='result'>$crop</div>";
}
?>
<br>
<center>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</center>
</div>
</body>
</html>