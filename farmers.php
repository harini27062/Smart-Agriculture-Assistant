<?php

// DATABASE CONNECTION
$conn = mysqli_connect("localhost:3307", "root", "", "smart_agriculture");

if(!$conn)
{
    die("Database Connection Failed");
}


// DELETE FARMER
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    $sql = "DELETE FROM users WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {
        header("Location: farmers.php");
        exit();
    }
}


// GET ALL FARMERS
$sql = "SELECT * FROM users ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Farmers</title>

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

.container{
    width:90%;
    max-width:1100px;
    margin:40px auto;
}


/* TOP */

.top{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(0,0,0,0.08);
    margin-bottom:25px;
}

h1{
    text-align:center;
    color:#176b3a;
}


/* BACK BUTTON */

.back-btn{
    display:inline-block;
    background:#555;
    color:white;
    text-decoration:none;
    padding:10px 20px;
    border-radius:6px;
    margin-bottom:20px;
}

.back-btn:hover{
    background:#333;
}


/* FARMER SECTION */

.farmer-box{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(0,0,0,0.08);
}

.farmer-box h2{
    color:#238b45;
    margin-bottom:20px;
}


/* TABLE */

.table-container{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#176b3a;
    color:white;
    padding:14px;
    text-align:left;
}

td{
    padding:13px;
    border-bottom:1px solid #ddd;
    color:#444;
}

tr:hover{
    background:#f4fff4;
}


/* DELETE BUTTON */

.delete-btn{
    display:inline-block;
    background:#d9534f;
    color:white;
    text-decoration:none;
    padding:8px 14px;
    border-radius:6px;
}

.delete-btn:hover{
    background:#b52b27;
}


/* NO FARMERS */

.no-farmers{
    text-align:center;
    color:#777;
    padding:25px;
}


/* RESPONSIVE */

@media(max-width:700px){

    .container{
        width:95%;
    }

    th,
    td{
        padding:10px;
        font-size:14px;
    }

}

</style>

</head>


<body>


<div class="container">


    <!-- TOP -->

    <div class="top">

        <h1>👨‍🌾 Manage Farmers</h1>

    </div>


    <!-- BACK -->

    <a href="admin_dashboard.php" class="back-btn">

        ← Back to Dashboard

    </a>


    <!-- FARMERS -->

    <div class="farmer-box">

        <h2>📋 Registered Farmers</h2>


        <div class="table-container">


        <?php

        if(mysqli_num_rows($result) > 0)
        {

        ?>

        <table>

            <tr>

                <th>ID</th>

                <th>Name</th>

                <th>Email</th>

                <th>Action</th>

            </tr>


            <?php

            while($row = mysqli_fetch_assoc($result))
            {

            ?>

            <tr>

                <td>

                    <?php echo htmlspecialchars($row['id']); ?>

                </td>


                <td>

                    <?php echo htmlspecialchars($row['name']); ?>

                </td>


                <td>

                    <?php echo htmlspecialchars($row['email']); ?>

                </td>


                <td>

                    <a href="farmers.php?delete=<?php echo $row['id']; ?>"
                       class="delete-btn"
                       onclick="return confirm('Are you sure you want to delete this farmer?');">

                        🗑️ Delete

                    </a>

                </td>

            </tr>

            <?php

            }

            ?>


        </table>


        <?php

        }
        else
        {

            echo "<div class='no-farmers'>No Registered Farmers Found.</div>";

        }

        ?>


        </div>

    </div>


</div>


</body>

</html>