<?php
session_start();

// SECURITY CHECK
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'dentist') {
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

    $today = date('Y-m-d');
    $stmt = $pdo->prepare("
        SELECT a.*, p.full_name as patient_name, p.gender, p.birthdate, p.patient_id_code
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        WHERE a.appointment_date = ? AND a.status != 'Completed'
        ORDER BY a.appointment_time ASC
    ");
    $stmt->execute([$today]);
    $queue = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dentist Portal | SENTIMENTS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sentiment: { 
                            gold: '#D4AF37', 
                            'gold-dark': '#B8860B', 
                            charcoal: '#2C2C2C', 
                            'light-gray': '#F5F5F5',
                            'border': '#E5E7EB'
                        }
                    },
                    fontFamily: { 
                        playfair: ['Playfair Display', 'serif'], 
                        montserrat: ['Montserrat', 'sans-serif'] 
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-sentiment-light-gray font-montserrat text-sentiment-charcoal">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-sentiment-charcoal text-white hidden md:flex flex-col shadow-2xl">
            <div class="p-6 border-b border-white/10 text-center">
                <h1 class="font-playfair text-2xl font-bold text-sentiment-gold">SENTIMENTS</h1>
                <p class="text-[10px] tracking-[3px] uppercase opacity-60">Clinical Suite</p>
            </div>
            
            <nav class="flex-1 p-4 space-y-2 mt-4">
                <a href="dentist.php" class="flex items-center gap-3 p-3 bg-sentiment-gold text-white rounded-xl shadow-lg">
                    <i data-lucide="stethoscope" class="w-5 h-5"></i>
                    <span class="font-semibold text-sm">Treatment Room</span>
                </a>
                <a href="patient_records.php" class="flex items-center gap-3 p-3 text-white/70 hover:bg-white/5 hover:text-white rounded-xl transition">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                    <span class="text-sm">Patient Records</span>
                </a>
                <a href="xray_gallery.php" class="flex items-center gap-3 p-3 text-white/70 hover:bg-white/5 hover:text-white rounded-xl transition">
                    <i data-lucide="image" class="w-5 h-5"></i>
                    <span class="text-sm">X-Ray Gallery</span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10">
                <a href="logout.php" class="flex items-center gap-3 p-3 text-red-400 hover:bg-red-500/10 rounded-xl transition">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span class="text-sm">Logout</span>
                </a>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            <header class="bg-white p-4 px-8 flex justify-between items-center border-b border-gray-200">
                <div>
                    <h2 class="text-sm font-bold text-sentiment-gold uppercase tracking-widest leading-none mb-1">Welcome, Doctor</h2>
                    <p class="text-xl font-bold font-playfair">Dr. <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gray-200 rounded-full overflow-hidden border-2 border-sentiment-gold">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name']); ?>&background=D4AF37&color=fff" alt="Profile">
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <div class="lg:col-span-4 space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                                <h3 class="font-playfair text-lg font-bold uppercase tracking-tight text-sentiment-charcoal">Queue</h3>
                                <span class="bg-sentiment-charcoal text-sentiment-gold text-[10px] font-bold px-3 py-1 rounded-full">
                                    <?php echo count($queue); ?> WAITING
                                </span>
                            </div>
                            <div class="p-4 space-y-3">
                                <?php if(count($queue) > 0): ?>
                                    <?php foreach($queue as $p): ?>
                                        <div class="p-4 rounded-xl border border-gray-100 bg-white hover:border-sentiment-gold cursor-pointer transition shadow-sm group">
                                            <div class="flex justify-between items-start mb-2">
                                                <span class="text-[10px] font-bold text-sentiment-gold"><?php echo date('h:i A', strtotime($p['appointment_time'])); ?></span>
                                                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 group-hover:text-sentiment-gold transition"></i>
                                            </div>
                                            <p class="font-bold text-sm text-sentiment-charcoal"><?php echo $p['patient_name']; ?></p>
                                            <p class="text-[10px] text-gray-400 font-semibold"><?php echo $p['patient_id_code']; ?> • <?php echo $p['gender']; ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-12">
                                        <i data-lucide="coffee" class="w-8 h-8 text-gray-200 mx-auto mb-2"></i>
                                        <p class="text-[11px] text-gray-400 italic">No patients waiting in line.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-8">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 h-full flex flex-col min-h-[550px] overflow-hidden">
                            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
                                <div>
                                    <h3 class="font-playfair text-xl font-bold">Treatment Room</h3>
                                    <p class="text-[11px] text-gray-400 font-semibold tracking-wide uppercase mt-1">Select patient to start charting</p>
                                </div>
                                <div class="bg-sentiment-charcoal p-3 rounded-xl shadow-lg">
                                    <i data-lucide="activity" class="text-sentiment-gold w-6 h-6"></i>
                                </div>
                            </div>
                            
                            <div class="flex-1 flex flex-col items-center justify-center p-12 text-center bg-gray-50/30">
                                
                                <div class="max-w-xs space-y-6">
                                    <div class="w-20 h-20 bg-white rounded-3xl shadow-md border border-gray-100 flex items-center justify-center mx-auto">
                                        <i data-lucide="database-zap" class="text-sentiment-gold w-10 h-10"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-sentiment-charcoal">Odontogram Ready</h4>
                                        <p class="text-[12px] text-gray-500 mt-2 leading-relaxed">Load the patient's record to visualize their dental chart and previous procedures.</p>
                                    </div>
                                    <button class="w-full bg-sentiment-charcoal text-white text-xs font-bold py-3 rounded-xl hover:bg-black transition-all shadow-md">
                                        LOAD CLINICAL DATA
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-sentiment-charcoal p-6 rounded-2xl shadow-lg text-white">
                        <p class="text-[10px] font-bold text-sentiment-gold uppercase tracking-[2px] mb-2">Clinical Note</p>
                        <p class="text-xs opacity-80 leading-relaxed">Ensure all medical history forms are updated before starting any extraction procedures.</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-50 text-sentiment-gold rounded-xl flex items-center justify-center">
                            <i data-lucide="check-square" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Completed</p>
                            <h3 class="text-xl font-bold">0 Today</h3>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-50 text-sentiment-gold rounded-xl flex items-center justify-center">
                            <i data-lucide="calendar" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Date</p>
                            <h3 class="text-sm font-bold"><?php echo date('F d, Y'); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>