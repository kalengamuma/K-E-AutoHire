<?php
include 'config.php';
requireAdmin();

$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_vehicles = $pdo->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pending_applications = $pdo->query("SELECT COUNT(*) FROM driver_applications WHERE status = 'pending'")->fetchColumn();
$total_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM bookings WHERE payment_status = 'paid'")->fetchColumn();

$recent_users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_bookings = $pdo->query("SELECT b.*, u.first_name, u.last_name, v.make, v.model FROM bookings b JOIN users u ON b.user_id = u.id JOIN vehicles v ON b.vehicle_id = v.id ORDER BY b.created_at DESC LIMIT 5")->fetchAll();
$pending_drivers = $pdo->query("SELECT da.*, u.first_name, u.last_name, u.email FROM driver_applications da JOIN users u ON da.user_id = u.id WHERE da.status = 'pending'")->fetchAll();
$vehicles = $pdo->query("SELECT * FROM vehicles ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - K@E Autohire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --primary: #1a3a5f; 
            --secondary: #2c5282; 
            --success: #38a169; 
            --warning: #d69e2e; 
            --danger: #e53e3e; 
            --light: #f7fafc; 
            --dark: #2d3748; 
        }
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        body { 
            background: #f5f7fa; 
            color: #333; 
        }
        .header { 
            background: linear-gradient(135deg, var(--primary), var(--secondary)); 
            color: white; 
            padding: 20px 0; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .container { 
            max-width: 1400px; 
            margin: 0 auto; 
            padding: 0 20px; 
        }
        .header-content { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        .logo { 
            font-size: 1.8rem; 
            font-weight: bold; 
        }
        .user-info { 
            display: flex; 
            align-items: center; 
            gap: 20px; 
        }
        .logout { 
            color: white; 
            text-decoration: none; 
            padding: 8px 16px; 
            border: 1px solid rgba(255,255,255,0.3); 
            border-radius: 5px; 
        }
        .nav { 
            background: white; 
            padding: 0; 
            margin-bottom: 30px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
        }
        .nav-container { 
            display: flex; 
            gap: 0; 
            flex-wrap: wrap; 
        }
        .nav a { 
            color: var(--dark); 
            text-decoration: none; 
            padding: 18px 25px; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            border-bottom: 3px solid transparent; 
            transition: all 0.3s ease; 
            font-size: 0.9rem; 
        }
        .nav a:hover, .nav a.active { 
            background: var(--light); 
            color: var(--secondary); 
            border-bottom-color: var(--secondary); 
        }
        .dashboard { 
            padding: 20px 0 40px; 
        }
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 25px; 
            margin-bottom: 30px; 
        }
        .stat-card { 
            background: white; 
            border-radius: 10px; 
            padding: 25px; 
            text-align: center; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
            border-left: 4px solid var(--secondary); 
        }
        .stat-number { 
            font-size: 2.5rem; 
            font-weight: bold; 
            color: var(--primary); 
            margin-bottom: 10px; 
        }
        .stat-label { 
            color: #666; 
            font-size: 1rem; 
            font-weight: 600; 
        }
        .revenue-card { 
            background: linear-gradient(135deg, var(--secondary), var(--primary)); 
            color: white; 
            border-radius: 10px; 
            padding: 30px; 
            text-align: center; 
            margin-bottom: 30px; 
            box-shadow: 0 8px 25px rgba(0,0,0,0.15); 
        }
        .revenue-card .stat-number { 
            color: white; 
            font-size: 3rem; 
            margin-bottom: 10px; 
        }
        .card { background: white; 
            border-radius: 10px; 
            padding: 25px; 
            margin-bottom: 30px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
        }
        .card-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
            padding-bottom: 15px; 
            border-bottom: 1px solid #e1e5e9; 
        }
        .card-title { 
            font-size: 1.5rem; color: var(--primary); 
            font-weight: 600; 
        }
        .btn { 
            background: var(--secondary); 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 5px; 
            text-decoration: none; 
            display: inline-flex; 
            align-items: center; 
            gap: 8px; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            font-weight: 500; 
            font-size: 0.9rem; 
        }
        .btn:hover { 
            background: var(--primary); 
            transform: translateY(-2px); 
        }
        .btn-sm { 
            padding: 6px 12px; 
            font-size: 0.8rem; 
        }
        .btn-success { 
            background: var(--success); 
        } 
        .btn-warning { 
            background: var(--warning); 
        } 
        .btn-danger { 
            background: var(--danger); 
        }
        .table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
            font-size: 0.9rem; 
        }
        .table th, .table td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #e1e5e9; 
        }
        .table th { 
            background: #f8f9fa; 
            font-weight: 600; 
            color: var(--dark); 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
            font-size: 0.8rem; 
        }
        .status { 
            padding: 6px 12px; 
            border-radius: 20px; 
            font-size: 0.8rem; 
            font-weight: bold; 
            display: inline-block; 
        }
        .status-pending { 
            background: #fefcbf; 
            color: #744210; 
        } 
        .status-approved { 
            background: #c6f6d5; 
            color: #22543d; 
        } 
        .status-rejected { 
            background: #fed7d7; 
            color: #742a2a; 
        }
        .status-active { 
            background: #c6f6d5; 
            color: #22543d; 
        } 
        .status-completed { 
            background: #bee3f8; 
            color: #1a365d; 
        } 
        .status-cancelled { 
            background: #fed7d7; 
            color: #742a2a; 
        }
        .status-available { 
            background: #c6f6d5; 
            color: #22543d; 
        } 
        .status-rented { 
            background: #fed7d7; 
            color: #742a2a; 
        } .status-maintenance { 
            background: #fefcbf; 
            color: #744210; 
        }
        .tabs { 
            display: flex; 
            border-bottom: 1px solid #ddd; 
            margin-bottom: 20px; 
            flex-wrap: wrap; 
        }
        .tab { 
            padding: 12px 24px; 
            cursor: pointer; 
            border-bottom: 3px solid transparent; 
            font-weight: 500; 
        }
        .tab.active { 
            border-bottom-color: var(--secondary); 
            color: var(--secondary); 
        }
        .tab-content { 
            display: none; 
        }
        .tab-content.active { 
            display: block; 
        }
        @media (max-width: 768px) { 
            .stats-grid { 
                grid-template-columns: 1fr; 
            } 
            .nav-container { 
                flex-direction: column; 
            } 
            .table { 
                font-size: 0.8rem; 
            } 
            .table th, .table td { 
                padding: 8px; 
            } 
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">K@E AUTOHIRE - ADMIN</div>
                <div class="user-info">
                    <span>Welcome, <?php echo $_SESSION['first_name']; ?>!</span>
                    <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>

    <div class="nav">
        <div class="container nav-container">
            <a href="admin_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage_users.php"><i class="fas fa-users"></i> Users</a>
            <a href="manage_vehicles.php"><i class="fas fa-car"></i> Vehicles</a>
            <a href="register.php"><i class="fas fa-calendar-check"></i> Bookings</a>
            <a href="manage_applications.php"><i class="fas fa-file-alt"></i> Applications</a>
            <a href="manage_payments.php"><i class="fas fa-credit-card"></i> Payments</a>
            <?php if (isSuperAdmin()): ?>
            <a href="admin_approval.php"><i class="fas fa-user-check"></i> Admin Approvals</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="dashboard">
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-number"><?php echo $total_users; ?></div><div class="stat-label">Total Users</div></div>
                <div class="stat-card"><div class="stat-number"><?php echo $total_vehicles; ?></div><div class="stat-label">Total Vehicles</div></div>
                <div class="stat-card"><div class="stat-number"><?php echo $total_bookings; ?></div><div class="stat-label">Total Bookings</div></div>
                <div class="stat-card"><div class="stat-number"><?php echo $pending_applications; ?></div><div class="stat-label">Pending Applications</div></div>
            </div>

            <div class="revenue-card">
                <div class="stat-number">ZMW <?php echo number_format($total_revenue, 2); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>

            <div class="tabs">
                <div class="tab active" onclick="showTab('overview')">Overview</div>
                <div class="tab" onclick="showTab('users')">Users</div>
                <div class="tab" onclick="showTab('bookings')">Bookings</div>
                <div class="tab" onclick="showTab('applications')">Driver Applications</div>
                <div class="tab" onclick="showTab('vehicles')">Vehicles</div>
            </div>

            <div id="overview" class="tab-content active">
                <div class="card">
                    <div class="card-header"><h2 class="card-title">Quick Actions</h2></div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <a href="manage_vehicles.php?action=add" class="btn"><i class="fas fa-plus"></i> Add Vehicle</a>
                        <a href="manage_users.php" class="btn btn-success"><i class="fas fa-users"></i> Manage Users</a>
                        <a href="register.php" class="btn btn-warning"><i class="fas fa-calendar"></i> View Bookings</a>
                        <a href="manage_applications.php" class="btn btn-danger"><i class="fas fa-file-alt"></i> Review Applications</a>
                    </div>
                </div>
            </div>

            <div id="users" class="tab-content">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Recent Users</h2>
                        <a href="manage_users.php" class="btn">View All Users</a>
                    </div>
                    <table class="table">
                        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($recent_users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo $user['first_name'] . ' ' . $user['last_name']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo ucfirst($user['user_type']); ?></td>
                                    <td><span class="status status-<?php echo $user['status']; ?>"><?php echo ucfirst($user['status']); ?></span></td>
                                    <td><button class="btn btn-sm" onclick="editUser(<?php echo $user['id']; ?>)"><i class="fas fa-edit"></i> Edit</button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="bookings" class="tab-content">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Recent Bookings</h2>
                        <a href="manage_bookings.php" class="btn">View All Bookings</a>
                    </div>
                    <table class="table">
                        <thead><tr><th>ID</th><th>Customer</th><th>Vehicle</th><th>Dates</th><th>Amount</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($recent_bookings as $booking): ?>
                                <tr>
                                    <td>B<?php echo $booking['id']; ?></td>
                                    <td><?php echo $booking['first_name'] . ' ' . $booking['last_name']; ?></td>
                                    <td><?php echo $booking['make'] . ' ' . $booking['model']; ?></td>
                                    <td><?php echo date('M j', strtotime($booking['pickup_date'])); ?> - <?php echo date('M j, Y', strtotime($booking['return_date'])); ?></td>
                                    <td>ZMW <?php echo number_format($booking['total_amount'], 2); ?></td>
                                    <td><span class="status status-<?php echo $booking['booking_status']; ?>"><?php echo ucfirst($booking['booking_status']); ?></span></td>
                                    <td><button class="btn btn-sm" onclick="viewBooking(<?php echo $booking['id']; ?>)"><i class="fas fa-eye"></i> View</button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="applications" class="tab-content">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Pending Driver Applications</h2>
                        <a href="manage_applications.php" class="btn">Manage All Applications</a>
                    </div>
                    <?php if (empty($pending_drivers)): ?>
                        <p style="text-align: center; padding: 40px; color: #666;">No pending applications</p>
                    <?php else: ?>
                        <table class="table">
                            <thead><tr><th>ID</th><th>Applicant</th><th>License Class</th><th>Experience</th><th>Applied Date</th><th>Actions</th></tr></thead>
                            <tbody>
                                <?php foreach ($pending_drivers as $application): ?>
                                    <tr>
                                        <td>A<?php echo $application['id']; ?></td>
                                        <td><?php echo $application['first_name'] . ' ' . $application['last_name']; ?><br><small><?php echo $application['email']; ?></small></td>
                                        <td>Class <?php echo $application['license_class']; ?></td>
                                        <td><?php echo $application['experience']; ?> years</td>
                                        <td><?php echo date('M j, Y', strtotime($application['application_date'])); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-success" onclick="approveApplication(<?php echo $application['id']; ?>)"><i class="fas fa-check"></i> Approve</button>
                                            <button class="btn btn-sm btn-danger" onclick="rejectApplication(<?php echo $application['id']; ?>)"><i class="fas fa-times"></i> Reject</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

            <div id="vehicles" class="tab-content">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Fleet Management</h2>
                        <a href="manage_vehicles.php?action=add" class="btn"><i class="fas fa-plus"></i> Add New Vehicle</a>
                    </div>
                    <table class="table">
                        <thead><tr><th>ID</th><th>Vehicle</th><th>Type</th><th>Daily Rate</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($vehicles as $vehicle): ?>
                                <tr>
                                    <td>V<?php echo $vehicle['id']; ?></td>
                                    <td><strong><?php echo $vehicle['make'] . ' ' . $vehicle['model']; ?></strong><br><small><?php echo $vehicle['license_plate']; ?></small></td>
                                    <td><?php echo ucfirst($vehicle['vehicle_type']); ?></td>
                                    <td>ZMW <?php echo number_format($vehicle['daily_rate'], 2); ?></td>
                                    <td><span class="status status-<?php echo $vehicle['status']; ?>"><?php echo ucfirst($vehicle['status']); ?></span></td>
                                    <td>
                                        <button class="btn btn-sm" onclick="editVehicle(<?php echo $vehicle['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteVehicle(<?php echo $vehicle['id']; ?>)"><i class="fas fa-trash"></i> Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
        function editUser(userId) { alert('Edit user ID: ' + userId); }
        function viewBooking(bookingId) { alert('View booking ID: ' + bookingId); }
        function approveApplication(appId) {
            if (confirm('Are you sure you want to approve this application?')) {
                fetch('ajax_approve_application.php?id=' + appId).then(response => response.json()).then(data => {
                    if (data.success) { alert('Application approved successfully!'); location.reload(); }
                    else alert('Error: ' + data.message);
                });
            }
        }
        function rejectApplication(appId) {
            if (confirm('Are you sure you want to reject this application?')) {
                fetch('ajax_reject_application.php?id=' + appId).then(response => response.json()).then(data => {
                    if (data.success) { alert('Application rejected successfully!'); location.reload(); }
                    else alert('Error: ' + data.message);
                });
            }
        }
        function editVehicle(vehicleId) { alert('Edit vehicle ID: ' + vehicleId); }
        function deleteVehicle(vehicleId) {
            if (confirm('Are you sure you want to delete this vehicle?')) {
                fetch('ajax_delete_vehicle.php?id=' + vehicleId).then(response => response.json()).then(data => {
                    if (data.success) { alert('Vehicle deleted successfully!'); location.reload(); }
                    else alert('Error: ' + data.message);
                });
            }
        }
    </script>
</body>
</html>