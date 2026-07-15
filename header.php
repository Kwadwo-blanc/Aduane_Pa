<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adehye Catering Services - Traditional taste, professional execution.</title>
    <!-- Google Fonts for premium typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=1.2">
    <style>
        /* Specific header CTA overrides */
        .header-cta {
            background-color: var(--accent-color);
            color: #ffffff !important;
            padding: 0.5rem 1.2rem !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
            margin-left: 2rem !important;
            transition: all 0.3s ease !important;
            border: 1px solid var(--accent-color) !important;
            text-align: center;
        }
        .header-cta:hover {
            background-color: var(--accent-hover) !important;
            border-color: var(--accent-hover) !important;
            box-shadow: 0 4px 12px rgba(27, 77, 62, 0.15);
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <header>
        <a href="index.php" class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent-color);">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
            ADEHYE CATERING
        </a>
        <nav>
            <?php 
                $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
            <a href="menu.php" class="<?php echo ($current_page == 'menu.php') ? 'active' : ''; ?>">Menu & Packages</a>
            <a href="contact.php" class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact & Enquiries</a>
            <a href="admin/login.php" class="<?php echo (strpos($_SERVER['PHP_SELF'], 'admin/') !== false) ? 'active' : ''; ?>">Staff Portal</a>
            <a href="booking.php" class="header-cta">Book Event</a>
        </nav>
    </header>
    <main>