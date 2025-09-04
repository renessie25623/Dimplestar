<?php
session_start();
include 'php_includes/connection.php';
include 'php_includes/book.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Now - Dimple Star Transport</title>
    <link rel="icon" href="images/icon.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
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
            transform: translateY(-1px)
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
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-orange-800">Book</h1>
                    <div class="text-gray-600 mt-4">
                        <?php include_once("php_includes/date_time.php"); ?>
                        <br>
                    </div>
                </div>

            <!-- Booking Form and Contact Info in separate containers -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:h-full md:items-stretch">
                
                <!-- Bus Icon -->
				<div class="flex justify-center mt-4">
                        <img src="images/bustime.png" alt="Bus Image" class="w- h-auto rounded-lg">
                </div>

                <!-- Booking Form Container -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-semibold text-orange-800 mb-4 text-center">Book Your Trip</h2>
                    <form class="space-y-4" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                        <div class="flex space-x-4">
                            <label class="flex items-center">
                                <input type="radio" name="way" value="2" class="text-orange-600 focus:ring-orange-500" onclick="document.getElementById('datepick2').disabled=false">
                                <span class="ml-2 text-gray-700">Two Way</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="way" value="1" class="text-orange-600 focus:ring-orange-500" onclick="document.getElementById('datepick2').disabled=true" checked>
                                <span class="ml-2 text-gray-700">One Way</span>
                            </label>
                        </div>
                        <div>
                            <label for="origin" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-map-marker-alt text-orange-600 mr-2"></i>Origin *
                            </label>
                            <select id="origin" name="Origin" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="0">Select</option>
                                <option value="San Lazaro">San Lazaro</option>
                                <option value="Espana">Espana</option>
                                <option value="Alabang">Alabang</option>
                                <option value="Cabuyao">Cabuyao</option>
                                <option value="Naujan">Naujan</option>
                                <option value="Victoria">Victoria</option>
                                <option value="Pinamalayan">Pinamalayan</option>
                                <option value="Gloria">Gloria</option>
                                <option value="Bongabong">Bongabong</option>
                                <option value="Roxas">Roxas</option>
                                <option value="Mansalay">Mansalay</option>
                                <option value="Bulalacao">Bulalacao</option>
                                <option value="Magsaysay">Magsaysay</option>
                                <option value="San Jose">San Jose</option>
                                <option value="Pola">Pola</option>
                                <option value="Soccoro">Soccoro</option>
                            </select>
                        </div>
                        <div>
                            <label for="destination" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-map-marker-alt text-orange-600 mr-2"></i>Destination *
                            </label>
                            <select id="destination" name="Destination" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="0">Select</option>
                                <option value="San Lazaro">San Lazaro</option>
                                <option value="Espana">Espana</option>
                                <option value="Alabang">Alabang</option>
                                <option value="Cabuyao">Cabuyao</option>
                                <option value="Naujan">Naujan</option>
                                <option value="Victoria">Victoria</option>
                                <option value="Pinamalayan">Pinamalayan</option>
                                <option value="Gloria">Gloria</option>
                                <option value="Bongabong">Bongabong</option>
                                <option value="Roxas">Roxas</option>
                                <option value="Mansalay">Mansalay</option>
                                <option value="Bulalacao">Bulalacao</option>
                                <option value="Magsaysay">Magsaysay</option>
                                <option value="San Jose">San Jose</option>
                                <option value="Pola">Pola</option>
                                <option value="Soccoro">Soccoro</option>
                            </select>
                        </div>
                        <div>
                            <label for="passengers" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-users text-orange-600 mr-2"></i>No. of Passengers *
                            </label>
                            <input id="passengers" type="number" name="no_of_pass" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" placeholder="Enter number of passengers" />
                        </div>
                        <div>
                            <label for="datepick1" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-calendar-alt text-orange-600 mr-2"></i>Departure *
                            </label>
                            <input id="datepick1" name="Departure" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" />
                        </div>
                        <div>
                            <label for="datepick2" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-calendar-alt text-orange-600 mr-2"></i>Return
                            </label>
                            <input id="datepick2" name="Return" disabled class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" />
                        </div>
                        <div>
                            <label for="bustype" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-bus text-orange-600 mr-2"></i>Bus Type *
                            </label>
                            <select id="bustype" name="bustype" required class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="0">Select</option>
                                <option value="Air Conditioned">Air Conditioned</option>
                                <option value="Ordinary">Ordinary</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" name="submit" class="w-full bg-orange-600 text-white font-semibold py-3 px-4 rounded-lg shadow hover:bg-orange-700 smooth-transition flex items-center justify-center space-x-2">
                                <i class="fas fa-paper-plane"></i>
                                <span>Submit Booking</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-orange-600 text-white py-6 mt-6">
            <div class="container mx-auto px-4 text-center">
                <a href="index.php">
                    <img src="images/footer-logo.jpg" alt="Dimple Star Transport" class="h-10 mx-auto mb-4">
                </a>
                <p>&copy; Dimple Star Transport. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script src="js/datepickr.js"></script>
    <script>
        $(document).ready(function(){
            // Toggle side panel on hamburger menu click (mobile only)
            $('#hamburger-toggle').click(function(e) {
                e.preventDefault();
                $('#side-panel').toggleClass('open');
                $('#overlay').toggleClass('active');
                $(this).toggleClass('active');
                
                // Switch between hamburger and close icon
                const icon = $('#hamburger-icon');
                if ($('#side-panel').hasClass('open')) {
                    icon.removeClass('fa-bars').addClass('fa-times');
                } else {
                    icon.removeClass('fa-times').addClass('fa-bars');
                }
            });

            // Close side panel when clicking the overlay
            $('#overlay').click(function() {
                $('#side-panel').removeClass('open');
                $(this).removeClass('active');
                $('#hamburger-toggle').removeClass('active');
                
                // Reset to hamburger icon
                $('#hamburger-icon').removeClass('fa-times').addClass('fa-bars');
            });

            // Close side panel when clicking on a nav link (mobile)
            $('.side-panel .nav-link').click(function() {
                $('#side-panel').removeClass('open');
                $('#overlay').removeClass('active');
                $('#hamburger-toggle').removeClass('active');
                
                // Reset to hamburger icon
                $('#hamburger-icon').removeClass('fa-times').addClass('fa-bars');
            });

            // Initialize date pickers
            new datepickr('datepick1', {
                'dateFormat': 'y-m-d'
            });
            
            new datepickr('datepick2', {
                'dateFormat': 'y-m-d'
            });
        });
    </script>
</body>
</html>