<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <i class="fas fa-bolt"></i>
            <span>DASH CORE</span>
        </div>
        <nav>
            <ul class="nav-links">
                <li class="nav-item">
                    <a class="nav-link active" onclick="showModule('dashboard')">
                        <i class="fas fa-home"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="showModule('employees')">
                        <i class="fas fa-users"></i>
                        Employees
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="showModule('equipment')">
                        <i class="fas fa-tools"></i>
                        Equipment
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="showModule('admin')">
                        <i class="fas fa-user-shield"></i>
                        Super Admin
                    </a>
                </li>
            </ul>
        </nav>
        <div class="user-profile">
            <div class="avatar"></div>
            <div>
                <div style="font-size: 0.875rem; font-weight: 600;">Super Admin</div>
                <div style="font-size: 0.75rem; color: var(--text-muted);">admin@dashcore.com</div>
            </div>
        </div>
    </aside>

    <main class="main-content">
        <header>
            <h1 id="page-title">Bird's-Eye View</h1>
            <div class="search-bar" style="background: var(--glass); padding: 0.5rem 1rem; border-radius: 12px; border: 1px solid var(--glass-border); display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-search" style="color: var(--text-muted);"></i>
                <input type="text" placeholder="Search data..." style="background: transparent; border: none; color: white; outline: none;">
            </div>
        </header>

        <div id="dashboard-view" class="animate-fade">
            <div class="dashboard-grid">
                <!-- Left: Stats (Bird's-Eye) -->
                <div class="stats-column">
                    <div class="stat-card">
                        <div class="stat-label">Total Requests</div>
                        <div class="stat-value">0</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Active Equipment</div>
                        <div class="stat-value">0</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Operating Efficiency</div>
                        <div class="stat-value">0%</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Team Members</div>
                        <div class="stat-value">0</div>
                    </div>
                </div>

                <!-- Right: Recent Requests -->
                <div class="requests-column">
                    <div class="module-container">
                        <div class="module-header">
                            <h3 style="font-size: 1.1rem; font-weight: 700;">Recent Requests</h3>
                        </div>
                        <table style="font-size: 0.875rem;">
                            <thead>
                                <tr>
                                    <th>Requester</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="2" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                                        <i class="fas fa-inbox" style="display: block; font-size: 1.5rem; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                                        No recent requests found
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div id="employees-view" style="display: none;" class="animate-fade">
             <!-- Employee Content -->
             <div class="module-container">
                <h2>Employee Management</h2>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">Manage requests and view activity logs.</p>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 2rem;">
                    <div class="stat-card" style="padding: 1rem; cursor: pointer;">View Requests</div>
                    <div class="stat-card" style="padding: 1rem; cursor: pointer;">Approved Requests</div>
                    <div class="stat-card" style="padding: 1rem; cursor: pointer;">Activity Logs</div>
                </div>
             </div>
        </div>

        <div id="equipment-view" style="display: none;" class="animate-fade">
            <!-- Equipment Content -->
            <div class="module-container">
                <div class="module-header">
                    <h2>Equipment Management</h2>
                    <button class="btn btn-primary">+ Add New</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Asset ID</th>
                            <th>Model</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">No equipment registered</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="admin-view" style="display: none;" class="animate-fade">
            <!-- Admin Content -->
            <div class="module-container">
                <h2>User Role Management</h2>
                <div style="margin-top: 2rem;">
                    <button class="btn btn-primary">Sync All Permissions</button>
                </div>
            </div>
        </div>
    </main>

    <script>
        function showModule(moduleId) {
            // Hide all views
            ['dashboard', 'employees', 'equipment', 'admin'].forEach(id => {
                document.getElementById(id + '-view').style.display = 'none';
            });
            
            // Show selected view
            document.getElementById(moduleId + '-view').style.display = 'block';
            
            // Update active link
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
            
            // Update title
            const titles = {
                dashboard: "Bird's-Eye View",
                employees: "Employee Management",
                equipment: "Equipment Hub",
                admin: "Security Protocol"
            };
            document.getElementById('page-title').innerText = titles[moduleId];
        }
    </script>
</body>
</html>
