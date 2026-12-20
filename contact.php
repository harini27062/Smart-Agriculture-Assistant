<?php

include("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $userMessage = htmlspecialchars($_POST["message"]);

    // Save Contact Us message in feedback table
    $sql = "INSERT INTO feedback(name, email, feedback)
            VALUES('$name', '$email', '$userMessage')";

    if (mysqli_query($conn, $sql)) {
        $message = "Thank you, $name! Your message has been received.";
    } 
    else {
        $message = "Sorry! Your message could not be sent.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AgriSmart - Contact Us</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #94e6b6;
        }

        .contact-section {
            width: 90%;
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .contact-section h1 {
            text-align: center;
            color: #176b3a;
            margin-bottom: 10px;
        }

        .contact-section p {
            text-align: center;
            color: #555;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
            margin-bottom: 10px;
        }

        textarea {
            resize: none;
        }

        button {
            padding: 13px;
            background: #176b3a;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #0f4d29;
        }

        .success {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .contact-info {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .contact-info p {
            text-align: left;
            margin: 10px 0;
        }

    </style>

</head>

<body>

<section class="contact-section">

    <h1>Contact Us</h1>

    <p>
        Have questions about smart farming?
        Get in touch with AgriSmart.
    </p>

    <?php
    if ($message != "") {
        echo "<div class='success'>$message</div>";
    }
    ?>

    <form method="POST" action="">

        <label>Name</label>

        <input type="text"
               name="name"
               placeholder="Enter your name"
               required>


        <label>Email</label>

        <input type="email"
               name="email"
               placeholder="Enter your email"
               required>


        <label>Phone Number</label>

        <input type="tel"
               name="phone"
               placeholder="Enter your phone number"
               required>


        <label>Message</label>

        <textarea name="message"
                  rows="5"
                  placeholder="Enter your message"
                  required></textarea>


        <button type="submit">
            Send Message
        </button>

    </form>


    <div class="contact-info">

        <p>📍 <b>Address:</b> Tamil Nadu, India</p>

        <p>📞 <b>Phone:</b> +91 98765 43210</p>

        <p>✉ <b>Email:</b> agrismart@gmail.com</p>

        <p>🕒 <b>Working Hours:</b> Monday - Saturday, 9:00 AM - 6:00 PM</p>

    </div>

</section>

</body>
</html>