<?php
session_start();

// SECURITY CHECK FIX:
// Ginagamit ang strtolower para hindi mag-error kung 'receptionist' o 'Receptionist' ang nasa DB
// In-update natin ito mula 'user' tungo sa 'receptionist' base sa logic ng clinic
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'receptionist') {
    header("Location: login.php?error=Unauthorized Access");
    exit();
}

// Database Connection
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dentacore');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Get Today's Appointments
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("
        SELECT a.*, p.full_name as patient_name, p.patient_id_code 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        WHERE a.appointment_date = ? 
        ORDER BY a.appointment_time ASC
    ");
    $stmt->execute([$today]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Get Pending Payments (Summary for Dashboard)
    $stmtPay = $pdo->prepare("SELECT COUNT(*) as pending_count FROM appointments WHERE status = 'Completed' AND payment_status = 'Pending'");
    $stmtPay->execute();
    $pendingPayments = $stmtPay->fetch(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receptionist Dashboard | DENTACORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sentiment: { gold: '#D4AF37', 'gold-dark': '#B8860B', charcoal: '#2C2C2C', 'light-gray': '#F5F5F5' }
                    },
                    fontFamily: { playfair: ['Playfair Display', 'serif'], montserrat: ['Montserrat', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-sentiment-light-gray font-montserrat text-sentiment-charcoal">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-sentiment-charcoal text-white hidden md:flex flex-col">
            <div class="p-6 border-b border-white/10 text-center">
                <h1 class="font-playfair text-2xl font-bold text-sentiment-gold">DENTACORE</h1>
                <p class="text-[10px] tracking-[3px] uppercase opacity-60">Receptionist Suite</p>
            </div>
            
            <nav class="flex-1 p-4 space-y-2 mt-4">
                <p class="px-4 text-[10px] uppercase tracking-widest opacity-40 mb-2">Main Menu</p>
                <a href="receptionist.php" class="flex items-center gap-3 p-3 bg-sentiment-gold text-white rounded-xl shadow-lg">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span class="font-semibold">Dashboard</span>
                </a>
                <a href="patients.php" class="flex items-center gap-3 p-3 text-white/70 hover:bg-white/5 hover:text-white rounded-xl transition">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>Patients Records</span>
                </a>
                <a href="appointments.php" class="flex items-center gap-3 p-3 text-white/70 hover:bg-white/5 hover:text-white rounded-xl transition">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    <span>Appointments</span>
                </a>

                <p class="px-4 text-[10px] uppercase tracking-widest opacity-40 mt-6 mb-2">Finance & Info</p>
                <a href="billing.php" class="flex items-center gap-3 p-3 text-white/70 hover:bg-white/5 hover:text-white rounded-xl transition">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                    <span>Billing & Invoices</span>
                </a>
                <a href="services_prices.php" class="flex items-center gap-3 p-3 text-white/70 hover:bg-white/5 hover:text-white rounded-xl transition">
                    <i data-lucide="tag" class="w-5 h-5"></i>
                    <span>Services & Pricing</span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10">
                <a href="logout.php" class="flex items-center gap-3 p-3 text-red-400 hover:bg-red-500/10 rounded-xl transition">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            <header class="bg-white p-4 px-8 flex justify-between items-center border-b border-gray-200">
                <div>
                    <h2 class="text-sm font-bold text-sentiment-gold uppercase tracking-widest">Clinic Operations</h2>
                    <p class="text-xl font-bold font-playfair">Hello, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Receptionist'); ?></p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex flex-col text-right mr-2">
                        <span class="text-[10px] font-bold text-gray-400 uppercase">Current Role</span>
                        <span class="text-xs font-bold text-sentiment-gold">Front Desk / Receptionist</span>
                    </div>
                    <div class="w-10 h-10 bg-gray-200 rounded-full overflow-hidden border-2 border-sentiment-gold">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name'] ?? 'R'); ?>&background=D4AF37&color=fff" alt="Profile">
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="calendar-check" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Today's Bookings</p>
                            <h3 class="text-2xl font-bold"><?php echo count($appointments); ?></h3>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="clock" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Pending Payments</p>
                            <h3 class="text-2xl font-bold"><?php echo $pendingPayments['pending_count'] ?? 0; ?></h3>
                        </div>
                    </div>
                    <div class="bg-sentiment-gold p-6 rounded-2xl shadow-lg text-white flex items-center gap-4 cursor-pointer hover:bg-sentiment-gold-dark transition" onclick="window.location.href='patients.php#register'">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <i data-lucide="user-plus" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-xs text-white/80 font-bold uppercase tracking-wider">New Patient</p>
                            <h3 class="text-lg font-bold">Register Now</h3>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                            <div>
                                <h3 class="font-playfair text-lg font-bold">Today's Appointments</h3>
                                <p class="text-xs text-gray-400">Queue management and status updates</p>
                            </div>
                            <span class="text-xs bg-gray-100 px-3 py-1 rounded-full font-semibold"><?php echo date('F d, Y'); ?></span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-[10px] uppercase tracking-wider text-gray-400">
                                    <tr>
                                        <th class="px-6 py-4">Time</th>
                                        <th class="px-6 py-4">Patient</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4 text-center">Billing</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 text-sm">
                                    <?php if (count($appointments) > 0): ?>
                                        <?php foreach ($appointments as $app): ?>
                                            <tr class="hover:bg-gray-50/50 transition">
                                                <td class="px-6 py-4 font-bold text-sentiment-gold"><?php echo date('h:i A', strtotime($app['appointment_time'])); ?></td>
                                                <td class="px-6 py-4">
                                                    <p class="font-bold"><?php echo htmlspecialchars($app['patient_name']); ?></p>
                                                    <p class="text-[10px] text-gray-400">ID: <?php echo htmlspecialchars($app['patient_id_code']); ?></p>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <?php 
                                                        $status = strtolower($app['status']);
                                                        $badge = "bg-gray-100 text-gray-700";
                                                        if($status == 'completed') $badge = "bg-green-100 text-green-700";
                                                        if($status == 'pending' || $status == 'ongoing') $badge = "bg-yellow-100 text-yellow-700";
                                                    ?>
                                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold <?php echo $badge; ?>">
                                                        <?php echo strtoupper($app['status']); ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <?php if($status == 'completed'): ?>
                                                        <button onclick="window.location.href='billing.php?app_id=<?php echo $app['id']; ?>'" class="text-xs font-bold text-sentiment-gold hover:underline flex items-center justify-center gap-1 mx-auto">
                                                            <i data-lucide="receipt-text" class="w-4 h-4"></i> Create Bill
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-gray-300 text-[10px] italic">In Treatment</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">No appointments for today.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-sm mb-4 flex items-center gap-2">
                                <i data-lucide="search" class="w-4 h-4 text-sentiment-gold"></i> Fast Patient Search
                            </h3>
                            <form action="patients.php" method="GET">
                                <input type="text" name="search" placeholder="Enter name or Patient ID..." class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-sentiment-gold transition mb-3">
                                <button type="submit" class="w-full bg-sentiment-charcoal text-white text-xs font-bold py-2 rounded-xl hover:bg-black transition">Find Records</button>
                            </form>
                        </div>

                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="font-bold text-sm">Common Services</h3>
                                <a href="services_prices.php" class="text-[10px] text-sentiment-gold font-bold hover:underline">View All</a>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500">Tooth Extraction</span>
                                    <span class="font-bold">₱800.00+</span>
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500">Oral Prophylaxis</span>
                                    <span class="font-bold">₱1,200.00</span>
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500">Composite Filling</span>
                                    <span class="font-bold">₱1,000.00</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-blue-600 p-6 rounded-2xl shadow-lg text-white">
                            <h3 class="font-bold text-sm mb-2 flex items-center gap-2">
                                <i data-lucide="info" class="w-4 h-4"></i> Receptionist Tip
                            </h3>
                            <p class="text-xs opacity-90 leading-relaxed">
                                Always verify the patient's medical history before confirming their appointment status.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>