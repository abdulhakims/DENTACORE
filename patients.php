<?php
// patients.php
session_name("admin_session");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "dentacore");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$notification = "";
$admin_name = $_SESSION['fullname'] ?? 'Admin';
$admin_role = ucfirst($_SESSION['role'] ?? 'Staff');

// --- LOGIC: DELETE ---
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    if (mysqli_query($conn, "DELETE FROM patients WHERE id = '$id'")) {
        $notification = "Patient record has been permanently removed.";
    }
}

// --- LOGIC: ADD & EDIT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $bday = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $addr = mysqli_real_escape_string($conn, $_POST['address']);

    if (isset($_POST['add_patient'])) {
        $year = date("Y");
        $res_c = mysqli_query($conn, "SELECT COUNT(*) as total FROM patients");
        $row_c = mysqli_fetch_assoc($res_c);
        $id_code = "P-" . $year . "-" . str_pad($row_c['total'] + 1, 3, '0', STR_PAD_LEFT);
        
        $sql = "INSERT INTO patients (patient_id_code, full_name, email, phone, gender, birthdate, address) VALUES ('$id_code', '$name', '$email', '$phone', '$gender', '$bday', '$addr')";
        if (mysqli_query($conn, $sql)) { $notification = "New patient registered successfully."; }
    } 
    elseif (isset($_POST['edit_patient'])) {
        $id = mysqli_real_escape_string($conn, $_POST['patient_db_id']);
        $sql = "UPDATE patients SET full_name='$name', email='$email', phone='$phone', gender='$gender', birthdate='$bday', address='$addr' WHERE id='$id'";
        if (mysqli_query($conn, $sql)) { $notification = "Patient information updated successfully."; }
    }
}

// --- AJAX LIVE SEARCH LOGIC ---
if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
    $query = "SELECT * FROM patients WHERE (full_name LIKE '%$search%' OR patient_id_code LIKE '%$search%' OR phone LIKE '%$search%') ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
            echo "<tr class='hover:bg-sentiment-cream/30 transition-all group'>
                    <td class='px-6 py-5'>
                        <div class='font-bold text-sentiment-charcoal'>{$row['full_name']}</div>
                        <div class='text-[10px] text-gray-400 font-bold uppercase mt-1'>{$row['patient_id_code']}</div>
                    </td>
                    <td class='px-6 py-5'>
                        <div class='text-sm text-gray-600 font-medium'>{$row['phone']}</div>
                        <div class='text-xs text-gray-400 truncate max-w-[150px]'>".($row['email'] ?: 'No Email')."</div>
                    </td>
                    <td class='px-6 py-5 text-center'>
                        <span class='text-[9px] font-bold px-2 py-0.5 rounded-full border border-gray-200 uppercase'>{$row['gender']}</span>
                        <div class='text-[10px] text-gray-500 mt-2 font-medium italic'>".($row['birthdate'] ?: '---')."</div>
                    </td>
                    <td class='px-6 py-5'>
                        <p class='text-xs text-gray-500 line-clamp-1 italic max-w-[200px]'>".($row['address'] ?: 'Not specified')."</p>
                    </td>
                    <td class='px-6 py-5'>
                        <div class='flex justify-center gap-2'>
                            <button onclick='openViewModal($rowData)' class='p-2.5 bg-gray-50 text-gray-400 hover:text-sentiment-gold rounded-xl transition shadow-sm'><i data-lucide='eye' class='w-4 h-4'></i></button>
                            <button onclick='openEditModal($rowData)' class='p-2.5 bg-gray-50 text-gray-400 hover:text-sentiment-charcoal rounded-xl transition shadow-sm'><i data-lucide='edit-3' class='w-4 h-4'></i></button>
                            <button onclick='confirmDelete({$row['id']})' class='p-2.5 bg-gray-50 text-gray-400 hover:text-red-500 rounded-xl transition shadow-sm'><i data-lucide='trash-2' class='w-4 h-4'></i></button>
                        </div>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5' class='p-20 text-center text-gray-400 italic'>No patients found.</td></tr>";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients | DENTACORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'playfair': ['Playfair Display', 'serif'], 'montserrat': ['Montserrat', 'sans-serif'] },
                    colors: { 
                        sentiment: { 
                            gold: '#D4AF37', 
                            charcoal: '#2C2C2C', 
                            cream: '#FAF9F6',
                            'medium-gray': '#6B6B6B', 
                            'light-gray': '#F5F5F5', 
                            'dark-gray': '#3D3D3D' 
                        } 
                    }
                }
            }
        }
    </script>
    <style>
        .gold-grad { background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%); }
        .gold-gradient-bg { background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .sidebar-link { transition: all 0.3s ease; border-left: 3px solid transparent; }
        .sidebar-link:hover, .sidebar-link.active {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.1) 0%, transparent 100%);
            border-left: 3px solid #D4AF37;
            color: #D4AF37;
        }
    </style>
</head>
<body class="font-montserrat bg-sentiment-cream text-sentiment-charcoal overflow-hidden">

<?php if ($notification): ?>
<div id="toast" class="fixed top-5 right-5 z-[100] bg-sentiment-charcoal text-white px-6 py-4 rounded-2xl shadow-2xl border-l-4 border-sentiment-gold flex items-center gap-3">
    <i data-lucide="check-circle" class="text-sentiment-gold w-5 h-5"></i>
    <span class="text-sm font-semibold"><?= $notification ?></span>
</div>
<script>setTimeout(() => { document.getElementById('toast').remove(); }, 3500);</script>
<?php endif; ?>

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
            <a href="admindashboard.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span>Dashboard</span>
            </a>
            <a href="appointments.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
                <i data-lucide="calendar" class="w-5 h-5"></i>
                <span>Appointments</span>
            </a>
            <a href="patients.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sentiment-gold font-semibold">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Patients</span>
            </a>
            <a href="treatments.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
                <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                <span>Treatments</span>
            </a>

            <div class="px-4 mt-6 mb-2 text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">Management</div>
            <a href="staff.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
                <i data-lucide="user-cog" class="w-5 h-5"></i>
                <span>Staff Management</span>
            </a>
            <a href="reports.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
                <i data-lucide="file-text" class="w-5 h-5"></i>
                <span>Reports</span>
            </a>
            <a href="activity_logs.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
                <i data-lucide="activity" class="w-5 h-5"></i>
                <span>Activity Logs</span>
            </a>
            
            <div class="px-4 mt-6 mb-2 text-xs font-semibold text-sentiment-medium-gray uppercase tracking-wider">System</div>
            <a href="settings.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
                <i data-lucide="settings" class="w-5 h-5"></i>
                <span>Settings</span>
            </a>
            <a href="backup.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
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

    <main class="flex-1 overflow-y-auto no-scrollbar">
        <header class="bg-white border-b px-8 py-6 flex flex-col sm:flex-row justify-between items-center sticky top-0 z-10 gap-4 shadow-sm">
            <div>
                <h2 class="font-playfair text-2xl font-bold">Patient Records</h2>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">Live Database</p>
            </div>
            <button onclick="toggleModal('addModal')" class="w-full sm:w-auto gold-grad text-white px-6 py-3 rounded-full text-sm font-semibold shadow-lg hover:brightness-105 flex items-center justify-center gap-2 transition">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Add New Patient
            </button>
        </header>

        <div class="p-4 lg:p-8">
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm mb-8">
                <div class="relative flex-1">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                    <input type="text" id="liveSearch" placeholder="Start typing a name or ID number..." 
                           class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:border-sentiment-gold transition text-sm">
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto no-scrollbar">
                    <table class="w-full text-left min-w-[1000px]">
                        <thead class="bg-gray-50/50 border-b">
                            <tr>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Name & ID</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Contact</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Bio</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Address</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="patientTableBody" class="divide-y divide-gray-50"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<div id="addModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-lg overflow-hidden shadow-2xl animate-in zoom-in duration-300">
        <div class="gold-grad p-8 text-white flex justify-between items-center">
            <h3 class="font-playfair text-2xl font-bold">New Registration</h3>
            <button onclick="toggleModal('addModal')"><i data-lucide="x"></i></button>
        </div>
        <form method="POST" class="p-8 space-y-4">
            <input type="hidden" name="add_patient" value="1">
            <input type="text" name="full_name" placeholder="Full Name" required class="w-full p-4 bg-gray-50 border rounded-2xl outline-none focus:border-sentiment-gold transition">
            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="phone" placeholder="Phone Number" required class="w-full p-4 bg-gray-50 border rounded-2xl outline-none">
                <select name="gender" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none"><option>Male</option><option>Female</option></select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <input type="email" name="email" placeholder="Email" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none">
                <input type="date" name="birthdate" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none">
            </div>
            <textarea name="address" placeholder="Home Address" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none h-24 resize-none"></textarea>
            <button type="submit" class="w-full py-4 gold-grad text-white font-bold rounded-2xl shadow-xl uppercase text-sm tracking-widest">Register Patient</button>
        </form>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="bg-sentiment-charcoal p-8 text-white flex justify-between items-center">
            <h3 class="font-playfair text-2xl font-bold text-sentiment-gold">Update Patient</h3>
            <button onclick="toggleModal('editModal')"><i data-lucide="x"></i></button>
        </div>
        <form method="POST" class="p-8 space-y-4">
            <input type="hidden" name="edit_patient" value="1">
            <input type="hidden" name="patient_db_id" id="edit_id">
            <input type="text" name="full_name" id="edit_name" required class="w-full p-4 bg-gray-50 border rounded-2xl outline-none focus:border-sentiment-gold">
            <div class="grid grid-cols-2 gap-4">
                <input type="text" name="phone" id="edit_phone" required class="w-full p-4 bg-gray-50 border rounded-2xl outline-none">
                <select name="gender" id="edit_gender" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none"><option>Male</option><option>Female</option></select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <input type="email" name="email" id="edit_email" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none">
                <input type="date" name="birthdate" id="edit_bday" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none">
            </div>
            <textarea name="address" id="edit_addr" class="w-full p-4 bg-gray-50 border rounded-2xl outline-none h-24 resize-none"></textarea>
            <button type="submit" class="w-full py-4 gold-grad text-white font-bold rounded-2xl shadow-xl uppercase text-sm tracking-widest">Apply Changes</button>
        </form>
    </div>
</div>

<div id="viewModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-md overflow-hidden shadow-2xl">
        <div class="gold-grad p-10 text-white text-center">
            <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-3 border-4 border-white/20 shadow-lg" id="view_initial"></div>
            <h3 class="font-playfair text-2xl font-bold" id="view_name"></h3>
            <p class="text-[10px] uppercase tracking-widest opacity-80" id="view_code"></p>
        </div>
        <div class="p-8 space-y-4">
            <div class="flex justify-between border-b pb-2"><span class="text-[10px] text-gray-400 font-bold">PHONE</span><span class="text-sm font-semibold" id="view_phone"></span></div>
            <div class="flex justify-between border-b pb-2"><span class="text-[10px] text-gray-400 font-bold">EMAIL</span><span class="text-sm font-semibold" id="view_email"></span></div>
            <div class="flex justify-between border-b pb-2"><span class="text-[10px] text-gray-400 font-bold">GENDER</span><span class="text-sm font-semibold" id="view_gender"></span></div>
            <div class="flex justify-between border-b pb-2"><span class="text-[10px] text-gray-400 font-bold">BIRTHDAY</span><span class="text-sm font-semibold" id="view_bday"></span></div>
            <div class="pt-2"><p class="text-[10px] text-gray-400 font-bold uppercase">Address</p><p class="text-xs text-gray-600 italic mt-1 leading-relaxed" id="view_addr"></p></div>
            <button onclick="toggleModal('viewModal')" class="w-full py-4 bg-gray-100 text-gray-500 font-bold rounded-2xl mt-4">Close</button>
        </div>
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] p-8 max-w-sm w-full text-center shadow-2xl">
        <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4"><i data-lucide="alert-triangle"></i></div>
        <h3 class="text-xl font-bold mb-2">Delete Record?</h3>
        <p class="text-sm text-gray-500 mb-8 leading-relaxed">This process cannot be undone.</p>
        <div class="flex gap-3">
            <button onclick="toggleModal('deleteModal')" class="flex-1 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold text-sm">Cancel</button>
            <a id="deleteConfirmBtn" href="#" class="flex-1 py-3 bg-red-500 text-white rounded-xl font-bold text-sm">Confirm</a>
        </div>
    </div>
</div>

<script>
    // --- LIVE SEARCH SCRIPT ---
    const searchInput = document.getElementById('liveSearch');
    const tableBody = document.getElementById('patientTableBody');

    function fetchPatients(query = '') {
        fetch(`patients.php?ajax=1&search=${encodeURIComponent(query)}`)
            .then(res => res.text())
            .then(data => {
                tableBody.innerHTML = data;
                lucide.createIcons(); 
            });
    }

    window.onload = () => fetchPatients();

    searchInput.addEventListener('input', (e) => {
        fetchPatients(e.target.value);
    });

    // --- MODAL CONTROLS ---
    function toggleModal(id) { document.getElementById(id).classList.toggle('hidden'); }
    function confirmDelete(id) { document.getElementById('deleteConfirmBtn').href = "patients.php?delete_id=" + id; toggleModal('deleteModal'); }

    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_name').value = data.full_name;
        document.getElementById('edit_phone').value = data.phone;
        document.getElementById('edit_gender').value = data.gender;
        document.getElementById('edit_email').value = data.email;
        document.getElementById('edit_bday').value = data.birthdate;
        document.getElementById('edit_addr').value = data.address;
        toggleModal('editModal');
    }

    function openViewModal(data) {
        document.getElementById('view_initial').innerText = data.full_name.charAt(0).toUpperCase();
        document.getElementById('view_name').innerText = data.full_name;
        document.getElementById('view_code').innerText = data.patient_id_code;
        document.getElementById('view_phone').innerText = data.phone;
        document.getElementById('view_email').innerText = data.email || 'N/A';
        document.getElementById('view_gender').innerText = data.gender;
        document.getElementById('view_bday').innerText = data.birthdate || 'N/A';
        document.getElementById('view_addr').innerText = data.address || 'No address provided.';
        toggleModal('viewModal');
    }

    document.addEventListener("DOMContentLoaded", () => { lucide.createIcons(); });
</script>
</body>
</html>