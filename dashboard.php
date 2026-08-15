<?php
$currentUser = 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ZDSPGC Registrar System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-maroon: #800000; --dark-maroon: #5c0000; --bg-light: #f8fafc; --text-main: #0f172a; --text-muted: #64748b; --card-bg: #ffffff; --border-color: #e2e8f0; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-light); display: flex; height: 100vh; color: var(--text-main); }

        .sidebar { width: 260px; background: linear-gradient(180deg, var(--primary-maroon) 0%, var(--dark-maroon) 100%); color: #ffffff; display: flex; flex-direction: column; padding: 24px 16px; }
        .sidebar h2 { font-size: 16px; font-weight: 700; margin-bottom: 24px; padding: 0 12px; display: flex; align-items: center; gap: 10px; }
        .sidebar a { color: rgba(255, 255, 255, 0.75); text-decoration: none; padding: 12px 16px; border-radius: 8px; margin-bottom: 6px; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 12px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255, 255, 255, 0.2); color: #ffffff; }

        .main-content { flex: 1; display: flex; flex-direction: column; overflow-y: auto; }
        .header { background: #ffffff; padding: 18px 36px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); }
        .header h1 { font-size: 20px; color: var(--text-main); font-weight: 700; }
        .user-badge { font-weight: 700; color: var(--primary-maroon); background: rgba(128, 0, 0, 0.08); padding: 4px 10px; border-radius: 20px; }

        .container { padding: 36px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #ffffff; border: 1px solid var(--border-color); border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; background: rgba(128, 0, 0, 0.1); color: var(--primary-maroon); display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .stat-info h3 { font-size: 24px; font-weight: 800; }
        .stat-info p { font-size: 13px; color: var(--text-muted); font-weight: 500; }

        .dashboard-content { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; }
        .card { background: #ffffff; border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; }
        .card-title { font-size: 16px; font-weight: 700; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { font-size: 12px; color: var(--text-muted); padding: 10px 12px; border-bottom: 2px solid var(--border-color); text-transform: uppercase; }
        td { font-size: 13px; padding: 12px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }

        .quick-btn { width: 100%; text-align: left; background: #f8fafc; border: 1px solid var(--border-color); padding: 12px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; margin-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        .quick-btn:hover { background: var(--primary-maroon); color: #ffffff; }

        .btn-action-delete {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            background: #ffffff;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-action-delete:hover { background: #fee2e2; color: #b91c1c; border-color: #fecaca; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fa-solid fa-graduation-cap"></i> ZDSPGC REGISTRAR</h2>
        <a href="dashboard.php" class="active"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="records.php"><i class="fa-solid fa-folder-open"></i> Records Management</a>
        <a href="retrieval.php"><i class="fa-solid fa-magnifying-glass"></i> File Retrieval</a>
        <a href="archive.php"><i class="fa-solid fa-clock-rotate-left"></i> Archive Logs</a>
        <a href="settings.php"><i class="fa-solid fa-gear"></i> System Settings</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>System Overview Dashboard</h1>
            <div class="user-info">Logged in as: <span class="user-badge"><i class="fa-solid fa-user-circle"></i> <?php echo htmlspecialchars($currentUser); ?></span></div>
        </div>

        <div class="container">
            <!-- Stat Cards (Dynamic/Manual input place) -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div class="stat-info">
                        <h3>0</h3>
                        <p>Total Students</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-file-signature"></i></div>
                    <div class="stat-info">
                        <h3>0</h3>
                        <p>Pending Document Requests</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-box-archive"></i></div>
                    <div class="stat-info">
                        <h3>0</h3>
                        <p>Archived Files</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <div class="stat-info">
                        <h3>--</h3>
                        <p>System Uptime</p>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-list" style="color: var(--primary-maroon);"></i> Recent Registrar Activities</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Action</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="activityTable">
                            <!-- Dynamic Content Rendered via JavaScript -->
                        </tbody>
                    </table>
                </div>

                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-bolt" style="color: var(--primary-maroon);"></i> Quick Actions</div>
                    <button class="quick-btn" onclick="window.location.href='records.php'"><i class="fa-solid fa-user-plus"></i> Register Student</button>
                    <button class="quick-btn" onclick="window.location.href='retrieval.php'"><i class="fa-solid fa-file-export"></i> Process Document Request</button>
                    <button class="quick-btn" onclick="window.location.href='archive.php'"><i class="fa-solid fa-box-archive"></i> View System Audit Logs</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript to Handle Deletion & Persistence -->
    <script>
        const defaultData = [
            { id: "row-1", studId: "2026-0012", action: "Requested TOR Copy", datetime: "Aug 15, 2026 - 02:15 PM", status: "Pending", statusColor: "#eab308" },
            { id: "row-2", studId: "2026-0005", action: "Added New Student Profile", datetime: "Aug 15, 2026 - 11:30 AM", status: "Completed", statusColor: "#16a34a" },
            { id: "row-3", studId: "2026-0089", action: "Archived Graduation File", datetime: "Aug 14, 2026 - 04:00 PM", status: "Completed", statusColor: "#16a34a" }
        ];

        function loadActivities() {
            let data = localStorage.getItem('zdspgc_dashboard_logs');
            if (!data) {
                localStorage.setItem('zdspgc_dashboard_logs', JSON.stringify(defaultData));
                return defaultData;
            }
            return JSON.parse(data);
        }

        function renderTable() {
            const activities = loadActivities();
            const tbody = document.getElementById('activityTable');
            tbody.innerHTML = '';

            if (activities.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 24px;">No recent activity logs available.</td></tr>`;
                return;
            }

            activities.forEach((item) => {
                tbody.innerHTML += `
                    <tr id="${item.id}">
                        <td><strong>${item.studId}</strong></td>
                        <td>${item.action}</td>
                        <td>${item.datetime}</td>
                        <td><span style="color:${item.statusColor}; font-weight:700;">${item.status}</span></td>
                        <td style="text-align: center;">
                            <button type="button" class="btn-action-delete" title="Delete Activity Log" onclick="deleteActivity('${item.id}')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        }

        function deleteActivity(rowId) {
            if (confirm("Are you sure you want to delete this activity record?")) {
                let activities = loadActivities();
                activities = activities.filter(item => item.id !== rowId);
                localStorage.setItem('zdspgc_dashboard_logs', JSON.stringify(activities));
                renderTable();
            }
        }

        // Run when page loads
        document.addEventListener('DOMContentLoaded', renderTable);
    </script>
</body>
</html>