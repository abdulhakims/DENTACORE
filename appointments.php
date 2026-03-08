<?php
// appointments.php
session_name("admin_session");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "dentacore");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// --- LOGIC: STATUS UPDATE ---
if (isset($_GET['id']) && isset($_GET['new_status'])) {
    $id = intval($_GET['id']);
    $new_status = mysqli_real_escape_string($conn, $_GET['new_status']);
    mysqli_query($conn, "UPDATE appointments SET status = '$new_status' WHERE id = $id");
    header("Location: appointments.php?msg=Status Updated");
    exit();
}

// --- LOGIC: ADD APPOINTMENT (MAY EMAIL) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_appointment'])) {
    $name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $time = mysqli_real_escape_string($conn, $_POST['appointment_time']);
    
    $query = "INSERT INTO appointments (patient_name, email, service, appointment_date, appointment_time, status) 
              VALUES ('$name', '$email', '$service', '$date', '$time', 'pending')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: appointments.php?msg=Added");
        exit();
    }
}

// --- AJAX LIVE SEARCH ---
if (isset($_GET['ajax'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
    $filter = mysqli_real_escape_string($conn, $_GET['status_filter'] ?? '');

    $query = "SELECT * FROM appointments WHERE (patient_name LIKE '%$search%' OR service LIKE '%$search%' OR email LIKE '%$search%')";
    if ($filter != '') { $query .= " AND status = '$filter'"; }
    $query .= " ORDER BY appointment_date DESC, appointment_time ASC";
    
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $status_badge = [
                'pending' => 'bg-yellow-100 text-yellow-700',
                'confirmed' => 'bg-green-100 text-green-700',
                'completed' => 'bg-blue-100 text-blue-700',
                'cancelled' => 'bg-red-100 text-red-700'
            ][$row['status']] ?? 'bg-gray-100 text-gray-700';

            echo "<tr class='hover:bg-sentiment-cream/30 transition-colors'>
                <td class='px-6 py-4'>
                    <div class='font-bold text-sentiment-charcoal'>{$row['patient_name']}</div>
                    <div class='text-[11px] text-sentiment-gold font-medium'>{$row['email']}</div>
                    <div class='text-[10px] text-sentiment-medium-gray italic'>ID: #{$row['id']}</div>
                </td>
                <td class='px-6 py-4 text-sm text-sentiment-dark-gray'>{$row['service']}</td>
                <td class='px-6 py-4'>
                    <div class='text-sm font-semibold'>".date('M d, Y', strtotime($row['appointment_date']))."</div>
                    <div class='text-xs text-sentiment-gold'>".date('h:i A', strtotime($row['appointment_time']))."</div>
                </td>
                <td class='px-6 py-4'>
                    <span class='px-3 py-1 rounded-full text-[10px] font-bold uppercase $status_badge'>{$row['status']}</span>
                </td>
                <td class='px-6 py-4 text-center'>
                    <div class='flex justify-center gap-2'>";
            
            if($row['status'] == 'pending') {
                echo "<a href='?id={$row['id']}&new_status=confirmed' class='p-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-600 hover:text-white'><i data-lucide='check' class='w-4 h-4'></i></a>";
            }
            if($row['status'] != 'completed' && $row['status'] != 'cancelled') {
                echo "<a href='?id={$row['id']}&new_status=completed' class='p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white'><i data-lucide='check-circle' class='w-4 h-4'></i></a>
                      <a href='?id={$row['id']}&new_status=cancelled' class='p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white'><i data-lucide='x' class='w-4 h-4'></i></a>";
            }
            echo "</div></td></tr>";
        }
    } else {
        echo "<tr><td colspan='5' class='p-10 text-center text-gray-400 italic'>No records found.</td></tr>";
    }
    exit;
}

$admin_name = $_SESSION['fullname'] ?? 'Admin';
$admin_role = ucfirst($_SESSION['role'] ?? 'Staff');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | DENTACORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'playfair': ['Playfair Display', 'serif'], 'montserrat': ['Montserrat', 'sans-serif'] },
                    colors: { sentiment: { gold: '#D4AF37', charcoal: '#2C2C2C', cream: '#FAF9F6', 'medium-gray': '#6B6B6B', 'light-gray': '#F5F5F5', 'dark-gray': '#3D3D3D' } }
                }
            }
        }
    </script>
    <style> 
        .gold-gradient-bg { background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%); }
        .sidebar-link { transition: all 0.3s ease; border-left: 3px solid transparent; }
        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.1) 0%, transparent 100%);
            border-left: 3px solid #D4AF37;
            color: #D4AF37;
        }
    </style>
</head>
<body class="font-montserrat bg-sentiment-cream text-sentiment-charcoal">

<div class="flex h-screen overflow-hidden">
    <aside class="w-64 bg-white border-r border-sentiment-gold/10 flex flex-col shadow-lg z-20">
        <div class="p-6 border-b border-sentiment-gold/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 gold-gradient-bg rounded-lg flex items-center justify-center shadow-lg">
                    <i data-lucide="tooth" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <h1 class="font-playfair font-bold text-lg">DENTACORE</h1>
                    <p class="text-[10px] text-sentiment-gold uppercase tracking-wider">Admin Panel</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4">
                <div class="px-4 mb-2 text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Main</div>
                <a href="admindashboard.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray hover:text-sentiment-gold">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="appointments.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sentiment-gold">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    <span>Appointments</span>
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

        <div class="p-4 border-t border-sentiment-gold/10 bg-sentiment-cream">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 gold-gradient-bg rounded-full flex items-center justify-center text-white font-bold">
                    <?php echo strtoupper(substr($admin_name, 0, 2)); ?>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold truncate"><?php echo $admin_name; ?></p>
                    <p class="text-xs text-sentiment-gold"><?php echo $admin_role; ?></p>
                </div>
                <a href="logout.php" class="text-sentiment-medium-gray hover:text-red-500"><i data-lucide="log-out" class="w-5 h-5"></i></a>
            </div>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto">
        <header class="bg-white border-b border-sentiment-gold/10 sticky top-0 z-10 px-8 py-4 flex justify-between items-center">
            <div>
                <h2 class="font-playfair text-2xl font-bold">Appointments</h2>
                <p class="text-xs text-sentiment-medium-gray">Manage clinic schedules and patient contact</p>
            </div>
            <button onclick="toggleModal()" class="gold-gradient-bg text-white px-6 py-2 rounded-full text-sm font-semibold flex items-center gap-2 shadow-lg"><i data-lucide="plus" class="w-4 h-4"></i> New Appointment</button>
        </header>

        <div class="p-8">
            <div class="bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm mb-8">
                <div class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[300px]">
                        <label class="text-xs font-bold text-sentiment-medium-gray uppercase mb-2 block">Search Patient / Service / Email</label>
                        <div class="relative">
                            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-sentiment-medium-gray"></i>
                            <input type="text" id="searchInput" class="w-full pl-10 pr-4 py-2 bg-sentiment-light-gray rounded-lg border-none focus:ring-2 focus:ring-sentiment-gold" placeholder="Start typing...">
                        </div>
                    </div>
                    <div class="w-48">
                        <label class="text-xs font-bold text-sentiment-medium-gray uppercase mb-2 block">Status Filter</label>
                        <select id="statusFilter" class="w-full px-4 py-2 bg-sentiment-light-gray rounded-lg border-none focus:ring-2 focus:ring-sentiment-gold">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-sentiment-gold/10 shadow-sm overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-sentiment-cream border-b border-sentiment-gold/10 uppercase text-[10px] font-bold text-sentiment-medium-gray">
                        <tr>
                            <th class="px-6 py-4">Patient & Email</th>
                            <th class="px-6 py-4">Service</th>
                            <th class="px-6 py-4">Schedule</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentTableBody" class="divide-y divide-sentiment-light-gray">
                        </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<div id="appointmentModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="gold-gradient-bg p-6 text-white flex justify-between items-center">
            <h3 class="font-playfair text-xl font-bold">New Appointment</h3>
            <button onclick="toggleModal()"><i data-lucide="x"></i></button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="add_appointment" value="1">
            
            <div>
                <label class="text-[10px] font-bold text-sentiment-medium-gray uppercase block mb-1">Patient Full Name</label>
                <input type="text" name="patient_name" placeholder="John Doe" required class="w-full px-4 py-2 bg-sentiment-light-gray rounded-lg border-none focus:ring-2 focus:ring-sentiment-gold">
            </div>

            <div>
                <label class="text-[10px] font-bold text-sentiment-medium-gray uppercase block mb-1">Email Address</label>
                <input type="email" name="email" placeholder="patient@email.com" required class="w-full px-4 py-2 bg-sentiment-light-gray rounded-lg border-none focus:ring-2 focus:ring-sentiment-gold">
            </div>

            <div>
                <label class="text-[10px] font-bold text-sentiment-medium-gray uppercase block mb-1">Service</label>
                <input type="text" name="service" placeholder="Dental Checkup" required class="w-full px-4 py-2 bg-sentiment-light-gray rounded-lg border-none focus:ring-2 focus:ring-sentiment-gold">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-bold text-sentiment-medium-gray uppercase block mb-1">Date</label>
                    <input type="date" name="appointment_date" required class="w-full px-4 py-2 bg-sentiment-light-gray rounded-lg border-none focus:ring-2 focus:ring-sentiment-gold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-sentiment-medium-gray uppercase block mb-1">Time</label>
                    <input type="time" name="appointment_time" required class="w-full px-4 py-2 bg-sentiment-light-gray rounded-lg border-none focus:ring-2 focus:ring-sentiment-gold">
                </div>
            </div>
            
            <button type="submit" class="w-full py-3 gold-gradient-bg text-white rounded-lg font-bold shadow-lg mt-4 hover:shadow-xl transition-all">Book Appointment</button>
        </form>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('appointmentTableBody');

    function fetchAppointments() {
        const search = searchInput.value;
        const status = statusFilter.value;
        fetch(`appointments.php?ajax=1&search=${encodeURIComponent(search)}&status_filter=${status}`)
            .then(res => res.text())
            .then(data => {
                tableBody.innerHTML = data;
                lucide.createIcons();
            });
    }

    searchInput.addEventListener('input', fetchAppointments);
    statusFilter.addEventListener('change', fetchAppointments);
    window.onload = fetchAppointments;
    function toggleModal() { document.getElementById('appointmentModal').classList.toggle('hidden'); }
    lucide.createIcons();
</script>

</body>
</html>