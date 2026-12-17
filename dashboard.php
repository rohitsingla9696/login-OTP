
<?php

session_start();

if (!isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true) {

    header("Location: index.html");
    exit;
}

$email = htmlspecialchars($_SESSION["user_email"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Dashboard</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            display: flex;
            min-height: 100vh;
            color: #263247;
        }

        /* Sidebar */

        .sidebar {
            width: 250px;
            background: #17243b;
            color: white;
            padding: 25px 18px;
            min-height: 100vh;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            padding: 10px;
            margin-bottom: 40px;
        }

        .logo span {
            color: #38bdf8;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .menu a:hover,
        .menu a.active {
            background: #263b5c;
            color: white;
        }

        /* Main Content */

        .main {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .topbar h2 {
            font-size: 25px;
        }

        .user {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-wrap: anywhere;
        }

        /* Welcome */

        .welcome {
            background: linear-gradient(120deg, #1e3a5f, #2563eb);
            color: white;
            padding: 35px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #dbeafe;
        }

        /* Cards */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .card h3 {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 18px;
        }

        .card h1 {
            font-size: 25px;
            color: #1e3a5f;
        }

        .icon {
            font-size: 27px;
            margin-bottom: 15px;
        }

        /* Bottom Section */

        .bottom {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .section h2 {
            margin-bottom: 22px;
            font-size: 20px;
        }

        .info {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            overflow-wrap: anywhere;
        }

        .info span {
            color: #64748b;
        }

        .status {
            color: #16a34a;
            font-weight: bold;
        }

        /* Logout */

        .logout {
            margin-top: 30px;
        }

        .logout button {
            width: 100%;
            padding: 13px;
            background: #ef4444;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .logout button:hover {
            background: #dc2626;
        }

        footer {
            text-align: center;
            color: #94a3b8;
            margin-top: 35px;
            font-size: 13px;
        }

        /* Responsive */

        @media(max-width: 900px) {

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .bottom {
                grid-template-columns: 1fr;
            }

        }

        @media(max-width: 600px) {

            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .logo {
                margin-bottom: 15px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu a {
                padding: 10px;
                margin: 0;
                font-size: 13px;
            }

            .main {
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 23px;
            }

        }

    </style>

</head>

<body>

    <!-- Sidebar -->

    <aside class="sidebar">

        <div class="logo">
            My<span>Dashboard</span>
        </div>

        <nav class="menu">

            <a href="dashboard.php" class="active">🏠 Dashboard</a>

            <a href="#profile">👤 My Profile</a>

            <a href="#activity">📊 Activity</a>

            <a href="#settings">⚙️ Settings</a>

        </nav>

        <form action="logout.php" method="POST" class="logout">

            <button type="submit">🚪 Logout</button>

        </form>

    </aside>


    <!-- Main Content -->

    <main class="main">

        <!-- Topbar -->

        <div class="topbar">

            <h2>Dashboard</h2>

            <div class="user">
                👤 <?php echo $email; ?>
            </div>

        </div>


        <!-- Welcome Section -->

        <div class="welcome">

            <h1>Welcome Back! 🎉</h1>

            <p>
                You have successfully logged into your account.
                Welcome to your personal dashboard.
            </p>

        </div>


        <!-- Statistics Cards -->

        <div class="cards">

            <div class="card">

                <div class="icon">👤</div>

                <h3>Account Status</h3>

                <h1>Active</h1>

            </div>


            <div class="card">

                <div class="icon">🔐</div>

                <h3>Login Method</h3>

                <h1>Email OTP</h1>

            </div>


            <div class="card">

                <div class="icon">✅</div>

                <h3>Verification</h3>

                <h1>Verified</h1>

            </div>

        </div>


        <!-- Bottom Section -->

        <div class="bottom">

            <!-- Profile -->

            <div class="section" id="profile">

                <h2>👤 Account Information</h2>

                <div class="info">

                    <span>Email Address</span>

                    <strong><?php echo $email; ?></strong>

                </div>

                <div class="info">

                    <span>Login Status</span>

                    <strong class="status">Online</strong>

                </div>

                <div class="info">

                    <span>Login Security</span>

                    <strong>Email OTP</strong>

                </div>

                <div class="info">

                    <span>Account Type</span>

                    <strong>Standard User</strong>

                </div>

            </div>


            <!-- Activity -->

            <div class="section" id="activity">

                <h2>📊 Recent Activity</h2>

                <div class="info">

                    <span>OTP Verification</span>

                    <strong class="status">Success</strong>

                </div>

                <div class="info">

                    <span>Email Login</span>

                    <strong class="status">Success</strong>

                </div>

                <div class="info">

                    <span>Account Security</span>

                    <strong class="status">Protected</strong>

                </div>

            </div>

        </div>


        <footer>
            © 2026 MyDashboard. All Rights Reserved.
        </footer>

    </main>

</body>

</html>
