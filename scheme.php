<?php

// DATABASE CONNECTION
$conn = mysqli_connect("localhost:3307", "root", "", "smart_agriculture");

// CHECK CONNECTION
if (!$conn) {
    die("Database Connection Failed");
}

// GET GOVERNMENT SCHEMES
$sql = "SELECT * FROM schemes ORDER BY id ASC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Government Schemes</title>

<style>

body{
    margin:0;
    background:
        linear-gradient(rgba(20,70,35,0.55), rgba(20,70,35,0.55)),
        url("government.png");

    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

.container{
    width:750px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px black;
}

h2{
    text-align:center;
    color:green;
}

.scheme{
    border-left:5px solid green;
    background:#f4fff4;
    padding:15px;
    margin:15px 0;
    border-radius:5px;
}

h3{
    color:green;
    margin:0;
}

p{
    margin:8px 0;
    line-height:1.5;
}

button{
    background:green;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0b7a0b;
}

a{
    text-decoration:none;
}

.no-scheme{
    text-align:center;
    color:#777;
    padding:20px;
}

</style>

</head>


<body>


<div class="container">


<h2>🏛 Government Schemes for Farmers</h2>


<?php

if(mysqli_num_rows($result) > 0)
{

    while($row = mysqli_fetch_assoc($result))
    {

        $scheme_name = $row['scheme_name'];


        // PM-KISAN
        if($scheme_name == "PM-KISAN")
        {
            $description = "Provides financial support of ₹6000 per year to eligible farmers.";
            $link = "https://pmkisan.gov.in";
        }


        // KISAN CREDIT CARD
        elseif($scheme_name == "Kisan Credit Card (KCC)")
        {
            $description = "Provides low-interest loans for agriculture and farming activities.";
            $link = "https://www.myscheme.gov.in/schemes/kcc";
        }


        // SOIL HEALTH CARD
        elseif($scheme_name == "Soil Health Card")
        {
            $description = "Helps farmers know soil quality and suitable fertilizers.";
            $link = "https://soilhealth.dac.gov.in";
        }


        // PMKSY
        elseif($scheme_name == "PMKSY")
        {
            $description = "Supports irrigation facilities and water conservation for agriculture.";
            $link = "https://pmksy.gov.in";
        }


        // OTHER SCHEMES
        else
        {
            $description = $row['description'];
            $link = "#";
        }

?>


<div class="scheme">


<h3>
<?php echo htmlspecialchars($scheme_name); ?>
</h3>


<p>
<?php echo htmlspecialchars($description); ?>
</p>


<?php

if($link != "#")
{

?>

<a href="<?php echo $link; ?>" target="_blank">

<button>
🔗 Learn More
</button>

</a>

<?php

}

?>


</div>


<?php

    }

}
else
{

    echo "<div class='no-scheme'>No Government Schemes Available.</div>";

}

?>


<br>


<center>

<a href="dashboard.php">

<button>
⬅ Back to Dashboard
</button>

</a>

</center>


</div>


</body>

</html>