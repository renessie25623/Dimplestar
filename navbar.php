<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Side Panel (for mobile) -->
<div class="side-panel" id="side-panel">
    <!-- Logo + Company Name inside side panel -->
    <div class="text-center mb-6">
        <img src="images/logo.png" alt="Dimple Star Transport" class="h-14 mx-auto">
        <h2 class="text-xl font-bold text-orange-700 mt-2">Dimple Star Transport</h2>
    </div>
    <ul>
        <li><a href="index.php" class="nav-link px-4 py-2 rounded smooth-transition block">Home</a></li>
        <li><a href="about.php" class="nav-link px-4 py-2 rounded smooth-transition block">About Us</a></li>
        <li><a href="terminal.php" class="nav-link px-4 py-2 rounded smooth-transition block">Terminals</a></li>
        <li><a href="routeschedule.php" class="nav-link px-4 py-2 rounded smooth-transition block">Routes / Schedules</a></li>
        <li><a href="contact.php" class="nav-link px-4 py-2 rounded smooth-transition block">Contact</a></li>
        <li><a href="book.php" class="nav-link px-4 py-2 rounded smooth-transition block">Book Now</a></li>
    </ul>
</div>

<!-- Overlay for closing the panel -->
<div class="overlay" id="overlay"></div>

<!-- Header -->
<header class="bg-orange-600 text-white shadow-lg relative z-10">
    <div class="container mx-auto px-4 py-4">
        <!-- Single row with everything -->
        <div class="flex items-center justify-between">
            <!-- Left side: Logo + Company Name -->
            <a href="index.php" class="flex items-center space-x-3 flex-shrink-0">
                <img src="images/logo.png" alt="Dimple Star Transport" class="h-12">
                <h1 class="text-xl lg:text-2xl font-bold">Dimple Star Transport</h1>
            </a>
            
            <!-- Center: Desktop Navigation -->
            <nav class="hidden md:flex space-x-4 lg:space-x-6 mx-6">
                <a href="index.php" class="nav-link px-3 py-2 rounded smooth-transition hover:bg-orange-700">Home</a>
                <a href="about.php" class="nav-link px-3 py-2 rounded smooth-transition hover:bg-orange-700">About Us</a>
                <a href="terminal.php" class="nav-link px-3 py-2 rounded smooth-transition hover:bg-orange-700">Terminals</a>
                <a href="routeschedule.php" class="nav-link px-3 py-2 rounded smooth-transition hover:bg-orange-700">Routes</a>
                <a href="contact.php" class="nav-link px-3 py-2 rounded smooth-transition hover:bg-orange-700">Contact</a>
                <a href="book.php" class="nav-link px-3 py-2 rounded smooth-transition hover:bg-orange-700">Book Now</a>
            </nav>
            
            <!-- Right side: Login/Logout + Mobile Hamburger -->
            <div class="flex items-center space-x-4">
                <!-- Login/Logout -->
                <div class="hidden sm:flex items-center space-x-4">
                    <?php
                        if(isset($_SESSION['email'])) {
                            $email = $_SESSION['email'];
                            echo "<span class='text-sm'>Welcome, $email!</span>";
                            echo "<a href='logout.php' class='text-amber-200 hover:text-white smooth-transition'>Logout</a>";
                        } else {
                            echo "<a href='signlog.php' class='text-amber-200 hover:text-white smooth-transition'>Login</a>";
                        }
                    ?>
                </div>
                
                <!-- Mobile Hamburger Menu Button -->
                <button id="hamburger-toggle" class="hamburger-menu md:hidden p-2 hover:bg-orange-700 rounded transition-colors text-white text-xl">
                    <i class="fas fa-bars" id="hamburger-icon"></i>
                </button>
            </div>
        </div>
    </div>
</header>