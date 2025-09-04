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
    <div class="flex-1 flex flex-col min-h-screen">
        <!-- Toggle Button -->
        <button id="menuToggle" class="md:hidden p-4 focus:outline-none">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <main class="container mx-auto px-4 py-12 flex-grow">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-orange-800">Terminals</h1>
                <div class="text-gray-600 mt-2">
                    <?php include_once("php_includes/date_time.php"); ?>
                </div>
            </div>

                <div class="flex flex-col md:flex-row gap-8">
    				<!-- Espana Terminal -->
    				<div class="flex-1 bg-white shadow-lg rounded-lg p-6">
        				<h2 class="text-2xl font-semibold text-orange-800 mb-4">España Terminal</h2>
        				<iframe 
            				width="100%" 
            				height="300" 
            				frameborder="0" 
            				scrolling="no"
            				class="rounded-lg"
            				src="https://maps.google.com.ph/maps?f=q&amp;source=s_q&amp;hl=en&amp;q=Dimple+Star,+836BAntipoloStSampaloc,521,Manila&amp;z=14&amp;output=embed">
        				</iframe>
        				<p class="mt-2">
            				<a href="https://www.google.com/maps/place/Dimple+Star/" class="text-orange-600 hover:underline">
                				View Larger Map
            				</a>
        				</p>
       					<h3 class="text-lg font-semibold text-gray-700 mt-4">
            				Contact: +63-02-985-1451 / +63-908-926-9163
        				</h3>
    				</div>

    				<!-- San Jose Terminal -->
    				<div class="flex-1 bg-white shadow-lg rounded-lg p-6">
        				<h2 class="text-2xl font-semibold text-orange-800 mb-4">San Jose Terminal</h2>
        				<iframe 
            				width="100%" 
            				height="300" 
            				frameborder="0" 
            				scrolling="no"
            				class="rounded-lg"
            				src="https://maps.google.com.ph/maps?f=q&amp;source=s_q&amp;hl=en&amp;q=Dimple+Star+Transport,+BonifacioSt,SanJose,OccidentalMindoro&amp;z=14&amp;output=embed">
        				</iframe>
        				<p class="mt-2">
            				<a href="https://www.google.com/maps/place/Dimple+Star+Transport/" class="text-orange-600 hover:underline">
                				View Larger Map
            				</a>
        				</p>
       		 			<h3 class="text-lg font-semibold text-gray-700 mt-4">
            				Contact: +63-02-985-1451 / +63-908-926-9163
        				</h3>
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
