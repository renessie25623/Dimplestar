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
        <main class="container mx-auto px-4 py-6 flex-grow">
            
            <!-- Centered Title and Date/Time Container -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-orange-800">Contact Us</h1>
                <div class="text-gray-600 mt-2">
                    <?php include_once("php_includes/date_time.php"); ?>
                </div>
            </div>

            <!-- Contact Info and Message Form in separate containers -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:h-full md:items-stretch">
                
                <!-- Contact Info Container -->
                <div class="bg-white rounded-lg shadow-md p-6 flex flex-col justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold text-orange-800 mb-4 text-center">Get in Touch with Us</h2>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-building text-orange-600 w-5"></i>
                                <span class="text-gray-700">Dimple Star Transport</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-map-marker-alt text-orange-600 w-5"></i>
                                <span class="text-gray-700">Block 1 Lot 10, Southpoint Subd.</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-map-marker-alt text-orange-600 w-5"></i>
                                <span class="text-gray-700">Brgy Banay-Banay, Cabuyao, Laguna</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-phone text-orange-600 w-5"></i>
                                <span class="text-gray-700">0929 209 0712</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-envelope text-orange-600 w-5"></i>
                                <span class="text-gray-700">info@dimplestar.com</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-center mt-4">
                        <img src="slide/images/b2.png" alt="Bus Image" class="w- h-auto rounded-lg">
                    </div>
                </div>

                <!-- Message Form Container -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-semibold text-orange-800 mb-4 text-center">Send us a Message</h2>
                    <form class="space-y-4" action="messageexec.php" method="POST">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-user text-orange-600 mr-2"></i>Name *
                            </label>
                            <input id="name" type="text" name="name" required 
                                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" 
                                   placeholder="Your full name" />
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-envelope text-orange-600 mr-2"></i>Email *
                            </label>
                            <input id="email" type="email" name="email" required 
                                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" 
                                   placeholder="example@email.com" />
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-tag text-orange-600 mr-2"></i>Subject *
                            </label>
                            <input id="subject" type="text" name="subject" required 
                                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500" 
                                   placeholder="What is this about?" />
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-comment text-orange-600 mr-2"></i>Message *
                            </label>
                            <textarea id="message" name="message" rows="4" required
                                      class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 resize-vertical"
                                      placeholder="Tell us how we can help you..."></textarea>
                        </div>
                        
                        <div>
                            <button type="submit" 
                                    class="w-full bg-orange-600 text-white font-semibold py-3 px-4 rounded-lg shadow hover:bg-orange-700 smooth-transition flex items-center justify-center space-x-2">
                                <i class="fas fa-paper-plane"></i>
                                <span>Send Message</span>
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

    <script>
        $(document).ready(function(){
            $('#logo-toggle').click(function(e) {
                e.preventDefault();
                $('#side-panel').toggleClass('open');
                $('#overlay').toggleClass('active');
            });
            $('#overlay').click(function() {
                $('#side-panel').removeClass('open');
                $(this).removeClass('active');
            });
        });
    </script>
</body>
</html>