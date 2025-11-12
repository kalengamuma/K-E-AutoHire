<?php
include 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

$available_cars = $pdo->query("SELECT COUNT(*) FROM vehicles WHERE status = 'available'")->fetchColumn();
$active_rentals = $pdo->query("SELECT COUNT(*) FROM rental_history WHERE user_id = ? AND status = 'active'")->fetch([$user_id]);
$pending_requests = $pdo->query("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND booking_status = 'pending'")->fetch([$user_id]);
$total_revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM rental_history WHERE user_id = ? AND status = 'completed'")->fetch([$user_id]);

$stmt = $pdo->prepare("SELECT rh.*, v.make, v.model, v.vehicle_type FROM rental_history rh JOIN vehicles v ON rh.vehicle_id = v.id WHERE rh.user_id = ? ORDER BY rh.rental_date DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_rentals = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - K@E Autohire</title>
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
        * { margin: 0; 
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
        }
        .nav a:hover, .nav a.active { 
            background: var(--light); 
            color: var(--secondary); 
            border-bottom-color: var(--secondary); 
        }
        .dashboard { 
            padding: 20px 0 40px; 
        }
        .welcome-section { 
            background: white; 
            border-radius: 10px; 
            padding: 30px; 
            margin-bottom: 30px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
        }
        .welcome-section h1 { 
            color: var(--primary); 
            margin-bottom: 10px; 
            font-size: 2rem; 
        }
        .welcome-section p { 
            color: #666; 
            font-size: 1.1rem; 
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
        .card { 
            background: white; 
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
            font-size: 1.5rem; 
            color: var(--primary); 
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
        }
        .btn:hover { 
            background: var(--primary); 
            transform: translateY(-2px); 
        }
        .btn-outline { 
            background: transparent; 
            border: 1px solid var(--secondary); 
            color: var(--secondary); 
        }
        .btn-outline:hover { 
            background: var(--secondary); 
            color: white; 
        }
        .table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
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
            font-size: 0.9rem; 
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
        } 
        .status-maintenance { 
            background: #fefcbf; 
            color: #744210; 
        }
        .action-btn { 
            padding: 6px 12px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 0.8rem; 
            font-weight: 500; 
            transition: all 0.3s ease; 
        }
        .btn-view { 
            background: #e6fffa; 
            color: #234e52; 
        } 
        .btn-edit { 
            background: #ebf8ff; 
            color: #1a365d; 
        } 
        .btn-delete { 
            background: #fff5f5; 
            color: #742a2a; 
        }
        @media (max-width: 768px) { 
            .stats-grid { 
                grid-template-columns: 1fr; 
            } 
            .nav-container { 
                flex-direction: column; 
            } 
            .nav a { 
                justify-content: center; 
            } .table { 
                font-size: 0.9rem; 
            } 
            .header-content { 
                flex-direction: column; 
                gap: 15px; 
            }
         }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">K@E AUTOHIRE</div>
                <div class="user-info">
                    <div class="user-welcome">Welcome back, <?php echo $_SESSION['first_name']; ?>!</div>
                    <a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>

    <div class="nav">
        <div class="container nav-container">
            <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="available_cars.php"><i class="fas fa-car"></i> Available Cars</a>
            <a href="rental_history.php"><i class="fas fa-history"></i> Rental History</a>
            <a href="payments.php"><i class="fas fa-credit-card"></i> Payments</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            <?php if (isAdmin()): ?>
            <a href="admin_dashboard.php"><i class="fas fa-user-shield"></i> Admin Panel</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="dashboard">
            <div class="welcome-section">
                <h1>Welcome back, <?php echo $_SESSION['first_name']; ?>!</h1>
                <p>Manage your car rentals and explore our fleet</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card"><div class="stat-number"><?php echo $available_cars; ?></div><div class="stat-label">Available Cars</div></div>
                <div class="stat-card"><div class="stat-number"><?php echo $active_rentals; ?></div><div class="stat-label">Active Rentals</div></div>
                <div class="stat-card"><div class="stat-number"><?php echo $pending_requests; ?></div><div class="stat-label">Pending Requests</div></div>
            </div>

            <div class="revenue-card">
                <div class="stat-number">ZMW <?php echo number_format($total_revenue, 2); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Rentals</h2>
                    <a href="rental_history.php" class="btn btn-outline"><i class="fas fa-eye"></i> View All</a>
                </div>
                <table class="table">
                    <thead>
                        <tr><th>Car Model</th><th>Rental Date</th><th>Return Date</th><th>Amount</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_rentals)): ?>
                            <tr><td colspan="6" style="text-align: center; color: #666; padding: 30px;">No rental history found. <a href="available_cars.php" style="color: #2c5282;">Book your first car!</a></td></tr>
                        <?php else: foreach ($recent_rentals as $rental): ?>
                            <tr>
                                <td><strong><?php echo $rental['make'] . ' ' . $rental['model']; ?></strong></td>
                                <td><?php echo date('Y-m-d', strtotime($rental['rental_date'])); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($rental['return_date'])); ?></td>
                                <td>ZMW <?php echo number_format($rental['total_amount'], 2); ?></td>
                                <td><span class="status status-<?php echo $rental['status']; ?>"><?php echo ucfirst($rental['status']); ?></span></td>
                                <td><button class="action-btn btn-view"><i class="fas fa-eye"></i> View</button></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="card-title">Quick Actions</h2></div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <a href="available_cars.php" class="btn"><i class="fas fa-car"></i> Book a Car</a>
                    <a href="my_bookings.php" class="btn btn-outline"><i class="fas fa-list"></i> My Bookings</a>
                    <a href="payments.php" class="btn btn-outline"><i class="fas fa-credit-card"></i> Make Payment</a>
                    <a href="settings.php" class="btn btn-outline"><i class="fas fa-user-cog"></i> Profile Settings</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>