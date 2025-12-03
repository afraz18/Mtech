<?php
// Determine the current page to set active menu item
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <!-- Logo Always at Top -->
    <div class="app-brand justify-content-center" style="padding-top: 10px;">
        <a href="index.php" class="app-brand-link gap-2">
            <img src="images/gallery/dark-logo.png" alt="Logo" style="width:230px;height:50px;">
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none" onclick="toggleMenu()">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <!-- Push Menu Items Below -->
    <div class="menu-inner-shadow" style="margin-top: 30px;"></div>

    <ul class="menu-inner py-1" style="margin-top: 20px;">
        <li class="menu-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
            <a href="index.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'admin_view_service.php' ? 'active' : ''; ?>">
            <a href="admin_view_service.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-briefcase-alt"></i>
                <div>View Services</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'admin_service.php' ? 'active' : ''; ?>">
            <a href="admin_service.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-briefcase-alt"></i>
                <div>Manage Services</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'admin_add_service_fact.php' ? 'active' : ''; ?>">
            <a href="admin_add_service_fact.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-info-circle"></i>
                <div>Service Facts</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'admin_servicef&q.php' ? 'active' : ''; ?>">
            <a href="admin_servicef&q.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-category-alt"></i>
                <div>Manage Services F&Q</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>">
            <a href="gallery.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-image"></i>
                <div>Gallery</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'gallery-edit.php' ? 'active' : ''; ?>">
            <a href="gallery-edit.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-image"></i>
                <div>Manage Gallery</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'enquiry.php' ? 'active' : ''; ?>">
            <a href="enquiry.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-message-square-dots"></i>
                <div>Enquiries</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'admin_about_us.php' ? 'active' : ''; ?>">
            <a href="admin_about_us.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book"></i>
                <div>About Us</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'admin_contact.php' ? 'active' : ''; ?>">
            <a href="admin_contact.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-phone"></i>
                <div>Contact Us</div>
            </a>
        </li>
       
        <li class="menu-item <?php echo $current_page == 'setting.php' ? 'active' : ''; ?>">
            <a href="setting.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div>Settings</div>
            </a>
        </li>
        <li class="menu-item <?php echo $current_page == 'logout.php' ? 'active' : ''; ?>">
            <a href="logout.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-exit"></i>
                <div>Log Out</div>
            </a>
        </li>
    </ul>
</aside>

<style>
    /* Sidebar */
    #layout-menu {
        width: 260px;
        transition: transform 0.3s ease-in-out;
        z-index: 1050;
        background: linear-gradient(180deg, #4f46e5 0%, #3b82f6 100%);
        color: #ffffff;
    }

    .menu-inner-shadow {
        background: none;
    }

    .menu-item .menu-link {
        color: #ffffff;
        border-radius: 6px;
        transition: background-color 0.2s;
        margin: 0 8px;
    }

    .menu-item .menu-link:hover {
        background-color: rgba(79, 70, 229, 0.1);
    }

    .menu-item.active .menu-link {
        background-color: rgba(79, 70, 229, 0.2);
        font-weight: 600;
    }

    .app-brand-link img {
        transition: transform 0.2s;
    }

    .app-brand-link:hover img {
        transform: scale(1.05);
    }

    /* Mobile Sidebar */
    @media (max-width: 991px) {
        #layout-menu {
        
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            transform: translateX(-100%);
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.15);
        }

        #layout-menu.active {
            transform: translateX(0);
        }
    }
</style>