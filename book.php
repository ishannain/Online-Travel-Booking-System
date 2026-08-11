<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>book</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="style.css">

    <!-- swiper  css link  -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>


</head>
<body>

    <!-- header section start  -->

    <section class="header">
        <a href="home.php" class="logo">Travel.</a>
        <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="package.php">Package</a>
            <a href="book.php">book</a>
            <a href="login.php" title="Admin Panel"><i class="fas fa-user-shield"></i></a>
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>

    </section>

    <!-- header section ends  -->





    <div class="heading" style=" background:url(top3.jpg) no-repeat">
        <h1>Book now</h1>
    </div>



    <!-- booking section starts  -->

    <section class="booking">

        <h1 class="heading-title">book your trip!</h1>

        <form action="book_form.php" method="post" class="book-form">

        <div class="flex">

            <div class="inputBox">
                <span>name: </span>
                <input type="text" placeholder="enter your name" name="name" required>
            </div>

            <div class="inputBox">
                <span>email : </span>
                <input type="email" placeholder="enter your email" name="email" required>
            </div>

            <div class="inputBox">
                <span>phone : </span>
                <input type="phone" placeholder="enter your phone" pattern="\d{10}" inputmode="numeric" name="phone" required>
            </div>

            <div class="inputBox">
                <span>address : </span>
                <input type="text" placeholder="enter your address" name="address" required>
            </div>

            <div class="inputBox">
                <span>where to : </span>
                <?php
                    if (isset($_GET['package']) && $_GET['package'] != '') {
                        $selectedPackage = htmlspecialchars($_GET['package']);
                    } elseif (isset($_POST['location'])) {
                        $selectedPackage = htmlspecialchars($_POST['location']);
                    } else {
                        $selectedPackage = '';
                    }
                ?>

                <input type="text" name="location" placeholder="Place you want to visit" value="<?php echo $selectedPackage; ?>" required>

            </div>

            <div class="inputBox">
                <span>how many : </span>
                <input type="number" placeholder="number of guest" name="guest" required>
            </div>

            <div class="inputBox">
                <span>arrivals : </span>
                <input type="date" name="arrivals" required>
            </div>

            <div class="inputBox">
                <span>leaving : </span>
                <input type="date" name="leaving" required>
            </div>

        </div>

        <input type="submit" value="submit" class="btn" name="send" >

        </form>

    </section>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            echo "<script>alert('Form submitted successfully!');</script>";
        }
    ?>


    <div style="text-align: center; margin-top: 30px;">
        <p><h2>🔍 Check your booking status here:</h2></p>
        <a href="booking_status.php" style="display: inline-block; padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; margin:15px;">Check Booking Status</a>
    </div>

    <!-- booking section ends  -->



    <!-- footer section start -->

    <section class="footer">

        <div class="box-container">

            <div class="box">
                <h3>Quick links</h3>
                <a href="home.php"> <i class="fas fa-angle-right"></i>Home</a>
                <a href="about.php"> <i class="fas fa-angle-right"></i>about</a>
                <a href="package.php"> <i class="fas fa-angle-right"></i>Package</a>
                <a href="book.php"> <i class="fas fa-angle-right"></i>Book</a>
            </div>

            <div class="box">
                <h3>extra links</h3>
                <a href="#"> <i class="fas fa-angle-right"></i>ask questions</a>
                <a href="#"> <i class="fas fa-angle-right"></i>about us </a>
                <a href="#"> <i class="fas fa-angle-right"></i>privacy policy</a>
                <a href="#"> <i class="fas fa-angle-right"></i>term of use</a>
            </div>

            <div class="box">
                <h3>contact info </h3>
                <a href="#"> <i class="fas fa-phone"></i>8796325478</a>
                <a href="#"> <i class="fas fa-phone"></i>7896547852</a>
                <a href="#"> <i class="fas fa-envelope"></i>travel@gmail.com</a>
                <a href="#"> <i class="fas fa-map"></i>Narwana, india - 126116</a>
            </div>

            <div class="box">
                <h3>follow us </h3>
                <a href="#"> <i class="fab fa-facebook"></i>facebook </a>
                <a href="#"> <i class="fab fa-twitter"></i>twitter </a>
                <a href="#"> <i class="fab fa-instagram"></i>instagram </a>
                <a href="#"> <i class="fab fa-linkedin"></i>linkedin</a>
            </div>

        </div>

        <div class="credit">Created by <span>Tech Titans (Tanisha, Ishan, Anchal)</span></div>

    </section>



    <!-- footer section end -->

    <!-- swiper js link  -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->

    <script src="script.js"></script>

</body>
</html>




