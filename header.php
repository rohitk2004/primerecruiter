<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'PrimeRecruiter | Premium HR & Recruitment Services'; ?></title>
    <meta name="description" content="<?php echo $page_desc ?? 'PrimeRecruiter connects top talent with industry-leading companies. Discover premium HR services, executive search, and career opportunities.'; ?>">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Mobile Menu Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Navbar -->
    <nav class="navbar <?php echo ($current_page !== 'index.php') ? 'solid' : ''; ?>">
        <a href="index.php" class="logo">Prime<span>Recruiter</span></a>

        <div class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="services.php" class="<?php echo $current_page == 'services.php' ? 'active' : ''; ?>">Services</a></li>
            <li><a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a></li>
            <li><a href="contact.php" class="btn-primary nav-btn">Contact Us</a></li>
        </ul>
    </nav>
