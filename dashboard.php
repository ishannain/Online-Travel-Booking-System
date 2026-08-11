<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "book_d";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'confirm') {
        $update = "UPDATE book_for SET status='confirmed' WHERE id=$id";
        mysqli_query($conn, $update);
    } elseif ($action == 'cancel') {
        $update = "UPDATE book_for SET status='cancelled' WHERE id=$id";
        mysqli_query($conn, $update);
    }
}

// ===== TOP HEADING & LINKS =====

echo '
<div class="admin-header">
    <h1>🏠 Welcome to Admin Dashboard</h1>
    <div class="admin-links">
        <a href="processing_bookings.php" class="btn processing-btn">⚙️ Processing Bookings</a>
        <a href="cancelled_bookings.php" class="btn cancelled-btn">❌ Cancelled Bookings</a>
    </div>
</div>
';







$query = "SELECT * FROM book_for WHERE status='pending'";
$data = mysqli_query($conn, $query);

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
                <th>Process</th>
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
                <td>
                    <a href='dashboard.php?action=confirm&id={$row['id']}' class='confirm-btn'>Confirm</a>
                    <a href='dashboard.php?action=cancel&id={$row['id']}' class='cancel-btn'>Cancel</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center;'>No pending bookings found!</p>";
}

// STYLE SECTION 
echo "<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
}
.admin-header {
    text-align: center;
    padding: 20px 0;
    background-color: #007bff;
    color: white;
}
.admin-header h1 {
    margin: 0;
}
.admin-links {
    margin-top: 10px;
}
.admin-links a {
    color: white;
    margin: 0 10px;
    text-decoration: underline;
    font-weight: bold;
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
    background-color: #007bff;
    color: white;
}
tr:nth-child(even) {
    background-color: #f2f2f2;
}
tr:hover {
    background-color: #e0e0e0;
}
.confirm-btn, .cancel-btn {
    padding: 6px 10px;
    margin: 2px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
}
.confirm-btn {
    background-color: green;
}
.cancel-btn {
    background-color: red;
}
.logout-btn {
    padding: 10px 15px;
    background: blue;
    color: white;
    border: none;
    text-decoration: none;
    cursor: pointer;
    position: absolute;
    right: 20px;
    top: 20px;
    border-radius: 5px;
}
.logout-btn:hover {
    background: darkred;
}
</style>";

echo '<a href="logout.php" class="logout-btn">Logout</a>';


mysqli_close($conn);
?>










