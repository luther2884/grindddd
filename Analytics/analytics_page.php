<?php
session_start();
if (!isset($_SESSION["admin_id"]) && !isset($_SESSION["username"])) {
    header("Location: ../Auth/admin_login.php");
    exit();
}

require_once __DIR__ . '/../Includes/db.php';

// Handle both admin and user sessions
if (isset($_SESSION["admin_id"])) {
    // Admin session - get fresh data from database
    $adminId = $_SESSION["admin_id"];
    $stmt = $conn->prepare("SELECT full_name, email, profile_photo, rank FROM admins WHERE id = ?");
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    if ($admin) {
        $fullname = $admin['full_name'];
        $userRole = 'admin';
        
        // Update session with fresh data
        $_SESSION['admin_name'] = $fullname;
        $_SESSION['fullname'] = $fullname;
        $_SESSION['profile_picture'] = $admin['profile_photo'] ? '../' . $admin['profile_photo'] : '../Assets/images/admin-colored.png';
        $_SESSION['role'] = 'admin';
    } else {
        $fullname = $_SESSION["admin_name"] ?? 'Admin';
        $userRole = 'admin';
    }
} else {
    // Legacy user session
    $username = $_SESSION["username"];
    $userRole = $_SESSION["role"] ?? 'user';
    
    $query = $conn->prepare("SELECT fullname FROM users WHERE username = ?");
    $query->bind_param("s", $username);
    $query->execute();
    $query->bind_result($fullname);
    $query->fetch();
    $query->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Analytics | Jail Management System</title>
    <link rel="stylesheet" href="../Assets/css/dashboard.css" />
    <link rel="stylesheet" href="../Assets/css/EnhancedSidebar.css" />
    <link rel="stylesheet" href="../Assets/css/Analytics.css" />
    <script src="https://kit.fontawesome.com/aa6d55bc68.js" crossorigin="anonymous"></script>
</head>
<body>
    <?php include __DIR__ . '/../Includes/sidebar.php'; ?>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <header class="header-container">
        <div class="sidebar-toggle-btn" id="sidebarToggle">
            <img src="../Assets/images/hamburger.png" height="20" width="20" alt="Toggle Sidebar">
        </div>
        <div class="head-logo">
            <img src="../Assets/images/pnp-main-logo.png?v=3" alt="logo" />
            <span class="logo-text">Navotas Police Jail Management System</span>
        </div>
    </header>

    <section id="main-content" class="main-content-container">
        <?php include __DIR__ . '/analytics_fragment.php'; ?>
    </section>

    <script src="../Assets/js/EnhancedSidebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
    <script src="../Assets/js/ComprehensiveAnalytics.js"></script>
</body>
</html>


