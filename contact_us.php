<?php
include("db.php");

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $feedback = $_POST['feedback'];

    $sql = "INSERT INTO feedback(name, email, feedback)
            VALUES('$name', '$email', '$feedback')";

    if(mysqli_query($conn, $sql))
    {
        echo "<script>
                alert('Message Sent Successfully!');
              </script>";
    }
    else
    {
        echo "<script>
                alert('Message Sending Failed!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Contact Us</title>

    <style>

        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
            font-family:Arial, sans-serif;
        }

        body{
            background:#eef5ef;
        }

        .container{
            width:500px;
            margin:70px auto;
            background:white;
            padding:35px;
            border-radius:12px;
            box-shadow:0 5px 20px rgba(0,0,0,0.15);
        }

        h2{
            text-align:center;
            color:#2e7d32;
            margin-bottom:10px;
        }

        .subtitle{
            text-align:center;
            color:#666;
            margin-bottom:25px;
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:6px;
            font-size:15px;
        }

        textarea{
            height:120px;
            resize:none;
        }

        button{
            width:100%;
            padding:12px;
            background:#2e7d32;
            color:white;
            border:none;
            border-radius:6px;
            font-size:16px;
            cursor:pointer;
        }

        button:hover{
            background:#1b5e20;
        }

        .back{
            display:block;
            text-align:center;
            margin-top:20px;
            color:#2e7d32;
            text-decoration:none;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>Contact Us</h2>

    <p class="subtitle">
        Have a question or feedback? Send us a message.
    </p>

    <form method="POST" action="">

        <input type="text"
               name="name"
               placeholder="Enter your name"
               required>

        <input type="email"
               name="email"
               placeholder="Enter your email"
               required>

        <textarea name="feedback"
                  placeholder="Enter your message"
                  required></textarea>

        <button type="submit" name="submit">
            Send Message
        </button>

    </form>

    <a href="index.php" class="back">
        ← Back to Home
    </a>

</div>

</body>
</html>