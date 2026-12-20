<?php
include("db.php");

$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Feedback</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#eef5ef;
            margin:0;
            padding:30px;
        }

        h2{
            text-align:center;
            color:#2e7d32;
        }

        table{
            width:90%;
            margin:30px auto;
            border-collapse:collapse;
            background:white;
        }

        th, td{
            padding:12px;
            border:1px solid #ccc;
            text-align:center;
        }

        th{
            background:#2e7d32;
            color:white;
        }

        tr:nth-child(even){
            background:#f5f5f5;
        }

        .back{
            display:block;
            width:150px;
            margin:20px auto;
            padding:10px;
            text-align:center;
            background:#2e7d32;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }
    </style>
</head>

<body>

<h2>User Feedback</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Feedback / Message</th>
        <th>Date</th>
    </tr>

    <?php
    if(mysqli_num_rows($result) > 0)
    {
        while($row = mysqli_fetch_assoc($result))
        {
    ?>

    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['feedback']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
    </tr>

    <?php
        }
    }
    else
    {
        echo "<tr><td colspan='5'>No Feedback Available</td></tr>";
    }
    ?>

</table>

<a href="admin_dashboard.php" class="back">Back to Dashboard</a>

</body>
</html>