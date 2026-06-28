<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['email']) || !isset($_SESSION['is_admin'])) {
    header("Location: form.php");
    exit();
}

// Check if this admin's session exists in admin_sessions table
$adminCheck = $conn->query("SELECT * FROM admin_sessions WHERE admin_email = '{$_SESSION['email']}'");
if (!$adminCheck || $adminCheck->num_rows === 0) {
    // Admin session not found, clear session and redirect to login
    session_unset();
    session_destroy();
    header("Location: form.php");
    exit();
}

// Update last activity
$conn->query("UPDATE admin_sessions SET last_activity = NOW() WHERE admin_email = '{$_SESSION['email']}'");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - F TRACKER</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap">

    <style>
        :root {
            --clr-primary: #7380ec;
            --clr-danger: #ff7782;
            --clr-success: #41f1b6;
            --clr-white: #fff;
            --clr-info-dark: #7d8da1;
            --clr-info-light: #dce1eb;
            --clr-dark: #363949;
            --clr-warnig: #ff4edc;
            --clr-light: rgba(132, 139, 200, 0.18);
            --clr-primary-variant: #111e88;
            --clr-dark-variant: #677483;
            --clr-color-background: #f6f6f9;

            --card-border-radius: 2rem;
            --border-radius-1: 0.4rem;
            --border-radius-2: 0.8rem;
            --border-radius-3: 1.2rem;

            --card-padding: 1.8rem;
            --padding-1: 1.2rem;
            --box-shadow: 0 2rem 3rem var(--clr-light);
        }

        .dark-theme-variables {
            --clr-color-background: #181a1e;
            --clr-white: #202528;
            --clr-light: rgba(0, 0, 0, 0.4);
            --clr-dark: #edeffd;
            --clr-dark-variant: #677483;
            --box-shadow: 0 2rem 3rem var(--clr-light)
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration: none;
            border: 0;
            list-style: none;
            appearance: none;
        }

        body {
            font-family: sans-serif;
            width: 100vw;
            height: 100vh;
            font-size: 0.88rem;
            user-select: none;
            overflow-x: hidden;
            background-color: var(--clr-color-background);
        }

        .container {
            display: grid;
            width: 96%;
            gap: 1.8rem;
            grid-template-columns: 14rem auto 14rem;
            margin: 0 auto;
        }

        a {
            color: var(--clr-dark);
        }

        h1 {
            font-weight: 800;
            font-size: 1.8rem;
        }

        h2 {
            font-size: 1.4rem;
        }

        h3 {
            font-size: 0.87rem;
        }

        h4 {
            font-size: 0.8rem;
        }

        h5 {
            font-size: 0.77rem;
        }

        small {
            font-size: 0.75rem;
        }

        .profile-photo img {
            width: 2.8rem;
            height: 2.8rem;
            border-radius: 50%;
            overflow: hidden;
        }

        .text-muted {
            color: var(--clr-info-dark);
        }

        p {
            color: var(--clr-dark-variant);
        }

        b {
            color: var(--clr-dark);
        }

        .primary {
            color: var(--clr-primary);
        }

        .success {
            color: var(--clr-success);
        }

        .danger {
            color: var(--clr-danger);
        }

        .warning {
            color: var(--clr-warnig);
        }

        .secondary {
            color: var(--clr-info-dark);
        }

        /* aside */
        aside {
            height: 100vh;
        }

        aside .top {
            background-color: var(--clr-white);
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin: 1.4rem;
        }

        aside .logo {
            display: flex;
            gap: 1rem;
        }

        /* ************sidebar ********** */
        aside .sidebar {
            background-color: var(--clr-white);
            display: flex;
            flex-direction: column;
            height: 85vh;
            position: relative;
            top: 1rem;
        }

        aside h3 {
            font-weight: 400;
        }

        aside .sidebar a {
            display: flex;
            color: var(--clr-info-dark);
            margin-left: 2rem;
            gap: 1rem;
            align-items: center;
            height: 3.2rem;
            transition: all .1s ease-in;
            cursor: pointer;
        }

        aside .sidebar a span {
            font-size: 1.6rem;
            transition: all .1s ease-in;
        }

        aside .sidebar a:last-child {
            position: absolute;
            bottom: 1rem;
            width: 100%;
        }

        aside .sidebar a.active:hover {
            background-color: var(--clr-light);
            color: var(--clr-primary);
            margin-left: 0;
        }

        aside .sidebar a.active {
            background-color: var(--clr-light);
            color: var(--clr-primary);
            margin-left: 0;
        }

        aside .sidebar a.active::before {
            content: '';
            width: 6px;
            height: 100%;
            background-color: var(--clr-primary);
        }

        aside .sidebar a:hover {
            color: var(--clr-primary);
        }

        aside .sidebar a:hover span {
            margin-left: 1rem;
            transition: .4s ease;
        }

        aside .sidebar a span.msg_count {
            background-color: var(--clr-danger);
            color: var(--clr-white);
            padding: 2px 5px;
            font-size: 11px;
            border-radius: var(--border-radius-1);
        }

        /* ************ Start Main Section Style ********* */
        main {
            margin-top: 1.4rem;
            width: auto;
        }

        main input {
            background-color: transparent;
            border: 0;
            outline: 0;
            color: var(--clr-dark);
        }

        main .date {
            display: inline-block;
            background-color: var(--clr-white);
            border-radius: var(--border-radius-1);
            margin: 1rem;
            padding: 0.5rem 1.6rem;
        }

        main .insights {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.6rem;
        }

        main .insights>div {
            background-color: var(--clr-white);
            padding: var(--card-padding);
            border-radius: var(--card-border-radius);
            margin-top: 1rem;
            box-shadow: var(--box-shadow);
            transition: all .3s ease;
        }

        main .insights>div:hover {
            box-shadow: none;
        }

        main .insights>div span {
            background-color: coral;
            padding: 0.5rem;
            border-radius: 50%;
            color: var(--clr-white);
            font-size: 2rem;
        }

        main .insights>div.expenses span {
            background: var(--clr-danger);
        }

        main .insights>div.income span {
            background: var(--clr-success);
        }

        main .insights>div.middle {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        main .insights>div.middle h1 {
            font-size: 1.6rem;
        }

        main h1 {
            color: var(--clr-dark);
        }

        main .insights h1 {
            columns: var(--clr-dark);
        }

        main .insights h3 {
            color: var(--clr-dark);
        }

        main .insights p {
            color: var(--clr-dark);
        }

        main .insights .progress {
            position: relative;
            height: 80px;
            width: 80px;
            border-radius: 50px;
        }

        main .insights svg {
            height: 150px;
            width: 150px;
            position: absolute;
            top: 0;
        }

        main .insights svg circle {
            fill: none;
            stroke: var(--clr-primary);
            transform: rotate(270, 80, 80);
            stroke-width: 5;
        }

        main .insights .sales svg circle {
            stroke-dashoffset: 10;
            stroke-dasharray: 150;
        }

        main .insights .expenses svg circle {
            stroke-dashoffset: 0;
            stroke-dasharray: 150;
        }

        main .insights .income svg circle {
            stroke: var(--clr-success);
        }

        main .insights .progress .number {
            position: absolute;
            top: 5%;
            left: 5%;
            height: 100%;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        main .recent_order {
            margin-top: 2rem;
        }

        main .recent_order h1 {
            color: var(--clr-dark);
            padding: 3rem;
        }

        main .recent_order table {
            background-color: var(--clr-white);
            width: 100%;
            border-radius: var(--card-border-radius);
            padding: var(--card-padding);
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: all .3s ease;
            color: var(--clr-dark);
        }

        main .recent_order table:hover {
            box-shadow: none;
        }

        main table tbody tr {
            height: 3.8rem;
            border-bottom: 1px solid var(--clr-white);
            color: var(--clr-dark-variant);
        }

        main table tbody td {
            height: 3.8rem;
            border-bottom: 1px solid var(--clr-dark);
        }

        main table tbody tr:last-child td {
            border: none;
        }

        main .recent_order a {
            text-align: center;
            display: block;
            margin: 1rem;
        }

        /* ****** Start Right Side Style******* */
        .right {
            margin-top: 1.4rem;
        }

        .right h2 {
            color: var(--clr-dark);
        }

        .right .top {
            display: flex;
            justify-content: start;
            gap: 2rem;
        }

        .right .top button {
            display: none;
        }

        .right .theme-toggler {
            background-color: var(--clr-white);
            display: flex;
            justify-content: space-between;
            height: 1.6rem;
            width: 4.2rem;
            cursor: pointer;
            border-radius: var(--border-radius-1);
        }

        .right .theme-toggler span {
            font-size: 1.2rem;
            width: 50%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .right .theme-toggler span.active {
            background-color: var(--clr-primary);
            color: white;
        }

        .right .top .profile {
            display: flex;
            gap: 2rem;
            text-align: center;
        }

        .right .info h3 {
            color: var(--clr-dark);
        }

        .right .item h3 {
            color: var(--clr-dark);
        }

        /* Recent Update */
        .right .recent_updates {
            margin-top: 4rem;
            margin-left: -20px;
        }

        .right .recent_updates .updates {
            background-color: var(--clr-white);
            padding: 3rem;
            padding: var(--card-padding);
            border-radius: var(--card-border-radius);
            box-shadow: var(--box-shadow);
            transition: all .3s ease;
        }

        .right .recent_updates .updates:hover {
            box-shadow: none;
        }

        .right .recent_updates .update {
            display: grid;
            grid-template-columns: 2.6rem auto;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        /* Sales Analytics */
        .right .sales_analytics {
            margin-top: 2rem;
        }

        .right .sales_analytics .item {
            background-color: var(--clr-white);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1;
            margin: 10px 0;
            width: 100%;
            margin-bottom: 0.8rem;
            padding: 1.4rem var(--card-padding);
            border-radius: var(--border-radius-3);
            box-shadow: var(--box-shadow);
        }

        .right .sales_analytics .item:hover {
            box-shadow: none;
        }

        .right .sales_analytics .item .icon {
            background-color: coral;
            padding: 0.6rem;
            color: var(--clr-white);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            line-height: 50px;
            align-items: center;
        }

        .right .sales_analytics .item:nth-child(3) .icon {
            background-color: var(--clr-success);
        }

        .right .sales_analytics .item:nth-child(4) .icon {
            background-color: var(--clr-danger);
        }

        .add_products div {
            display: flex;
            height: 60px;
            width: 100%;
            text-align: center;
            justify-content: center;
            align-items: center;
            border: 2px dashed;
            color: var(--clr-dark-variant);
            margin-bottom: 40px;
        }

        .page-content {
            display: none;
        }

        .page-content.active {
            display: block;
        }

        .logout-container {
            background-color: white;
            border-radius: 5px;
            padding: 5rem;
            justify-items: center;
            margin: 15rem;
            height: 50%;
            width: 50%;
            margin-left: 23rem;
        }

        .logout-container h1 {
            color: black;
            font-weight: 900;
            font-size: xx-large;
            border: white;
            margin: 0;
        }

        /* Close icon for sidebar */
        .close {
            cursor: pointer;
        }

        /* ******** Media Query ****** */
        @media screen and (max-width:1200px) {
            .container {
                width: 94%;
                grid-template-columns: 7rem auto 14rem;
            }

            aside .sidebar h3 {
                display: none;
            }

            aside .sidebar a:last-child {
                position: relative;
                margin-top: 1.8rem;
            }

            main .insights {
                display: grid;
                grid-template-columns: repeat(1, 1fr);
            }
        }

        /* Media Query for Phones */
        @media screen and (max-width:768px) {
            .container {
                width: 100%;
                grid-template-columns: repeat(1, 1fr);
            }

            aside {
                position: fixed;
                width: 18rem;
                z-index: 3;
                background: var(--clr-white);
                display: none;
                left: -100px;
                animation: menuAni 1s forwards;
            }

            @keyframes menuAni {
                to {
                    left: 0;
                }
            }

            aside .logo h2 {
                display: inline;
            }

            aside .sidebar h3 {
                display: inline;
            }

            aside .sidebar a {
                width: 100%;
                height: 3.4rem;
            }

            aside .top div.close span {
                display: inline;
                position: absolute;
                right: 0;
                margin-right: 30px;
                font-size: 35px;
            }

            .right .top {
                position: fixed;
                top: 0;
                left: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 0 0.8rem;
                background: var(--clr-white);
                width: 100%;
                height: 4.6rem;
                z-index: 2;
                box-shadow: 0 1rem 1rem var(--box-shadow);
                margin: 0;
            }

            main .insights {
                display: grid;
                grid-template-columns: repeat(1, 1fr);
                gap: 1.6rem;
                padding: 40px;
            }

            main .recent_order {
                padding: 30px;
                margin: 0 auto;
            }

            .right .profile {
                position: absolute;
                left: 70%;
            }

            .right .recent_updates {
                padding: 50px;
            }

            .right .sales_analytics {
                padding: 30px;
            }

            .add_products {
                padding: 30px;
            }

            .right .top button {
                display: inline-block;
                background: transparent;
                cursor: pointer;
                color: var(--clr-dark);
                position: absolute;
                left: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- aside section start -->
        <aside>
            <div class="top">
                <div class="logo">
                    <h2>F <span class="danger">TRACKER</span></h2>
                </div>
                <div class="close" id="close_btn">
                    <span class="material-symbols-sharp">close</span>
                </div>
            </div>

            <div class="sidebar">
                <a class="nav-link active" data-page="dashboard">
                    <span class="material-symbols-sharp">grid_view</span>
                    <h3>Dashboard</h3>
                </a>
                <a class="nav-link" data-page="users">
                    <span class="material-symbols-sharp">person_outline</span>
                    <h3>Users</h3>
                </a>
                <a class="nav-link" data-page="messages">
                    <span class="material-symbols-sharp">mail_outline</span>
                    <h3>Messages</h3><span class="msg_count">14</span>
                </a>
                <a class="nav-link" href="logout.php">
                    <span class="material-symbols-sharp">logout</span>
                    <h3>Logout</h3>
                </a>
            </div>
        </aside>

        <!-- main section start -->
        <main>
            <!-- Dashboard Page -->
            <div id="dashboard" class="page-content active">
                <h1>Dashboard</h1>

                <div class="date">
                    <input type="date">
                </div>

                <div class="recent_order">
                    <h1>Recent Requests</h1>
                    <table>
                        <thead>
                            <tr>
                                <th>User Name</th>
                                <th>User Number</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="secondary">Aqash</td>
                                <td class="secondary">1</td>
                                <td class="secondary">1 Hour ago</td>
                                <td class="danger">Pending</td>
                                <td class="secondary">Trainer</td>
                            </tr>
                            <tr>
                                <td class="secondary">Osama</td>
                                <td class="secondary">2</td>
                                <td class="secondary">2 Hours Ago</td>
                                <td class="danger">Pending</td>
                                <td class="secondary">Register User</td>
                            </tr>
                            <tr>
                                <td class="secondary">Jawad</td>
                                <td class="secondary">3</td>
                                <td class="secondary">3 Hours Ago</td>
                                <td class="danger">Pending</td>
                                <td class="secondary">Register User</td>
                            </tr>
                            <tr>
                                <td class="secondary">Saleem</td>
                                <td class="secondary">4</td>
                                <td class="secondary">4 Hours Ago</td>
                                <td class="danger">Pending</td>
                                <td class="secondary">Un-Register User</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Users Page -->
            <div id="users" class="page-content">
                <h1>Users</h1>

                <div class="date">
                    <input type="date">
                </div>

                <div class="insights">
                    <div class="sales">
                        <span class="material-symbols-sharp">contacts_product</span>
                        <div class="middle">
                            <div class="left">
                                <h1>Total Trainers</h1>
                            </div>
                            <div class="progress">
                                <div class="number"><h1>5</h1></div>
                            </div>
                        </div>
                    </div>

                    <div class="expenses">
                        <span class="material-symbols-sharp">account_circle_off</span>
                        <div class="middle">
                            <div class="left">
                                <h1>Un-Register Users</h1>
                            </div>
                            <div class="progress">
                                <div class="number"><h1>10</h1></div>
                            </div>
                        </div>
                    </div>

                    <div class="income">
                        <span class="material-symbols-sharp">how_to_reg</span>
                        <div class="middle">
                            <div class="left">
                                <h1>Register Users</h1>
                            </div>
                            <div class="progress">
                                <div class="number"><h1>30</h1></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages Page -->
            <div id="messages" class="page-content">
                <h1>Messages</h1>

                <div class="date">
                    <input type="date">
                </div>

                <div class="insights">
                    <div class="sales">
                        <span class="material-symbols-sharp">comment</span>
                        <div class="middle">
                            <div class="left">
                                <h1>Incoming</h1>
                            </div>
                            <div class="progress">
                                <div class="number"><h1>15</h1></div>
                            </div>
                        </div>
                        <small>Last 24 Hours</small>
                    </div>

                    <div class="expenses">
                        <span class="material-symbols-sharp">forward_to_inbox</span>
                        <div class="middle">
                            <div class="left">
                                <h1>Outgoing</h1>
                            </div>
                            <div class="progress">
                                <div class="number"><h1>5</h1></div>
                            </div>
                        </div>
                        <small>Last 24 Hours</small>
                    </div>

                    <div class="income">
                        <span class="material-symbols-sharp">draft</span>
                        <div class="middle">
                            <div class="left">
                                <h1>Draft</h1>
                            </div>
                            <div class="progress">
                                <div class="number"><h1>3</h1></div>
                            </div>
                        </div>
                        <small>Last 24 Hours</small>
                    </div>
                </div>
            </div>

            <!-- Logout Page -->
            <div id="logout" class="page-content">
                <div class="logout-container">
                    <h1>Thanks For Visiting</h1>
                </div>
            </div>
        </main>

        <!-- Right section start -->
        <div class="right">
            <div class="top">
                <button id="menu_bar">
                    <span class="material-symbols-sharp">menu</span>
                </button>
                <div class="theme-toggler">
                    <span class="material-symbols-sharp active">light_mode</span>
                    <span class="material-symbols-sharp">dark_mode</span>
                </div>
                <div class="profile">
                    <div class="info">
                        <p><b>Admin: <?php echo htmlspecialchars($_SESSION['name']); ?></b></p>
                        <small class="text-muted"></small>
                    </div>
                    <div class="profile-photo">
                        <img src="Img/profile-1.jpg" alt="Admin Profile">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar functionality
        const sideMenu = document.querySelector('aside');
        const menuBtn = document.querySelector('#menu_bar');
        const closeBtn = document.querySelector('#close_btn');
        const themeToggler = document.querySelector('.theme-toggler');
        const navLinks = document.querySelectorAll('.nav-link');
        const pageContents = document.querySelectorAll('.page-content');

        // Menu toggle
        menuBtn.addEventListener('click', () => {
            sideMenu.style.display = "block";
        });

        closeBtn.addEventListener('click', () => {
            sideMenu.style.display = "none";
        });

        // Theme toggler
        themeToggler.addEventListener('click', () => {
            document.body.classList.toggle('dark-theme-variables');
            themeToggler.querySelector('span:nth-child(1)').classList.toggle('active');
            themeToggler.querySelector('span:nth-child(2)').classList.toggle('active');
        });

        // Navigation
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();

                // Remove active class from all links
                navLinks.forEach(l => l.classList.remove('active'));

                // Add active class to clicked link
                link.classList.add('active');

                // Get page to show
                const pageName = link.getAttribute('data-page');

                // Hide all pages
                pageContents.forEach(page => {
                    page.classList.remove('active');
                });

                // Show selected page
                document.getElementById(pageName).classList.add('active');

                // Close sidebar on mobile
                if (window.innerWidth <= 768) {
                    sideMenu.style.display = "none";
                }

                // Handle logout
                if (pageName === 'logout') {
                    alert('You have been logged out!');
                    // Redirect or refresh page
                    window.location.href = 'index.html';
                }
            });
        });
    </script>
    <script src="logout_confirm.js"></script>
</body>

</html>
