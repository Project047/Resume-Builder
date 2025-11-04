<?php 
// Base URL for the modules
$baseURL = "http://localhost/main-project";

// Module paths
$resumeBuilderPath = "$baseURL/resumebuilder/";
$portfolioModule1Path = "$baseURL/portfolio/main-1/";
$portfolioModule2Path = "$baseURL/portfolio/main-2/";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Myresume: A Portfolio Website</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <header>
        <nav>
            <div class="nav-logo"><span class="nav-name">Myresume</span></div>
            <div class="nav-menu">
                <ul class="nav_menu_list">
                    <li class="nav_list"><a href="#services" class="nav-link">Resume Builder Service</a></li>
                    <li class="nav_list"><a href="#portfolio" class="nav-link">Portfolio Design</a></li>
                    <li class="nav_list"><a href="#contact" class="nav-link">Contact Us</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- About Us Section -->
    <section id="about" class="about reveal">
        <h2>About Our Service</h2>
        <p>Our resume builder and portfolio design services are completely free! If you like our demo portfolio, feel
            free to contact us.</p>
        <button onclick="openInSameTab('<?php echo $resumeBuilderPath; ?>')" class="cta-button">Get Started</button>
    </section>

    <!-- Services Section -->
    <section id="services" class="services reveal">
        <div class="service-content">
            <div class="service-image"><img src="assets/main.jpg" alt="Resume Builder" width="300"></div>
            <div class="service-text">
                <h2>Resume Builder Service</h2>
                <p>Our Resume Builder service offers a wide range of customization options, allowing you to create a
                    personalized, professional resume tailored to your needs.</p>
                <button onclick="openInSameTab('<?php echo $resumeBuilderPath; ?>')" class="cta-button">Start Resume
                    Builder</button>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio reveal">
        <h2>Portfolio Design</h2>
        <p>Explore our portfolio design services:</p>
        <div class="portfolio-container">
            <div class="portfolio-item">
                <img src="assets/portfolio-static.jpg" alt="Static Portfolio">
                <button onclick="openInSameTab('<?php echo $portfolioModule1Path; ?>')" class="cta-button">View Static
                    Portfolio Demo</button>
            </div>
            <div class="portfolio-item">
                <img src="assets/portfolio-dynamic_main.jpg" alt="Dynamic Portfolio">
                <button onclick="openInSameTab('<?php echo $portfolioModule2Path; ?>')" class="cta-button">View Dynamic
                    Portfolio Demo</button>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact reveal">
        <h2>Contact Us</h2>
        <p>If you are interested in our services or have any queries, don't hesitate to contact us:</p>
        <p>Email: <a href="mailto:mysteriousman0947@gmail.com">myresume@gmail.com</a></p>
        <p>Phone: +91 123-4567-890</p>
    </section>

    <footer>
        <p>&copy; 2024 Resumebuilder. All rights reserved.</p>
    </footer>

    <script src="assets/script.js"></script>
</body>

</html>