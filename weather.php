<?php

require_once 'secrets.php';

$city = "";

if(isset($_POST['search']))
{
    $city = $_POST['city'];

    $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if($data["cod"] == 200)
    {
        $temp = $data['main']['temp'];
        $humidity = $data['main']['humidity'];
        $condition = $data['weather'][0]['main'];
        $wind = $data['wind']['speed'];
    }
    else
    {
        $error = "City not found!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Weather Information</title>

<style>

body{
    margin:0;
    background:
        linear-gradient(rgba(20,70,35,0.55), rgba(20,70,35,0.55)),
        url("weather.png");

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

.container{
    background:white;
    width:450px;
    margin:60px auto;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px black;
}


h2{
    text-align:center;
    color:green;
}

input{
    width:95%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
    cursor:pointer;
    font-size:16px;
}

.result{
    margin-top:20px;
    font-size:18px;
}

a{
    text-decoration:none;
    color:green;
}

</style>

</head>

<body>

<div class="container">

<h2>🌤 Weather Information</h2>

<form method="POST">

<input type="text" name="city" placeholder="Enter City Name" required>

<button type="submit" name="search">Get Weather</button>

</form>

<?php

if(isset($temp))
{
    echo "<div class='result'>";
    echo "<p><b>City:</b> $city</p>";
    echo "<p>🌡 Temperature : $temp °C</p>";
    echo "<p>💧 Humidity : $humidity %</p>";
    echo "<p>🌥 Condition : $condition</p>";
    echo "<p>💨 Wind Speed : $wind m/s</p>";
    echo "</div>";
}

if(isset($error))
{
    echo "<p style='color:red;text-align:center;'>$error</p>";
}

?>

<br>

<center>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</center>

</div>

</body>
</html>