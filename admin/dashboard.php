<?php
/**
 * Admin Dashboard
 */

require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../config/functions.php';

// Require authentication
requireAuth();

// Get booking statistics
$stats = getBookingStats();

// Get recent bookings
$recent_bookings = getBookings([], 5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kanlahi Tarlac</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        /* Admin-specific styles */
        .admin-main {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }
        
        .admin-header {
            background: white;
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
        }
        
        .admin-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }
        
        .admin-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-card {
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .table-responsive {
            border-radius: var(--radius-md);
            overflow: hidden;
        }
        
        .table th {
            border-top: none;
            font-weight: 700;
            color: var(--text-color);
            background: #f7fafc;
            border-bottom: 2px solid var(--border-color);
        }
        
        .table-hover tbody tr:hover {
            background-color: #f1f5f9;
        }
        
        .status-badge {
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .action-btn {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
        }
        
        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }
    </style>
</head>
<body class="admin-main">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 admin-sidebar px-3 py-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="section-icon" style="margin-right: 1rem; width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold">Admin Panel</h6>
                        <small class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></small>
                    </div>
                </div>
                
                <hr class="my-3">
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link admin-nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link admin-nav-link" href="bookings.php">
                            <i class="fas fa-calendar-alt me-2"></i>Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link admin-nav-link" href="../index.php">
                            <i class="fas fa-plus-circle me-2"></i>Add Booking
                        </a>
                    </li>
                    <li class="nav-item mt-auto">
                        <a class="nav-link admin-nav-link text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 px-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h2 mb-0">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </h1>
                    <div>
                        <a href="bookings.php" class="btn btn-primary">
                            <i class="fas fa-calendar-check me-2"></i>View All Bookings
                        </a>
                        <a href="../index.php" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-arrow-left me-2"></i>Customer View
                        </a>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stat-card p-3">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-primary text-white me-3">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Bookings</h6>
                                    <h4 class="mb-0"><?php echo $stats['total']; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stat-card p-3">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-warning text-dark me-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">New Requests</h6>
                                    <h4 class="mb-0"><?php echo $stats['New']; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stat-card p-3">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-success text-white me-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Confirmed</h6>
                                    <h4 class="mb-0"><?php echo $stats['Confirmed']; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stat-card p-3">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-info text-white me-3">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Today's Events</h6>
                                    <h4 class="mb-0">0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title mb-2">
                                            <i class="fas fa-calendar-alt me-2"></i>Quick Access
                                        </h6>
                                        <p class="card-text text-muted">Manage your bookings with our interactive calendar</p>
                                    </div>
                                    <a href="calendar.php" class="btn btn-primary btn-lg">
                                        <i class="fas fa-calendar me-2"></i>Open Calendar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-history me-2"></i>Recent Bookings
                                </h5>
                                <a href="bookings.php" class="btn btn-sm btn-outline-primary">
                                    View All <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($recent_bookings)): ?>
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-calendar fa-3x mb-3"></i>
                                        <p>No bookings yet. Start accepting bookings from the customer form!</p>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Reference</th>
                                                    <th>Customer</th>
                                                    <th>Venue</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recent_bookings as $booking): ?>
                                                    <tr>
                                                        <td>
                                                            <span class="badge bg-light text-dark fw-normal">
                                                                <?php echo htmlspecialchars($booking['ref_number']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <strong><?php echo htmlspecialchars($booking['customer_name']); ?></strong><br>
                                                                <small class="text-muted"><?php echo htmlspecialchars($booking['email']); ?></small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-secondary">
                                                                <?php echo htmlspecialchars($booking['venue_name']); ?>
                                                            </span>
                                                        </td>
                                                        <td><?php echo formatDate($booking['schedule']); ?></td>
                                                        <td>
                                                            <span class="badge <?php echo getStatusBadgeClass($booking['status']); ?>">
                                                                <?php echo htmlspecialchars($booking['status']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="view_booking.php?id=<?php echo $booking['id']; ?>" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye me-1"></i>View
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>