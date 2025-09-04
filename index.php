<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dimple Star Transport</title>
    <link rel="icon" href="images/icon.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }
        .smooth-transition {
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            background-color: #EA580C;
            color: white;
            transform: translateY(-1px)
        }
        .slider {
            max-width: 1024px;
            margin: 0 auto;
        }
        .slider img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        /* Side Panel Styles */
        .side-panel {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            background-color: #f8f9fa;
            padding: 20px;
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
            z-index: 1000;
        }
        .side-panel.open {
            transform: translateX(0);
        }
        .side-panel ul {
            list-style: none;
            padding: 0;
        }
        .side-panel ul li {
            margin-bottom: 10px;
        }
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        .overlay.active {
            display: block;
        }
    </style>
</head>
<body class="bg-amber-50">
    <div class="min-h-screen flex flex-col">
        
        <?php include 'navbar.php'; ?>

        <!-- Main Content -->
        <main class="container mx-auto px-4 py-12 flex-grow">
            <div class="bg-white rounded-lg shadow-md p-8">
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-orange-800">Welcome to Dimple Star Transport</h1>
                    <div class="text-gray-600 mt-4">
                        <?php include_once("php_includes/date_time.php"); ?>
                        <br>
                    </div>
                </div>
                <!-- Slider -->
                <div class="slider">
                    <div><img src="slide/images/b1.png" alt="Slide 1"></div>
                    <div><img src="slide/images/b2.png" alt="Slide 2"></div>
                    <div><img src="slide/images/b3.png" alt="Slide 3"></div>
                    <div><img src="slide/images/b4.png" alt="Slide 4"></div>
                </div>
                <!-- Contact Information -->
                <div class="text-center mt-12">
                    <h2 class="text-2xl font-semibold text-orange-800 mb-4">Contact Us</h2>
                    <p class="text-gray-700 text-lg">0929 209 0712</p>
                    <p class="text-gray-700">Block 1 Lot 10, Southpoint Subd.</p>
                    <p class="text-gray-700">Brgy Banay-Banay, Cabuyao, Laguna</p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-orange-600 text-white py-6">
            <div class="container mx-auto px-4 text-center">
                <a href="index.php">
                    <img src="images/footer-logo.jpg" alt="Dimple Star Transport" class="h-10 mx-auto mb-4">
                </a>
                <p>&copy; Dimple Star Transport. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <!-- Initialize Slick Slider and Side Panel Toggle -->
    <script>
        $(document).ready(function(){
            $('.slider').slick({
                autoplay: true,
                autoplaySpeed: 1500,
                dots: true,
                arrows: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                responsive: [
                    {
                        breakpoint: 768,
                        settings: {
                            arrows: false
                        }
                    }
                ]
            });

            // Toggle side panel on logo click
            $('#logo-toggle').click(function(e) {
                e.preventDefault(); // Prevent default link behavior
                $('#side-panel').toggleClass('open');
                $('#overlay').toggleClass('active');
            });

            // Close side panel when clicking the overlay
            $('#overlay').click(function() {
                $('#side-panel').removeClass('open');
                $(this).removeClass('active');
            });
        });
    </script>
</body>
</html>