<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect("localhost", "root", "", "book_d");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $query = "SELECT status FROM book_for WHERE email='$email' AND phone='$phone'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $status = $row['status'];

        if ($status == 'confirmed') {
            $message = "<div class='msg success'>✅ Your booking is Confirmed!</div>";
        } elseif ($status == 'cancelled') {
            $message = "<div class='msg cancelled'>❌ Sorry! Your booking was Cancelled.</div>";
        } else {
            $message = "<div class='msg pending'>⏳ Your booking is still Pending. Please wait.</div>";
        }
    } else {
        $message = "<div class='msg error'>⚠️ No booking found with this Email and Phone Number.</div>";
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Check Booking Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding-top: 70px;
            text-align: center;
            background: #f2f2f2;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            display: inline-block;
        }
        input[type="email"], input[type="text"] {
            padding: 10px;
            margin: 10px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            padding: 10px 20px;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 1em;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: darkblue;
        }
        .msg {
            margin-top: 20px;
            font-size: 1.2em;
            padding: 15px;
            border-radius: 10px;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }
        .success { background: #d4edda; color: #155724; }
        .cancelled { background: #f8d7da; color: #721c24; }
        .pending { background: #fff3cd; color: #856404; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

    <h2>🔍 Check Your Booking Status</h2>
    <form method="POST" action="">
        <input type="text" name="phone" placeholder="Enter Phone Number" required><br>
        <input type="email" name="email" placeholder="Enter Your Email" required><br>
        <input type="submit" value="Check Status">
    </form>

    <?php echo $message; ?>

</body>
</html>
