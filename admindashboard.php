<?php
// admindashboard.php

// 1. IMPORTANT: Gamitin ang session_name na tumutugma sa login_process.php
session_name("admin_session"); 
session_start();

// 2. CHECK AUTHENTICATION: Kung walang valid session, doon lang babalik sa login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 3. DATABASE CONNECTION (Kailangan ito para sa mga queries sa baba)
$conn = mysqli_connect("localhost", "root", "", "dentacore");

// 4. FALLBACK VARIABLES (Para hindi mag-error ang HTML mo kung wala pang data)
$admin_name = $_SESSION['fullname'] ?? 'Admin';
$admin_role = ucfirst($_SESSION['role'] ?? 'Staff');

// Halimbawang data (Dapat palitan mo ito ng totoong SQL query galing sa db mo)
$today_appointments = 0; 
$total_patients = 0;
$monthly_revenue = 0.00;
$pending_appointments = 0;
$online_users = 1;

// Halimbawang Empty Result sets (Para hindi mag-error ang 'while' loops mo)
$schedule_result = mysqli_query($conn, "SELECT * FROM users WHERE id = 0"); // Empty placeholder
$activity_result = mysqli_query($conn, "SELECT * FROM users WHERE id = 0"); // Empty placeholder
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | DENTACORE - SENTIMENTS Dental Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'playfair': ['Playfair Display', 'serif'],
                        'montserrat': ['Montserrat', 'sans-serif'],
                    },
                    colors: {
                        sentiment: {
                            gold: '#D4AF37',
                            'gold-light': '#F4E4BC',
                            'gold-dark': '#B8860B',
                            charcoal: '#2C2C2C',
                            'dark-gray': '#3D3D3D',
                            'medium-gray': '#6B6B6B',
                            'light-gray': '#F5F5F5',
                            cream: '#FAF9F6',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .gold-gradient-bg {
            background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%);
        }
        .gold-gradient-text {
            background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .sidebar-link {
            transition: all 0.3s ease;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.1) 0%, transparent 100%);
            border-left: 3px solid #D4AF37;
            color: #D4AF37;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.1);
        }
        .status-badge {
            @apply px-3 py-1 rounded-full text-xs font-semibold;
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #D4AF37;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #B8860B;
        }
    </style>
</head>
<body class="font-montserrat bg-sentiment-cream text-sentiment-charcoal">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-sentiment-gold/10 flex flex-col shadow-lg z-20">
            <!-- Logo -->
            <div class="p-6 border-b border-sentiment-gold/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 gold-gradient-bg rounded-lg flex items-center justify-center shadow-lg">
                        <i data-lucide="tooth" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="font-playfair font-bold text-lg text-sentiment-charcoal">DENTACORE</h1>
                        <p class="text-[10px] text-sentiment-gold uppercase tracking-wider">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-4">
                <div class="px-4 mb-2 text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Main</div>
                <a href="admindashboard.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sentiment-gold">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="appointments.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    <span>Appointments</span>
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?php echo $pending_appointments; ?></span>
                </a>
                <a href="patients.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>Patients</span>
                </a>
                <a href="treatments.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                    <span>Treatments</span>
                </a>

                <div class="px-4 mt-6 mb-2 text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Management</div>
                <a href="staff.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="user-cog" class="w-5 h-5"></i>
                    <span>Staff Management</span>
                </a>
                <a href="reports.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                    <span>Reports</span>
                </a>
                <a href="activity_logs.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="activity" class="w-5 h-5"></i>
                    <span>Activity Logs</span>
                </a>

                <div class="px-4 mt-6 mb-2 text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">System</div>
                <a href="settings.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="settings" class="w-5 h-5"></i>
                    <span>Settings</span>
                </a>
                <a href="backup.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="database" class="w-5 h-5"></i>
                    <span>Backup</span>
                </a>
            </nav>

            <!-- User Profile -->
            <div class="p-4 border-t border-sentiment-gold/10 bg-sentiment-cream">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 gold-gradient-bg rounded-full flex items-center justify-center text-white font-bold">
                        <?php echo strtoupper(substr($admin_name, 0, 2)); ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-sentiment-charcoal truncate"><?php echo $admin_name; ?></p>
                        <p class="text-xs text-sentiment-gold"><?php echo $admin_role; ?></p>
                    </div>
                    <a href="logout.php" class="text-sentiment-medium-gray hover:text-red-500 transition-colors" title="Logout">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            
            <!-- Top Header -->
            <header class="bg-white border-b border-sentiment-gold/10 sticky top-0 z-10 px-8 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="font-playfair text-2xl font-bold text-sentiment-charcoal">Dashboard Overview</h2>
                        <p class="text-sm text-sentiment-medium-gray">Welcome back, Dr. Ellese</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <button class="relative p-2 text-sentiment-medium-gray hover:text-sentiment-gold transition-colors">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        <button class="gold-gradient-bg text-white px-6 py-2 rounded-full text-sm font-semibold hover:shadow-lg transition-all flex items-center gap-2">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            New Appointment
                        </button>
                    </div>
                </div>
            </header>

            <div class="p-8 space-y-8">

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Today's Appointments -->
                    <div class="card-hover bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm animate-fade-in">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-sentiment-medium-gray mb-1">Today's Appointments</p>
                                <h3 class="text-3xl font-playfair font-bold text-sentiment-charcoal"><?php echo $today_appointments; ?></h3>
                                <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                                    <i data-lucide="trending-up" class="w-3 h-3"></i>
                                    +12% from yesterday
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                                <i data-lucide="calendar-check" class="w-6 h-6"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Total Patients -->
                    <div class="card-hover bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm animate-fade-in" style="animation-delay: 0.1s">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-sentiment-medium-gray mb-1">Total Patients</p>
                                <h3 class="text-3xl font-playfair font-bold text-sentiment-charcoal"><?php echo $total_patients; ?></h3>
                                <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                                    <i data-lucide="trending-up" class="w-3 h-3"></i>
                                    +5 new this week
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-sentiment-gold/10 rounded-xl flex items-center justify-center text-sentiment-gold">
                                <i data-lucide="users" class="w-6 h-6"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Revenue -->
                    <div class="card-hover bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm animate-fade-in" style="animation-delay: 0.2s">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-sentiment-medium-gray mb-1">Monthly Revenue</p>
                                <h3 class="text-3xl font-playfair font-bold text-sentiment-charcoal">₱<?php echo number_format($monthly_revenue, 2); ?></h3>
                                <p class="text-xs text-sentiment-gold mt-2 flex items-center gap-1">
                                    <i data-lucide="trending-up" class="w-3 h-3"></i>
                                    +8% from last month
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                                <i data-lucide="peso-sign" class="w-6 h-6"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Pending -->
                    <div class="card-hover bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm animate-fade-in" style="animation-delay: 0.3s">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm text-sentiment-medium-gray mb-1">Pending Approvals</p>
                                <h3 class="text-3xl font-playfair font-bold text-sentiment-charcoal"><?php echo $pending_appointments; ?></h3>
                                <p class="text-xs text-orange-600 mt-2 flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                    Needs attention
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600">
                                <i data-lucide="clock" class="w-6 h-6"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Grid -->
                <div class="grid lg:grid-cols-3 gap-8">
                    
                    <!-- Today's Schedule -->
                    <div class="lg:col-span-2 bg-white rounded-2xl border border-sentiment-gold/10 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-sentiment-gold/10 flex justify-between items-center">
                            <h3 class="font-playfair text-xl font-bold text-sentiment-charcoal">Today's Schedule</h3>
                            <a href="#" class="text-sm text-sentiment-gold hover:text-sentiment-gold-dark font-semibold">View All</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-sentiment-cream">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Patient</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Service</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Dentist</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-sentiment-light-gray">
                                    <?php 
                                    $status_colors = [
                                        'confirmed' => 'bg-green-100 text-green-700',
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'completed' => 'bg-gray-100 text-gray-700',
                                        'cancelled' => 'bg-red-100 text-red-700'
                                    ];
                                    while($row = mysqli_fetch_assoc($schedule_result)): 
                                        $status_class = $status_colors[$row['status']] ?? 'bg-gray-100 text-gray-700';
                                    ?>
                                    <tr class="hover:bg-sentiment-cream/50 transition-colors">
                                        <td class="px-6 py-4 text-sm font-medium text-sentiment-charcoal">
                                            <?php echo date('h:i A', strtotime($row['appointment_time'])); ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 bg-sentiment-gold/10 rounded-full flex items-center justify-center text-sentiment-gold font-bold text-xs">
                                                    <?php echo strtoupper(substr($row['patient_name'], 0, 2)); ?>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-semibold text-sentiment-charcoal"><?php echo $row['patient_name']; ?></p>
                                                    <p class="text-xs text-sentiment-medium-gray"><?php echo $row['phone']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-sentiment-medium-gray"><?php echo $row['service']; ?></td>
                                        <td class="px-6 py-4 text-sm text-sentiment-medium-gray">Dr. <?php echo $row['dentist_name']; ?></td>
                                        <td class="px-6 py-4">
                                            <span class="status-badge <?php echo $status_class; ?> capitalize">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php if(mysqli_num_rows($schedule_result) == 0): ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-sentiment-medium-gray">
                                            No appointments scheduled for today
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Side Panel -->
                    <div class="space-y-6">
                        
                        <!-- Quick Actions -->
                        <div class="bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm">
                            <h3 class="font-playfair text-lg font-bold text-sentiment-charcoal mb-4">Quick Actions</h3>
                            <div class="space-y-3">
                                <button class="w-full flex items-center gap-3 p-3 rounded-xl bg-sentiment-cream hover:bg-sentiment-gold/10 transition-colors text-left">
                                    <div class="w-10 h-10 gold-gradient-bg rounded-lg flex items-center justify-center text-white">
                                        <i data-lucide="user-plus" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-sm text-sentiment-charcoal">Add Patient</p>
                                        <p class="text-xs text-sentiment-medium-gray">Register new patient</p>
                                    </div>
                                </button>
                                <button class="w-full flex items-center gap-3 p-3 rounded-xl bg-sentiment-cream hover:bg-sentiment-gold/10 transition-colors text-left">
                                    <div class="w-10 h-10 gold-gradient-bg rounded-lg flex items-center justify-center text-white">
                                        <i data-lucide="user-plus" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-sm text-sentiment-charcoal">Add Receptionist</p>
                                        <p class="text-xs text-sentiment-medium-gray">Register new receptionist </p>
                                    </div>
                                </button>
                                <button class="w-full flex items-center gap-3 p-3 rounded-xl bg-sentiment-cream hover:bg-sentiment-gold/10 transition-colors text-left">
                                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center text-white">
                                        <i data-lucide="calendar-plus" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-sm text-sentiment-charcoal">Book Appointment</p>
                                        <p class="text-xs text-sentiment-medium-gray">Schedule new visit</p>
                                    </div>
                                </button>
                                <button class="w-full flex items-center gap-3 p-3 rounded-xl bg-sentiment-cream hover:bg-sentiment-gold/10 transition-colors text-left">
                                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center text-white">
                                        <i data-lucide="file-plus" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-sm text-sentiment-charcoal">New Treatment</p>
                                        <p class="text-xs text-sentiment-medium-gray">Record treatment</p>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <!-- System Status -->
                        <div class="bg-sentiment-charcoal p-6 rounded-2xl text-white">
                            <h3 class="font-playfair text-lg font-bold mb-4">System Status</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-white/70">Database</span>
                                    <span class="flex items-center gap-2 text-green-400 text-sm">
                                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                                        Online
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-white/70">Active Users</span>
                                    <span class="text-white font-semibold"><?php echo $online_users; ?></span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-white/70">Last Backup</span>
                                    <span class="text-white font-semibold">2 hours ago</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-white/70">System Version</span>
                                    <span class="text-sentiment-gold font-semibold">v1.0.0</span>
                                </div>
                            </div>
                            <button class="w-full mt-4 py-2 border border-white/20 rounded-lg text-sm hover:bg-white/10 transition-colors">
                                View Details
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Charts & Activity Row -->
                <div class="grid lg:grid-cols-2 gap-8">
                    
                    <!-- Appointment Chart -->
                    <div class="bg-white p-4 rounded-2xl border border-sentiment-gold/10 shadow-sm">
                        <h3 class="font-playfair text-sm font-bold text-sentiment-charcoal mb-2 uppercase tracking-wide">Weekly Appointments</h3>
                        <div class="h-40"> <canvas id="appointmentChart"></canvas>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white p-4 rounded-2xl border border-sentiment-gold/10 shadow-sm">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-playfair text-sm font-bold text-sentiment-charcoal uppercase tracking-wide">Recent Activity</h3>
                            <a href="#" class="text-[10px] text-sentiment-gold hover:underline font-bold">VIEW ALL</a>
                        </div>
                        
                        <div class="space-y-3 max-h-52 overflow-y-auto pr-1">
                            <?php while($activity = mysqli_fetch_assoc($activity_result)): ?>
                            <div class="flex items-start gap-2 pb-2 border-b border-gray-50 last:border-0">
                                <div class="w-6 h-6 rounded-full flex-shrink-0 flex items-center justify-center <?php echo $activity['status'] == 'SUCCESS' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600'; ?>">
                                    <i data-lucide="<?php echo $activity['status'] == 'SUCCESS' ? 'check' : 'x'; ?>" class="w-3 h-3"></i>
                                </div>
                                
                                <div class="flex-1 min-w-0 leading-tight">
                                    <p class="text-[12px] font-bold text-sentiment-charcoal truncate">
                                        <?php echo $activity['action']; ?>
                                    </p>
                                    <p class="text-[10px] text-gray-500 truncate">
                                        <?php echo $activity['description']; ?>
                                    </p>
                                    <p class="text-[9px] text-sentiment-gold font-medium mt-0.5">
                                        <?php echo date('M d, h:i A', strtotime($activity['created_at'])); ?>
                                    </p>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
            </div>
        </main>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Appointment Chart
        const ctx = document.getElementById('appointmentChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Appointments',
                    data: [12, 19, 15, 25, 22, 30, 10],
                    borderColor: '#D4AF37',
                    backgroundColor: 'rgba(212, 175, 55, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Real-time clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit',
                hour12: true 
            });
            // You can display this in the header if needed
        }
        setInterval(updateClock, 1000);

        // Auto-refresh every 5 minutes
        setInterval(() => {
            location.reload();
        }, 300000);
    </script>
</body>
</html>