<?php
// treatments.php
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

// --- LOGIC: DELETE TREATMENT ---
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    if (mysqli_query($conn, "DELETE FROM treatments WHERE id = '$id'")) {
        $notification = "Service successfully deleted.";
    }
}

// --- LOGIC: ADD & EDIT TREATMENT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['treatment_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    if (isset($_POST['add_treatment'])) {
        $sql = "INSERT INTO treatments (treatment_name, category, description, price) VALUES ('$name', '$category', '$description', '$price')";
        if (mysqli_query($conn, $sql)) { $notification = "New service added successfully."; }
    } elseif (isset($_POST['edit_treatment'])) {
        $id = mysqli_real_escape_string($conn, $_POST['treatment_id']);
        $sql = "UPDATE treatments SET treatment_name='$name', category='$category', description='$description', price='$price' WHERE id='$id'";
        if (mysqli_query($conn, $sql)) { $notification = "Service updated successfully."; }
    }
}

// --- AJAX LIVE SEARCH LOGIC ---
if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
    $query = "SELECT * FROM treatments WHERE (treatment_name LIKE '%$search%' OR category LIKE '%$search%') ORDER BY treatment_name ASC";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
            echo "
            <div class='bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-all p-6 group relative'>
                <div class='mb-4'>
                    <span class='text-[10px] uppercase font-bold tracking-widest px-3 py-1 bg-sentiment-cream text-sentiment-gold rounded-full border border-sentiment-gold/20'>{$row['category']}</span>
                </div>
                <h3 class='text-lg font-bold mb-2 group-hover:text-sentiment-gold transition-colors'>{$row['treatment_name']}</h3>
                <p class='text-xs text-gray-400 leading-relaxed mb-6 line-clamp-2 h-8'>{$row['description']}</p>
                
                <div class='flex items-center justify-between pt-4 border-t border-gray-50'>
                    <div>
                        <span class='text-[9px] text-gray-400 font-bold uppercase block'>Standard Price</span>
                        <span class='text-xl font-bold text-sentiment-charcoal'>₱" . number_format($row['price'], 2) . "</span>
                    </div>
                    <div class='flex gap-2'>
                        <button onclick='openEditModal($rowData)' class='p-2 bg-gray-50 text-gray-400 hover:text-sentiment-gold rounded-lg transition'><i data-lucide='edit-3' class='w-4 h-4'></i></button>
                        <button onclick='confirmDelete({$row['id']})' class='p-2 bg-gray-50 text-gray-400 hover:text-red-500 rounded-lg transition'><i data-lucide='trash-2' class='w-4 h-4'></i></button>
                    </div>
                </div>
            </div>";
        }
    } else {
        echo "<div class='col-span-full p-20 text-center text-gray-400 italic'>No services found matching your search.</div>";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatments | DENTACORE</title>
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
            <a href="patients.php" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sentiment-dark-gray">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Patients</span>
            </a>
            <a href="treatments.php" class="sidebar-link active flex items-center gap-3 px-6 py-3 text-sentiment-gold font-semibold">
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
                <h2 class="font-playfair text-2xl font-bold">Services Library</h2>
                <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-1">Dental Procedures & Pricing</p>
            </div>
            <button onclick="toggleModal('addModal')" class="w-full sm:w-auto gold-grad text-white px-6 py-3 rounded-full text-sm font-semibold shadow-lg hover:brightness-105 flex items-center justify-center gap-2 transition">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Add New Service
            </button>
        </header>

        <div class="p-8">
            <div class="bg-white p-4 rounded-3xl border border-gray-100 shadow-sm mb-8">
                <div class="relative flex-1">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                    <input type="text" id="ajaxSearch" placeholder="Start typing to search services..." 
                           class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-2xl outline-none focus:border-sentiment-gold transition text-sm">
                </div>
            </div>

            <div id="treatmentGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                </div>
        </div>
    </main>
</div>

<div id="addModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
        <div class="gold-grad p-6 text-white flex justify-between">
            <h3 class="font-bold">Add Service</h3>
            <button onclick="toggleModal('addModal')"><i data-lucide="x"></i></button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="add_treatment" value="1">
            <input type="text" name="treatment_name" placeholder="Service Name" required class="w-full p-3 bg-gray-50 border rounded-xl outline-none">
            <select name="category" class="w-full p-3 bg-gray-50 border rounded-xl outline-none">
                <option>General Dentistry</option>
                <option>Cosmetic</option>
                <option>Orthodontics</option>
                <option>Oral Surgery</option>
            </select>
            <input type="number" name="price" step="0.01" placeholder="Price" required class="w-full p-3 bg-gray-50 border rounded-xl outline-none">
            <textarea name="description" placeholder="Description" class="w-full p-3 bg-gray-50 border rounded-xl outline-none h-24"></textarea>
            <button type="submit" class="w-full py-3 gold-grad text-white font-bold rounded-xl shadow-lg">Save Service</button>
        </form>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl">
        <div class="bg-sentiment-charcoal p-6 text-white flex justify-between">
            <h3 class="font-bold text-sentiment-gold">Edit Service</h3>
            <button onclick="toggleModal('editModal')"><i data-lucide="x"></i></button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="edit_treatment" value="1">
            <input type="hidden" name="treatment_id" id="edit_id">
            <input type="text" name="treatment_name" id="edit_name" required class="w-full p-3 bg-gray-50 border rounded-xl outline-none">
            <select name="category" id="edit_category" class="w-full p-3 bg-gray-50 border rounded-xl outline-none">
                <option>General Dentistry</option>
                <option>Cosmetic</option>
                <option>Orthodontics</option>
                <option>Oral Surgery</option>
            </select>
            <input type="number" name="price" id="edit_price" step="0.01" required class="w-full p-3 bg-gray-50 border rounded-xl outline-none">
            <textarea name="description" id="edit_description" class="w-full p-3 bg-gray-50 border rounded-xl outline-none h-24"></textarea>
            <button type="submit" class="w-full py-3 gold-grad text-white font-bold rounded-xl shadow-lg">Update Service</button>
        </form>
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center">
        <h3 class="text-xl font-bold mb-4">Confirm Delete?</h3>
        <div class="flex gap-3">
            <button onclick="toggleModal('deleteModal')" class="flex-1 py-2 bg-gray-100 rounded-lg font-bold">Cancel</button>
            <a id="deleteConfirmBtn" href="#" class="flex-1 py-2 bg-red-500 text-white rounded-lg font-bold">Delete</a>
        </div>
    </div>
</div>

<script>
    const searchInput = document.getElementById('ajaxSearch');
    const gridContainer = document.getElementById('treatmentGrid');

    // AJAX Function to fetch treatments
    function fetchTreatments(query = '') {
        fetch(`treatments.php?ajax=1&search=${encodeURIComponent(query)}`)
            .then(res => res.text())
            .then(data => {
                gridContainer.innerHTML = data;
                lucide.createIcons(); // Re-initialize icons for new content
            });
    }

    // Load treatments on page load
    window.onload = () => fetchTreatments();

    // Listen to typing in search bar
    searchInput.addEventListener('input', (e) => {
        fetchTreatments(e.target.value);
    });

    // Modal controls
    function toggleModal(id) { document.getElementById(id).classList.toggle('hidden'); }
    
    function confirmDelete(id) { 
        document.getElementById('deleteConfirmBtn').href = "treatments.php?delete_id=" + id; 
        toggleModal('deleteModal'); 
    }

    function openEditModal(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_name').value = data.treatment_name;
        document.getElementById('edit_category').value = data.category;
        document.getElementById('edit_price').value = data.price;
        document.getElementById('edit_description').value = data.description;
        toggleModal('editModal');
    }

    document.addEventListener("DOMContentLoaded", () => { lucide.createIcons(); });
</script>
</body>
</html>