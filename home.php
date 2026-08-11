<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- swiper css link  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="style.css">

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





    <!-- home section starts  -->

    <section class="home">

        <div class=" swiper home-slider">

            <div class="swiper-wrapper">

                <div class=" swiper-slide slider" style="background:url(top1.jpg)">
                    <div class="content">

                    <span>explore, discover, travel </span>

                    <h3>Travel around the world</h3>

                    <a href="package.php" class="btn">discover more</a>

                    </div>
                </div>




                <div class="swiper-slide slider" style="background:url(top2.jpg)">
                    <div class="content">

                    <span>explore, discover, travel </span>

                    <h3>discover the new places </h3>

                    <a href="package.php" class="btn">discover more</a>

                    </div>
                </div>


                <div class="swiper-slide slider" style="background:url(top3.jpg)">
                    <div class="content">

                    <span>explore, discover, travel </span>

                    <h3>make your tour worth while</h3>

                    <a href="package.php" class="btn">discover more</a>

                    </div>
                </div>

            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!-- home section ends  -->



    <!-- home about section start  -->

    <section class="home-about">

        <div class="image">
            <img src="about us.webp">
        </div>
        <div class="content">
            <h3>about us</h3>
            <p>We’re not just a website — we’re an experience.
                From cool ideas to smooth service, we’re here to make your journey simple, smart, and a little more fun.
                Built with love and a touch of creativity, just for you.
                Let’s explore something amazing together!</p>
            <a href="about.php" class="btn">read more </a>
        </div>
    </section>

    <!-- home about section end  -->



    <section class="services">

        <h1 class="heading-title">Our Services</h1>
        <div class="box-container">

            <div class="box">
                <img src="logo1.jpg" >
                <h3>adventure</h3>
            </div>

            <div class="box">
                <img src="logo2.jpg" ><br>
                <h3>tour guide </h3>
            </div>

            <div class="box">
                <img src="logo3.jpg" >
                <h3>trekking</h3>
            </div>

            <div class="box">
                <img src="logo4.jpg" ><br>
                <h3>camp fire </h3>
            </div>

            <div class="box">
                <img src="logo5.jpg" >
                <h3>off road </h3>
            </div>

            <div class="box">
                <img src="logo6.jpg">
                <h3>camping</h3>
            </div>

        </div>

    </section>

    <!-- service section ends  -->


    <!-- home Special offer section starts  -->

    <section class="offers-section" style="padding: 50px 20px; background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); text-align: center;">
        <h2 style="font-size: 2.5rem; margin-bottom: 10px; color: #2c3e50;">🔥 Special Travel Offers Just for You!</h2>
        <p style="font-size: 1.1rem; max-width: 800px; margin: 0 auto 30px; color: #34495e;">
            Limited-time travel deals for your dream destination. Get personalized trips at exclusive rates – book now and save big!
        </p>

        <div style="max-width: 900px; margin: auto; background-color: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); text-align: left;">
            <h2 style="color: #e74c3c;">🌟 Summer Escape Offer 2025</h2>
            <ul style="list-style: none; padding: 0; margin: 20px 0; color: #2d3436; font-size: 2rem;">
                <li><strong>Offer Valid Till:</strong> 30th June 2025</li>
                <li><strong>Plan Type:</strong> Available for Family Trips, Honeymoon Couples, and Adventure Groups</li>
                <li><strong>Includes:</strong> Stay + Meals + Local Sightseeing + Pickup & Drop</li>
                <li><strong>Discount:</strong> Flat 20% off on custom bookings</li>
                <li><strong>How It Works:</strong> Choose your destination → Fill your trip details → We’ll contact you with a custom itinerary!</li>
            </ul>

            <div style="text-align: center; margin-top: 30px;">
                <a href="book.php" style="padding: 12px 25px; background-color: #27ae60; color: white; border-radius: 8px; text-decoration: none; margin: 10px; display: inline-block;">
                    Book Your Custom Trip
                </a>
                <a href="package.php" style="padding: 12px 25px; background-color: #2980b9; color: white; border-radius: 8px; text-decoration: none; margin: 10px; display: inline-block;">
                    More Packages
                </a>
            </div>
        </div>
    </section>

    <!-- home offer section ends  -->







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
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script src="script.js"></script>

</body>
</html>