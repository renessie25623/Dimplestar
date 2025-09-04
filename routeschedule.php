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
<div class="content max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-lg mt-6">
    <div class="text-center mb-6">
		<h1 class="text-3xl font-bold text-orange-800">Routes/Schedules</h1>
        <h3 class="text-gray-600">
            <?php include_once("php_includes/date_time.php"); ?>
        </h3>
    </div>

    <div class="text-center mb-4">
        <img src="images/route.png" width="820" class="mx-auto">
        <h2 class="text-md font-medium mt-2">(All trips are vice versa)</h2>
    </div>
    <hr class="mb-6">

    <table class="w-4/5 mx-auto border-collapse">
        <tr class="bg-orange-100">
            <td class="p-2 font-bold text-center">Origin</td>
            <td class="p-2 font-bold text-center">Regular Schedule</td>		
            <td class="p-2 font-bold text-center">Destination</td>
        </tr>
        <tr>
            <td class="p-2 text-center">Ali Mall Cubao Terminal</td>
            <td class="p-2 text-center">9:00 am / 10:00 am / 1:00 pm / 4:00pm</td>		
            <td class="p-2 text-center">San Jose</td>
        </tr>
        <tr>
            <td class="p-2 text-center">Alabang Terminal</td>
            <td class="p-2 text-center">6:00 am / 7:00 am / 2:00 pm / 6:00 pm / 10:00 pm</td>	
            <td class="p-2 text-center">San Jose</td>
        </tr>
        <tr>
            <td class="p-2 text-center">Cabuyao Terminal</td>
            <td class="p-2 text-center">8:00 am / 9:00 am / 4:00 pm / 8:00 pm</td>		
            <td class="p-2 text-center">San Jose</td>
        </tr>
        <tr>
            <td class="p-2 text-center">Espana Terminal</td>
            <td class="p-2 text-center">4:30 am / 5:30 am / 12:00 am / 4:00 pm / 8:00 pm</td>	
            <td class="p-2 text-center">San Jose</td>
        </tr>
        <tr>
            <td class="p-2 text-center">San Lazaro Terminal</td>
            <td class="p-2 text-center">3:00 am / 4:30 am / 11:00 am / 3:00 pm / 7:00 pm</td>	
            <td class="p-2 text-center">San Jose</td>
        </tr>
        <tr>
            <td class="p-2 text-center">Pasay Terminal</td>
            <td class="p-2 text-center">5:00 am / 6:00 am / 1:00 pm / 3:00pm</td>	
            <td class="p-2 text-center">San Jose</td>
        </tr>
    </table>
</div>

    <!-- Footer -->
	<br>
					</br>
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
