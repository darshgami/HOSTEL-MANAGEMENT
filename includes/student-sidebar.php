<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<!-- Sidebar navigation-->
<nav class="sidebar-nav">
    <ul id="sidebarnav">
        <li class="sidebar-item <?php echo ($currentPage == 'dashboard.php') ? 'selected' : ''; ?>"> 
            <a class="sidebar-link sidebar-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php" aria-expanded="false">
                <i data-feather="home" class="feather-icon"></i><span class="hide-menu">Dashboard</span>
            </a>
        </li>

        <li class="list-divider"></li>

        <li class="nav-small-cap"><span class="hide-menu">Features</span></li>
                            
        <li class="sidebar-item <?php echo ($currentPage == 'book-hostel.php') ? 'selected' : ''; ?>"> 
            <a class="sidebar-link sidebar-link <?php echo ($currentPage == 'book-hostel.php') ? 'active' : ''; ?>" href="book-hostel.php" aria-expanded="false">
                <i class="fas fa-plus-circle"></i><span class="hide-menu">Book Room</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($currentPage == 'room-list.php') ? 'selected' : ''; ?>"> 
            <a class="sidebar-link sidebar-link <?php echo ($currentPage == 'room-list.php') ? 'active' : ''; ?>" href="room-list.php" aria-expanded="false">
                <i class="fas fa-th-large"></i><span class="hide-menu">Room Gallery</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($currentPage == 'fees.php') ? 'selected' : ''; ?>"> 
            <a class="sidebar-link sidebar-link <?php echo ($currentPage == 'fees.php') ? 'active' : ''; ?>" href="fees.php" aria-expanded="false">
                <i class="fas fa-wallet"></i><span class="hide-menu">Fees & Payments</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($currentPage == 'room-details.php') ? 'selected' : ''; ?>"> 
            <a class="sidebar-link sidebar-link <?php echo ($currentPage == 'room-details.php') ? 'active' : ''; ?>" href="room-details.php" aria-expanded="false">
                <i class="fas fa-bed"></i><span class="hide-menu">My Room Details</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($currentPage == 'complaints.php') ? 'selected' : ''; ?>"> 
            <a class="sidebar-link sidebar-link <?php echo ($currentPage == 'complaints.php') ? 'active' : ''; ?>" href="complaints.php" aria-expanded="false">
                <i class="fas fa-headset"></i><span class="hide-menu">Support & Complaints</span>
            </a>
        </li>

        <li class="sidebar-item <?php echo ($currentPage == 'notifications.php') ? 'selected' : ''; ?>"> 
            <a class="sidebar-link sidebar-link <?php echo ($currentPage == 'notifications.php') ? 'active' : ''; ?>" href="notifications.php" aria-expanded="false">
                <i class="fas fa-bell"></i><span class="hide-menu">Notifications</span>
            </a>
        </li>
    </ul>
</nav>
<!-- End Sidebar navigation -->