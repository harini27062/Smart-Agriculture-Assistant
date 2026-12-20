<?php

$conn = mysqli_connect("localhost:3307", "root", "", "smart_agriculture");

$message = "";


// ===============================
// ADD SCHEME
// ===============================

if(isset($_POST['add_scheme']))
{
    $scheme_name = $_POST['scheme_name'];
    $description = $_POST['description'];
    $eligibility = $_POST['eligibility'];
    $benefits = $_POST['benefits'];

    $sql = "INSERT INTO schemes
            (scheme_name, description, eligibility, benefits)
            VALUES
            ('$scheme_name', '$description', '$eligibility', '$benefits')";

    if(mysqli_query($conn, $sql))
    {
        $message = "Scheme Added Successfully!";
    }
    else
    {
        $message = "Failed to Add Scheme!";
    }
}


// ===============================
// DELETE SCHEME
// ===============================

if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    $sql = "DELETE FROM schemes WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {
        header("Location: manage_schemes.php");
        exit();
    }
}


// ===============================
// GET EDIT DATA
// ===============================

$edit_id = "";
$edit_name = "";
$edit_description = "";
$edit_eligibility = "";
$edit_benefits = "";

if(isset($_GET['edit']))
{
    $edit_id = $_GET['edit'];

    $sql = "SELECT * FROM schemes WHERE id=$edit_id";

    $edit_result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($edit_result) == 1)
    {
        $edit_row = mysqli_fetch_assoc($edit_result);

        $edit_name = $edit_row['scheme_name'];
        $edit_description = $edit_row['description'];
        $edit_eligibility = $edit_row['eligibility'];
        $edit_benefits = $edit_row['benefits'];
    }
}


// ===============================
// UPDATE SCHEME
// ===============================

if(isset($_POST['update_scheme']))
{
    $id = $_POST['id'];

    $scheme_name = $_POST['scheme_name'];
    $description = $_POST['description'];
    $eligibility = $_POST['eligibility'];
    $benefits = $_POST['benefits'];

    $sql = "UPDATE schemes SET
            scheme_name='$scheme_name',
            description='$description',
            eligibility='$eligibility',
            benefits='$benefits'
            WHERE id=$id";

    if(mysqli_query($conn, $sql))
    {
        header("Location: manage_schemes.php");
        exit();
    }
    else
    {
        $message = "Failed to Update Scheme!";
    }
}


// ===============================
// GET ALL SCHEMES
// ===============================

$sql = "SELECT * FROM schemes ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Government Schemes</title>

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

        .top{
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 3px 12px rgba(0,0,0,0.08);
            margin-bottom:25px;
        }

        h1{
            color:#176b3a;
            text-align:center;
        }

        .form-box{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 3px 12px rgba(0,0,0,0.08);
            margin-bottom:30px;
        }

        .form-box h2{
            color:#238b45;
            margin-bottom:20px;
        }

        label{
            display:block;
            font-weight:bold;
            margin-bottom:6px;
            color:#333;
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:7px;
            margin-bottom:15px;
            font-size:15px;
        }

        textarea{
            resize:none;
            min-height:100px;
        }

        button{
            background:#238b45;
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:7px;
            cursor:pointer;
            font-size:15px;
            font-weight:bold;
        }

        button:hover{
            background:#176c34;
        }

        .message{
            background:#dff5e5;
            color:#176b3a;
            padding:12px;
            border-radius:7px;
            margin-bottom:20px;
            text-align:center;
            font-weight:bold;
        }

        .scheme-card{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 3px 12px rgba(0,0,0,0.08);
            margin-bottom:20px;
        }

        .scheme-card h2{
            color:#176b3a;
            margin-bottom:12px;
        }

        .scheme-card p{
            color:#555;
            line-height:1.6;
            margin-bottom:10px;
        }

        .delete-btn{
            display:inline-block;
            background:#d9534f;
            color:white;
            text-decoration:none;
            padding:9px 18px;
            border-radius:6px;
            margin-top:10px;
        }

        .delete-btn:hover{
            background:#b52b27;
        }

        .edit-btn{
            display:inline-block;
            background:#238b45;
            color:white;
            text-decoration:none;
            padding:9px 18px;
            border-radius:6px;
            margin-top:10px;
            margin-right:8px;
        }

        .edit-btn:hover{
            background:#176c34;
        }

        .cancel-btn{
            display:inline-block;
            background:#777;
            color:white;
            text-decoration:none;
            padding:12px 25px;
            border-radius:7px;
            margin-left:8px;
        }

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

    </style>

</head>


<body>


<div class="container">


    <div class="top">

        <h1>🏛️ Manage Government Schemes</h1>

    </div>


    <a href="admin_dashboard.php" class="back-btn">
        ← Back to Dashboard
    </a>


    <!-- ===============================
         ADD / EDIT SCHEME FORM
    ================================ -->

    <div class="form-box">


        <?php

        if($edit_id != "")
        {

        ?>

            <h2>✏️ Edit Government Scheme</h2>

        <?php

        }
        else
        {

        ?>

            <h2>➕ Add Government Scheme</h2>

        <?php

        }


        if($message != "")
        {
            echo "<div class='message'>$message</div>";
        }

        ?>


        <form method="POST" action="">


            <?php

            if($edit_id != "")
            {

            ?>

                <input type="hidden"
                       name="id"
                       value="<?php echo $edit_id; ?>">

            <?php

            }

            ?>


            <label>Scheme Name</label>

            <input type="text"
                   name="scheme_name"
                   placeholder="Enter scheme name"
                   value="<?php echo htmlspecialchars($edit_name); ?>"
                   required>


            <label>Description</label>

            <textarea name="description"
                      placeholder="Enter scheme description"
                      required><?php echo htmlspecialchars($edit_description); ?></textarea>


            <label>Eligibility</label>

            <textarea name="eligibility"
                      placeholder="Enter eligibility details"
                      required><?php echo htmlspecialchars($edit_eligibility); ?></textarea>


            <label>Benefits</label>

            <textarea name="benefits"
                      placeholder="Enter scheme benefits"
                      required><?php echo htmlspecialchars($edit_benefits); ?></textarea>


            <?php

            if($edit_id != "")
            {

            ?>

                <button type="submit" name="update_scheme">
                    ✏️ Update Scheme
                </button>

                <a href="manage_schemes.php" class="cancel-btn">
                    Cancel
                </a>

            <?php

            }
            else
            {

            ?>

                <button type="submit" name="add_scheme">
                    ➕ Add Scheme
                </button>

            <?php

            }

            ?>


        </form>

    </div>



    <!-- ===============================
         EXISTING SCHEMES
    ================================ -->

    <div class="form-box">

        <h2>📋 Existing Government Schemes</h2>


        <?php

        if(mysqli_num_rows($result) > 0)
        {

            while($row = mysqli_fetch_assoc($result))
            {

        ?>

        <div class="scheme-card">


            <h2>

                <?php

                echo htmlspecialchars($row['scheme_name']);

                ?>

            </h2>


            <p>

                <b>Description:</b><br>

                <?php

                echo htmlspecialchars($row['description']);

                ?>

            </p>


            <p>

                <b>Eligibility:</b><br>

                <?php

                echo htmlspecialchars($row['eligibility']);

                ?>

            </p>


            <p>

                <b>Benefits:</b><br>

                <?php

                echo htmlspecialchars($row['benefits']);

                ?>

            </p>


            <!-- EDIT BUTTON -->

            <a href="manage_schemes.php?edit=<?php echo $row['id']; ?>"
               class="edit-btn">

                ✏️ Edit

            </a>


            <!-- DELETE BUTTON -->

            <a href="manage_schemes.php?delete=<?php echo $row['id']; ?>"
               class="delete-btn"
               onclick="return confirm('Are you sure you want to delete this scheme?');">

                🗑️ Delete

            </a>


        </div>

        <?php

            }

        }
        else
        {

            echo "<p style='text-align:center;color:#777;'>No Government Schemes Added Yet.</p>";

        }

        ?>

    </div>


</div>


</body>

</html>