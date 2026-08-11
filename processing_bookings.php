<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "book_d";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Confirmed bookings
$query = "SELECT * FROM book_for WHERE status='confirmed'";
$data = mysqli_query($conn, $query);


echo '
<div class="header">
    <h1>⚙️ Processing Bookings</h1>
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>
';

if (mysqli_num_rows($data) > 0) {
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Location</th>
                <th>Guests</th>
                <th>Arrivals</th>
                <th>Leaving</th>
            </tr>";
    
    while ($row = mysqli_fetch_assoc($data)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['address']}</td>
                <td>{$row['location']}</td>
                <td>{$row['guests']}</td>
                <td>{$row['arrivals']}</td>
                <td>{$row['leaving']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No processing bookings found!</p>";
}

echo "<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
}
.header {
    text-align: center;
    padding: 20px 0;
    background-color: #28a745;
    color: white;
}
.header h1 {
    margin: 0;
}
.back-btn {
    display: inline-block;
    margin-top: 10px;
    padding: 10px 15px;
    background-color: white;
    color: #28a745;
    border: 2px solid #fff;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
}
.back-btn:hover {
    background-color: #fff;
    color: #1e7e34;
    border-color: #1e7e34;
}
table {
    width: 90%;
    margin: 30px auto;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}
th {
    background-color: #28a745;
    color: white;
}
tr:nth-child(even) {
    background-color: #f2f2f2;
}
tr:hover {
    background-color: #e0e0e0;
}
</style>";

mysqli_close($conn);
?>
