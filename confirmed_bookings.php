

<!-- This file is unused. Use processing_bookings.php instead for showing confirmed bookings. -->




<?php
// $conn = mysqli_connect("localhost", "root", "", "book_d");
// if (!$conn) {
//     die("Connection failed: " . mysqli_connect_error());
// }

// $query = "SELECT * FROM book_for WHERE status='confirmed'";
// $result = mysqli_query($conn, $query);

// echo "<h2 style='text-align:center;'>✅ Confirmed Bookings</h2>";

// if (mysqli_num_rows($result) > 0) {
//     echo "<table border='1' style='margin:auto;'>";
//     echo "<tr>
//             <th>ID</th>
//             <th>Name</th>
//             <th>Email</th>
//             <th>Location</th>
//             <th>Guests</th>
//             <th>Arrivals</th>
//             <th>Leaving</th>
//             <th>Status</th>
//           </tr>";
//     while ($row = mysqli_fetch_assoc($result)) {
//         echo "<tr>
//                 <td>{$row['id']}</td>
//                 <td>{$row['name']}</td>
//                 <td>{$row['email']}</td>
//                 <td>{$row['location']}</td>
//                 <td>{$row['guests']}</td>
//                 <td>{$row['arrivals']}</td>
//                 <td>{$row['leaving']}</td>
//                 <td style='color:green;'>{$row['status']}</td>
//               </tr>";
//     }
//     echo "</table>";
// } else {
//     echo "<p style='text-align:center;'>No confirmed bookings yet!</p>";
// }
// mysqli_close($conn);
?>
