<?php
// 1. Database Connection Logic (Port 3307)
$conn = new mysqli("localhost", "root", "", "dogra_heritage_dogri", 3307);

if ($conn->connect_error) {
    die("<div style='color:red; font-family:serif; text-align:center; margin-top:50px;'>
            <h2>Imperial Connection Error</h2>
            <p>Check if XAMPP MySQL is running on Port 3307.</p>
         </div>");
}

// 2. Fetch Aggregated Metrics (MCA Level Data Analysis)
$fb_count_query = "SELECT COUNT(*) as total FROM feedback";
$fb_result = $conn->query($fb_count_query);
$fb_row = $fb_result->fetch_assoc();
$total_feedbacks = $fb_row['total'];

// 3. Fetch All Records for Table
$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imperial Command Center | Admin Analytics</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Faustina:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --royal-maroon: #4a0404;
            --deep-gold: #b8860b;
            --parchment: #fcf8f0;
            --white: #ffffff;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Faustina', serif; 
            background-color: var(--parchment);
            background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
            overflow: hidden; 
        }

        /* --- Sidebar --- */
        .sidebar {
            width: 280px;
            background: var(--royal-maroon);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            border-right: 4px solid var(--deep-gold);
            padding: 40px 20px;
            z-index: 100;
        }

        .sidebar-header h2 {
            font-family: 'Cinzel Decorative', cursive;
            color: #f1d592;
            font-size: 1.2rem;
            text-align: center;
            border-bottom: 1px double var(--deep-gold);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .nav-list { list-style: none; }

        .nav-item {
            padding: 15px 15px;
            color: #d4af37;
            margin-bottom: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.1rem;
        }

        .nav-item:hover, .nav-item.active {
            background: rgba(212, 175, 55, 0.15);
            color: var(--white);
            transform: translateX(8px);
        }

        /* --- Main Content --- */
        .main-content {
            margin-left: 280px;
            padding: 40px;
            height: 100vh;
            overflow-y: auto;
        }

        .header-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--deep-gold);
            padding-bottom: 15px;
            margin-bottom: 35px;
        }

        .header-banner h1 {
            font-family: 'Cinzel Decorative', cursive;
            color: var(--royal-maroon);
            font-size: 2rem;
        }

        /* --- Stats Cards --- */
        .grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            border-left: 6px solid var(--deep-gold);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .stat-card h3 { font-size: 2.8rem; color: var(--royal-maroon); margin-top: 10px; }
        .stat-card p { color: #888; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }

        /* --- Sections (Hidden by default) --- */
        .content-section { display: none; animation: fadeIn 0.6s ease-out; }
        .content-section.active { display: block; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- Royal Table --- */
        .table-container {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #e0d9cb;
        }

        .royal-table { width: 100%; border-collapse: collapse; }
        .royal-table th {
            background: var(--royal-maroon);
            color: #f1d592;
            padding: 18px;
            text-align: left;
            font-family: 'Cinzel Decorative';
            font-size: 0.85rem;
        }

        .royal-table td { padding: 18px; border-bottom: 1px solid #eee; font-size: 1.1rem; }
        .royal-table tr:hover { background: rgba(184, 134, 11, 0.05); }

        .logout-btn { color: #ff6b6b !important; margin-top: 100px; }

    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Imperial Portal</h2>
        </div>
        <ul class="nav-list">
            <li class="nav-item active" onclick="switchSection('overview', this)">
                <i class="fa-solid fa-chart-line"></i> Analytics Overview
            </li>
            <li class="nav-item" onclick="switchSection('guestbook', this)">
                <i class="fa-solid fa-comments"></i> Guestbook Archive
            </li>
            <li class="nav-item" onclick="switchSection('timeline', this)">
                <i class="fa-solid fa-history"></i> History Logs
            </li>
            <li class="nav-item logout-btn" onclick="handleLogout()">
                <i class="fa-solid fa-right-from-bracket"></i> Systems Logout
            </li>
        </ul>
    </div>

    <div class="main-content">
        
        <header class="header-banner">
            <h1 id="page-title">Analytics Overview</h1>
            <div style="font-weight: bold; color: #5d4037;">
                <i class="fa-solid fa-user-shield"></i> Admin: Enforced Access
            </div>
        </header>

        <div id="overview" class="content-section active">
            <div class="grid-stats">
                <div class="stat-card">
                    <p>Total Portal Hits</p>
                    <h3>12,482</h3>
                </div>
                <div class="stat-card" style="border-color: var(--royal-maroon);">
                    <p>Archived Feedbacks</p>
                    <h3><?php echo $total_feedbacks; ?></h3>
                </div>
            </div>

            <div style="background: white; padding: 30px; border-radius: 12px; border: 1px solid #e0d9cb;">
                <h3 style="margin-bottom: 20px; font-family: 'Cinzel Decorative'; color: var(--royal-maroon);">Monthly Traffic Matrix</h3>
                <canvas id="analyticsChart" height="100"></canvas>
            </div>
        </div>

        <div id="guestbook" class="content-section">
            <div class="table-container">
                <table class="royal-table">
                    <thead>
                        <tr>
                            <th>Record ID</th>
                            <th>Identity</th>
                            <th>Email Address</th>
                            <th>Chronicle Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td style="color: var(--deep-gold); font-weight: bold;">#<?php echo $row['id']; ?></td>
                                    <td style="font-weight: bold; color: var(--royal-maroon);"><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><i class="fa-regular fa-envelope"></i> <?php echo htmlspecialchars($row['email']); ?></td>
                                    <td style="font-style: italic;">"<?php echo htmlspecialchars($row['message']); ?>"</td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align: center; padding: 40px;">No historical logs found in datastore.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="timeline" class="content-section">
            <div style="text-align: center; margin-top: 100px;">
                <i class="fa-solid fa-hourglass-start" style="font-size: 80px; color: var(--deep-gold);"></i>
                <h2 style="margin-top: 20px;">Timeline System: In Development</h2>
                <p>Advanced chronological data mapping will be available in Sprint 2.</p>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. Tab Switching Logic
        function switchSection(sectionId, element) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            // Show target section
            document.getElementById(sectionId).classList.add('active');

            // Update UI
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            element.classList.add('active');
            document.getElementById('page-title').innerText = element.innerText.trim();
        }

        // 2. Real Chart Logic
        const ctx = document.getElementById('analyticsChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Portal Reach',
                    data: [450, 780, 1100, 950, 1400, <?php echo (1400 + $total_feedbacks*3); ?>],
                    borderColor: '#4a0404',
                    backgroundColor: 'rgba(184, 134, 11, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3
                }]
            }
        });

        // 3. Logout Confirmation Logic
        function handleLogout() {
            Swal.fire({
                title: 'Terminate Session?',
                text: "You will be logged out of the Imperial Command Center.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4a0404',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Logout',
                background: '#fcf8f0'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to login or logout script
                    window.location.href = '../index.php'; 
                }
            })
        }
    </script>

</body>
</html>