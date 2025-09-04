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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-orange-800">About Us</h1>
                <div class="text-gray-600 mt-2">
                    <?php include_once("php_includes/date_time.php"); ?>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
                <!-- Left Side: Image -->
                <div>
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <img src="images/oldbus.jpg" alt="Historic Bus" class="rounded-lg shadow-md w-full h-auto">
                        <div class="mt-4">
                            <?php include_once("php_includes/fblike.php"); ?>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Text Content -->
                <div class="space-y-6">
                    <!-- History -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-2xl font-semibold text-orange-800 mb-4">History</h2>
                        <p class="text-gray-700 mb-4">
                            Photo taken on October 16, 1993. Napat Transit (now Dimple Star Transport) NVR-963
                            (fleet No 800) going to Alabang and jeepneys under the Light Rail Line in Taft Ave near
                            United Nations Avenue, Ermita, Manila, Philippines.
                        </p>
                        <p class="text-gray-700">
                            In May 2004, Napat Transit was rebranded as Dimple Star Transport, marking a new era of growth and innovation.
                        </p>
                    </div>

                <!-- Mission & Vision Side by Side -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Mission -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-semibold text-orange-800">Mission</h3>
                        <p class="text-gray-700 mt-2">
                            To provide superior transport service to Metro Manila and Mindoro Province commuters.
                        </p>
                    </div>

                    <!-- Vision -->
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h3 class="text-xl font-semibold text-orange-800">Vision</h3>
                        <p class="text-gray-700 mt-2">
                            To lead the bus transport industry through innovative service to the riding public.
                        </p>
                    </div>
                </div>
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

    <!-- Side Panel Toggle Script -->
    <script>
        $(document).ready(function(){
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
