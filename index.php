<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SENTIMENTS Dental Clinic | Premium Dental Care in Mabalacat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                            'soft-white': '#FEFEFE',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'fade-in': 'fadeIn 1s ease-out forwards',
                        'slide-up': 'slideUp 0.8s ease-out forwards',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(40px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .gold-gradient-text {
            background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gold-gradient-bg {
            background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%);
        }
        .hero-overlay {
            background: linear-gradient(to right, rgba(44, 44, 44, 0.9) 0%, rgba(44, 44, 44, 0.4) 100%);
        }
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #D4AF37 50%, transparent 100%);
        }
        .service-card {
            transition: all 0.4s ease;
        }
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.15);
        }
        .service-card:hover .service-icon {
            background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%);
            color: white;
        }
        .gallery-item {
            overflow: hidden;
            position: relative;
        }
        .gallery-item img {
            transition: transform 0.5s ease;
        }
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        .gallery-overlay {
            background: linear-gradient(to top, rgba(44, 44, 44, 0.8) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        .booking-input {
            transition: all 0.3s ease;
        }
        .booking-input:focus {
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background: linear-gradient(90deg, #D4AF37, #B8860B);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }
        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

       @keyframes cta-bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-6px); /* Moves up slightly */
    }
    }

    .cta-bounce {
        display: inline-flex; /* Ensures transform works correctly */
        animation: cta-bounce 2s ease-in-out infinite;
    }

    /* Stops the bouncing when the user tries to click it */
    .cta-bounce:hover {
        animation-play-state: paused;
    }
    </style>
</head>
<body class="font-montserrat text-sentiment-charcoal bg-sentiment-soft-white antialiased">


    <!-- Navigation -->
    <nav class="sticky top-0 w-full z-50 bg-white/95 backdrop-blur-md border-b border-sentiment-gold/10" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 gold-gradient-bg rounded-lg flex items-center justify-center shadow-lg">
                        <i data-lucide="tooth" class="w-6 h-6 text-white"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-playfair font-bold text-xl text-sentiment-charcoal tracking-tight">
                            SENTIMENTS
                        </span>
                        <span class="text-[10px] uppercase tracking-[0.3em] text-sentiment-gold font-semibold">Dental Clinic</span>
                    </div>
                </div>
                
                <div class="hidden lg:flex items-center gap-8">
                    <a href="#home" class="nav-link text-sm font-medium text-sentiment-charcoal hover:text-sentiment-gold transition-colors uppercase tracking-wider">Home</a>
                    <a href="#about" class="nav-link text-sm font-medium text-sentiment-charcoal hover:text-sentiment-gold transition-colors uppercase tracking-wider">About</a>
                    <a href="#services" class="nav-link text-sm font-medium text-sentiment-charcoal hover:text-sentiment-gold transition-colors uppercase tracking-wider">Services</a>
                    <a href="#gallery" class="nav-link text-sm font-medium text-sentiment-charcoal hover:text-sentiment-gold transition-colors uppercase tracking-wider">Gallery</a>
                    <a href="#booking" class="nav-link text-sm font-medium text-sentiment-charcoal hover:text-sentiment-gold transition-colors uppercase tracking-wider">Book Now</a>
                    <a href="#contact" class="nav-link text-sm font-medium text-sentiment-charcoal hover:text-sentiment-gold transition-colors uppercase tracking-wider">Contact</a>
                </div>

                  <!-- Pulsing CTA Button -->
                <a href="#booking" class="cta-bounce gold-gradient-bg text-white px-8 py-4 rounded-full font-bold hover:shadow-2xl transition-all duration-300 flex items-center gap-2 uppercase tracking-wider text-sm border-2 border-white/20">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    Schedule Your Visit
                </a>
                <a href="login.php" class="nav-link text-sm font-medium text-sentiment-charcoal hover:text-sentiment-gold transition-colors uppercase tracking-wider">Sign in</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative h-screen min-h-[700px] flex items-center">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" 
                 alt="Modern Dental Clinic" 
                 class="w-full h-full object-cover">
            <div class="hero-overlay absolute inset-0"></div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl animate-slide-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white text-xs uppercase tracking-[0.2em] mb-6">
                    <span class="w-2 h-2 bg-sentiment-gold rounded-full animate-pulse"></span>
                    Established March 2025
                </div>
                
                <h1 class="font-playfair text-5xl lg:text-7xl font-bold text-white leading-tight mb-6">
                    Exceptional Dental Care <br>
                    <span class="text-sentiment-gold">For Your Family</span>
                </h1>
                
                <p class="text-lg text-white/80 mb-8 font-light leading-relaxed max-w-lg">
                    Experience world-class dental services at SENTIMENTS Dental Clinic. 
                    Dr. Ulysses Ellese and our team provide personalized care using the latest technology.
                </p>
                
                <div class="flex flex-wrap gap-4">
                    <a href="#booking" class="cta-bounce cta-pulse gold-gradient-bg text-white px-8 py-4 rounded-full font-bold hover:shadow-2xl transition-all duration-300 flex items-center gap-2 uppercase tracking-wider text-sm border-2 border-white/20">
                        Book Appointment Now
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="#services" class="bg-white/10 backdrop-blur-sm text-white border border-white/30 px-8 py-4 rounded-full font-semibold hover:bg-white/20 transition-all duration-300 uppercase tracking-wider text-sm">
                        Our Services
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <i data-lucide="chevron-down" class="w-6 h-6 text-white/60"></i>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-sentiment-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative scroll-reveal">
                    <div class="absolute -top-4 -left-4 w-full h-full border-2 border-sentiment-gold/30 rounded-2xl"></div>
                    <img src="https://images.unsplash.com/photo-1606811841689-23dfddce3e95?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Dr. Ulysses Ellese" 
                         class="relative rounded-2xl shadow-2xl w-full object-cover h-[600px]">
                    <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-xl">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 gold-gradient-bg rounded-full flex items-center justify-center">
                                <i data-lucide="award" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <p class="font-playfair font-bold text-sentiment-charcoal text-lg">Dr. Ulysses Ellese</p>
                                <p class="text-sentiment-gold text-sm">Owner & Lead Dentist</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="scroll-reveal">
                    <span class="text-sentiment-gold font-semibold text-sm uppercase tracking-[0.2em] mb-4 block">About Our Clinic</span>
                    <h2 class="font-playfair text-4xl lg:text-5xl font-bold text-sentiment-charcoal mb-6 leading-tight">
                        Modern Dentistry with <br>a Personal Touch
                    </h2>
                    <p class="text-sentiment-medium-gray mb-6 leading-relaxed">
                        SENTIMENTS Dental Clinic, established in March 2025 and located at 717 Lakandula St, Mabalacat City, 
                        Pampanga, represents the future of dental care in the region. Owned and operated by Dr. Ulysses Ellese 
                        Angeles Feliciano, our clinic combines cutting-edge technology with compassionate, personalized care.
                    </p>
                    <p class="text-sentiment-medium-gray mb-8 leading-relaxed">
                        We serve 10-15 patients on weekends and 15-20 on weekdays, ensuring each visit receives our full attention. 
                        Our transition to the DENTISYS digital management system means your records are secure, accessible, and 
                        always up-to-date.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-sentiment-gold flex-shrink-0 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-sentiment-charcoal mb-1">State-of-the-Art Equipment</h4>
                                <p class="text-sm text-sentiment-medium-gray">Latest dental technology for precise treatment</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-sentiment-gold flex-shrink-0 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-sentiment-charcoal mb-1">Sterilization Protocol</h4>
                                <p class="text-sm text-sentiment-medium-gray">Hospital-grade infection control</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-sentiment-gold flex-shrink-0 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-sentiment-charcoal mb-1">Comfortable Environment</h4>
                                <p class="text-sm text-sentiment-medium-gray">Relaxing atmosphere for anxious patients</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="check-circle" class="w-5 h-5 text-sentiment-gold flex-shrink-0 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-sentiment-charcoal mb-1">Digital Records</h4>
                                <p class="text-sm text-sentiment-medium-gray">Secure, paperless patient management</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 scroll-reveal">
                <span class="text-sentiment-gold font-semibold text-sm uppercase tracking-[0.2em] mb-4 block">Our Services</span>
                <h2 class="font-playfair text-4xl lg:text-5xl font-bold text-sentiment-charcoal mb-4">Comprehensive Dental Solutions</h2>
                <p class="text-sentiment-medium-gray font-light">From routine check-ups to advanced cosmetic procedures, we offer a full spectrum of dental services tailored to your needs.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Preventive Dentistry -->
                <div class="service-card bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="service-icon w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-sentiment-gold mb-6 shadow-md transition-all duration-300">
                        <i data-lucide="shield" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-sentiment-charcoal mb-3">Preventive Dentistry</h3>
                    <ul class="text-sentiment-medium-gray text-sm space-y-2 mb-4">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Dental Cleanings & Prophylaxis</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Oral Examinations</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Fluoride Treatment</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Dental Sealants</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Oral Cancer Screening</li>
                    </ul>
                    <a href="#booking" class="text-sentiment-gold font-semibold text-sm uppercase tracking-wider hover:text-sentiment-gold-dark transition-colors">Learn More →</a>
                </div>

                <!-- Cosmetic Dentistry -->
                <div class="service-card bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="service-icon w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-sentiment-gold mb-6 shadow-md transition-all duration-300">
                        <i data-lucide="sparkles" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-sentiment-charcoal mb-3">Cosmetic Dentistry</h3>
                    <ul class="text-sentiment-medium-gray text-sm space-y-2 mb-4">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Teeth Whitening (Bleaching)</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Porcelain Veneers</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Dental Bonding</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Smile Makeover</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Gum Contouring</li>
                    </ul>
                    <a href="#booking" class="text-sentiment-gold font-semibold text-sm uppercase tracking-wider hover:text-sentiment-gold-dark transition-colors">Learn More →</a>
                </div>

                <!-- Restorative Dentistry -->
                <div class="service-card bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="service-icon w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-sentiment-gold mb-6 shadow-md transition-all duration-300">
                        <i data-lucide="refresh-cw" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-sentiment-charcoal mb-3">Restorative Dentistry</h3>
                    <ul class="text-sentiment-medium-gray text-sm space-y-2 mb-4">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Dental Fillings (Composite)</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Dental Crowns (Caps)</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Dental Bridges</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Inlays & Onlays</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Full Mouth Restoration</li>
                    </ul>
                    <a href="#booking" class="text-sentiment-gold font-semibold text-sm uppercase tracking-wider hover:text-sentiment-gold-dark transition-colors">Learn More →</a>
                </div>

                <!-- Dental Implants -->
                <div class="service-card bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="service-icon w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-sentiment-gold mb-6 shadow-md transition-all duration-300">
                        <i data-lucide="circle-dot" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-sentiment-charcoal mb-3">Dental Implants</h3>
                    <ul class="text-sentiment-medium-gray text-sm space-y-2 mb-4">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Single Tooth Implant</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Multiple Teeth Implants</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> All-on-4 Implants</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Implant-Supported Dentures</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Bone Grafting</li>
                    </ul>
                    <a href="#booking" class="text-sentiment-gold font-semibold text-sm uppercase tracking-wider hover:text-sentiment-gold-dark transition-colors">Learn More →</a>
                </div>

                <!-- Orthodontics -->
                <div class="service-card bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="service-icon w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-sentiment-gold mb-6 shadow-md transition-all duration-300">
                        <i data-lucide="align-center-horizontal" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-sentiment-charcoal mb-3">Orthodontics</h3>
                    <ul class="text-sentiment-medium-gray text-sm space-y-2 mb-4">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Traditional Metal Braces</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Ceramic Braces</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Clear Aligners (Invisalign)</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Retainers</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Bite Correction</li>
                    </ul>
                    <a href="#booking" class="text-sentiment-gold font-semibold text-sm uppercase tracking-wider hover:text-sentiment-gold-dark transition-colors">Learn More →</a>
                </div>

                <!-- Oral Surgery -->
                <div class="service-card bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="service-icon w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-sentiment-gold mb-6 shadow-md transition-all duration-300">
                        <i data-lucide="scissors" class="w-8 h-8"></i>
                    </div>
                    <h3 class="font-playfair text-xl font-bold text-sentiment-charcoal mb-3">Oral Surgery</h3>
                    <ul class="text-sentiment-medium-gray text-sm space-y-2 mb-4">
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Wisdom Teeth Removal</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Tooth Extraction</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Root Canal Therapy</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Apicoectomy</li>
                        <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-sentiment-gold"></i> Jaw Surgery</li>
                    </ul>
                    <a href="#booking" class="text-sentiment-gold font-semibold text-sm uppercase tracking-wider hover:text-sentiment-gold-dark transition-colors">Learn More →</a>
                </div>
            </div>

            <!-- Additional Services Row -->
            <div class="mt-12 grid md:grid-cols-3 gap-8">
                <div class="service-card bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm scroll-reveal">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-sentiment-cream rounded-xl flex items-center justify-center text-sentiment-gold">
                            <i data-lucide="baby" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-playfair font-bold text-lg text-sentiment-charcoal">Pediatric Dentistry</h4>
                            <p class="text-sm text-sentiment-medium-gray">Gentle care for children</p>
                        </div>
                    </div>
                </div>
                <div class="service-card bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm scroll-reveal">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-sentiment-cream rounded-xl flex items-center justify-center text-sentiment-gold">
                            <i data-lucide="moon" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-playfair font-bold text-lg text-sentiment-charcoal">Sedation Dentistry</h4>
                            <p class="text-sm text-sentiment-medium-gray">Anxiety-free procedures</p>
                        </div>
                    </div>
                </div>
                <div class="service-card bg-white p-6 rounded-2xl border border-sentiment-gold/10 shadow-sm scroll-reveal">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-sentiment-cream rounded-xl flex items-center justify-center text-sentiment-gold">
                            <i data-lucide="scan" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-playfair font-bold text-lg text-sentiment-charcoal">Digital X-Rays</h4>
                            <p class="text-sm text-sentiment-medium-gray">Low-radiation imaging</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-24 bg-sentiment-charcoal text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 scroll-reveal">
                <span class="text-sentiment-gold font-semibold text-sm uppercase tracking-[0.2em] mb-4 block">Our Clinic</span>
                <h2 class="font-playfair text-4xl lg:text-5xl font-bold text-white mb-4">Take a Look Inside</h2>
                <p class="text-white/70 font-light">Experience the warm, modern environment of SENTIMENTS Dental Clinic designed for your comfort.</p>
            </div>

            <!-- Gallery Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="gallery-item rounded-xl aspect-square scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1629909615184-74f495363b67?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Reception Area" 
                         class="w-full h-full object-cover rounded-xl">
                    <div class="gallery-overlay absolute inset-0 rounded-xl flex items-end p-4">
                        <span class="text-white font-semibold">Reception Area</span>
                    </div>
                </div>
                <div class="gallery-item rounded-xl aspect-square scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1598256989800-fe5f95da9787?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Treatment Room" 
                         class="w-full h-full object-cover rounded-xl">
                    <div class="gallery-overlay absolute inset-0 rounded-xl flex items-end p-4">
                        <span class="text-white font-semibold">Treatment Room</span>
                    </div>
                </div>
                <div class="gallery-item rounded-xl aspect-square scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1606811971618-4486d14f3f99?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Dental Equipment" 
                         class="w-full h-full object-cover rounded-xl">
                    <div class="gallery-overlay absolute inset-0 rounded-xl flex items-end p-4">
                        <span class="text-white font-semibold">Modern Equipment</span>
                    </div>
                </div>
                <div class="gallery-item rounded-xl aspect-square scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Consultation Room" 
                         class="w-full h-full object-cover rounded-xl">
                    <div class="gallery-overlay absolute inset-0 rounded-xl flex items-end p-4">
                        <span class="text-white font-semibold">Consultation Room</span>
                    </div>
                </div>
                <div class="gallery-item rounded-xl aspect-square scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1606811841689-23dfddce3e95?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Sterilization Area" 
                         class="w-full h-full object-cover rounded-xl">
                    <div class="gallery-overlay absolute inset-0 rounded-xl flex items-end p-4">
                        <span class="text-white font-semibold">Sterilization Area</span>
                    </div>
                </div>
                <div class="gallery-item rounded-xl aspect-square scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Waiting Lounge" 
                         class="w-full h-full object-cover rounded-xl">
                    <div class="gallery-overlay absolute inset-0 rounded-xl flex items-end p-4">
                        <span class="text-white font-semibold">Waiting Lounge</span>
                    </div>
                </div>
                <div class="gallery-item rounded-xl aspect-square scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Digital X-Ray" 
                         class="w-full h-full object-cover rounded-xl">
                    <div class="gallery-overlay absolute inset-0 rounded-xl flex items-end p-4">
                        <span class="text-white font-semibold">Digital X-Ray Room</span>
                    </div>
                </div>
                <div class="gallery-item rounded-xl aspect-square scroll-reveal">
                    <img src="https://images.unsplash.com/photo-1609840114035-3c981b782dfe?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Dental Tools" 
                         class="w-full h-full object-cover rounded-xl">
                    <div class="gallery-overlay absolute inset-0 rounded-xl flex items-end p-4">
                        <span class="text-white font-semibold">Dental Instruments</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Section -->
    <section id="booking" class="py-24 bg-sentiment-cream relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-sentiment-gold/5 rounded-full mix-blend-multiply filter blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-sentiment-charcoal/5 rounded-full mix-blend-multiply filter blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Booking Info -->
                <div class="scroll-reveal">
                    <span class="text-sentiment-gold font-semibold text-sm uppercase tracking-[0.2em] mb-4 block">Book Appointment</span>
                    <h2 class="font-playfair text-4xl lg:text-5xl font-bold text-sentiment-charcoal mb-6 leading-tight">
                        Schedule Your Visit Today
                    </h2>
                    <p class="text-sentiment-medium-gray mb-8 leading-relaxed">
                        Ready to experience exceptional dental care? Book your appointment with Dr. Ulysses Ellese and our team. 
                        We recommend booking at least 2 days in advance for your preferred time slot.
                    </p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 gold-gradient-bg rounded-xl flex items-center justify-center flex-shrink-0">
                                <i data-lucide="clock" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-playfair font-bold text-lg text-sentiment-charcoal mb-1">Clinic Hours</h4>
                                <p class="text-sentiment-medium-gray text-sm">Monday - Saturday: 9:00 AM - 6:00 PM</p>
                                <p class="text-sentiment-medium-gray text-sm">Sunday: By Appointment Only</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-sentiment-charcoal rounded-xl flex items-center justify-center flex-shrink-0">
                                <i data-lucide="map-pin" class="w-6 h-6 text-sentiment-gold"></i>
                            </div>
                            <div>
                                <h4 class="font-playfair font-bold text-lg text-sentiment-charcoal mb-1">Location</h4>
                                <p class="text-sentiment-medium-gray text-sm">717 Lakandula Street</p>
                                <p class="text-sentiment-medium-gray text-sm">Mabalacat City, Pampanga 2010</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 gold-gradient-bg rounded-xl flex items-center justify-center flex-shrink-0">
                                <i data-lucide="phone" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-playfair font-bold text-lg text-sentiment-charcoal mb-1">Contact</h4>
                                <p class="text-sentiment-medium-gray text-sm">+63 915 352 1006</p>
                                <p class="text-sentiment-medium-gray text-sm">dr.ulysses@sentimentsdental.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Form -->
                <div class="bg-white p-8 rounded-3xl shadow-xl border border-sentiment-gold/10 scroll-reveal">
                    <h3 class="font-playfair text-2xl font-bold text-sentiment-charcoal mb-6">Request Appointment</h3>
                    <form class="space-y-5" id="bookingForm">
                        <div class="grid md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-sentiment-charcoal uppercase tracking-wider mb-2">First Name</label>
                                <input type="text" class="booking-input w-full px-4 py-3 rounded-xl border border-sentiment-light-gray bg-sentiment-cream text-sentiment-charcoal focus:outline-none" placeholder="Juan" required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-sentiment-charcoal uppercase tracking-wider mb-2">Last Name</label>
                                <input type="text" class="booking-input w-full px-4 py-3 rounded-xl border border-sentiment-light-gray bg-sentiment-cream text-sentiment-charcoal focus:outline-none" placeholder="Dela Cruz" required>
                            </div>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-sentiment-charcoal uppercase tracking-wider mb-2">Email</label>
                                <input type="email" class="booking-input w-full px-4 py-3 rounded-xl border border-sentiment-light-gray bg-sentiment-cream text-sentiment-charcoal focus:outline-none" placeholder="juan@email.com" required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-sentiment-charcoal uppercase tracking-wider mb-2">Phone</label>
                                <input type="tel" class="booking-input w-full px-4 py-3 rounded-xl border border-sentiment-light-gray bg-sentiment-cream text-sentiment-charcoal focus:outline-none" placeholder="+63 915 352 1006" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-sentiment-charcoal uppercase tracking-wider mb-2">Select Service</label>
                            <select class="booking-input w-full px-4 py-3 rounded-xl border border-sentiment-light-gray bg-sentiment-cream text-sentiment-charcoal focus:outline-none" required>
                                <option value="">Choose a service...</option>
                                <option value="cleaning">Dental Cleaning & Prophylaxis</option>
                                <option value="whitening">Teeth Whitening</option>
                                <option value="fillings">Dental Fillings</option>
                                <option value="rootcanal">Root Canal Treatment</option>
                                <option value="extraction">Tooth Extraction</option>
                                <option value="implant">Dental Implant Consultation</option>
                                <option value="braces">Braces Consultation</option>
                                <option value="veneers">Porcelain Veneers</option>
                                <option value="checkup">General Check-up</option>
                                <option value="other">Other (Specify in Notes)</option>
                            </select>
                        </div>

                        <div class="grid md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-sentiment-charcoal uppercase tracking-wider mb-2">Preferred Date</label>
                                <input type="date" class="booking-input w-full px-4 py-3 rounded-xl border border-sentiment-light-gray bg-sentiment-cream text-sentiment-charcoal focus:outline-none" required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-sentiment-charcoal uppercase tracking-wider mb-2">Preferred Time</label>
                                <select class="booking-input w-full px-4 py-3 rounded-xl border border-sentiment-light-gray bg-sentiment-cream text-sentiment-charcoal focus:outline-none" required>
                                    <option value="">Select time...</option>
                                    <option value="09:00">9:00 AM</option>
                                    <option value="10:00">10:00 AM</option>
                                    <option value="11:00">11:00 AM</option>
                                    <option value="13:00">1:00 PM</option>
                                    <option value="14:00">2:00 PM</option>
                                    <option value="15:00">3:00 PM</option>
                                    <option value="16:00">4:00 PM</option>
                                    <option value="17:00">5:00 PM</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-sentiment-charcoal uppercase tracking-wider mb-2">Additional Notes</label>
                            <textarea rows="3" class="booking-input w-full px-4 py-3 rounded-xl border border-sentiment-light-gray bg-sentiment-cream text-sentiment-charcoal focus:outline-none resize-none" placeholder="Any specific concerns or requests..."></textarea>
                        </div>

                        <button type="submit" class="w-full gold-gradient-bg text-white py-4 rounded-xl font-semibold hover:shadow-lg hover:scale-[1.02] transition-all duration-300 uppercase tracking-wider text-sm flex items-center justify-center gap-2">
                            <span>Confirm Booking</span>
                            <i data-lucide="calendar-check" class="w-5 h-5"></i>
                        </button>
                        
                        <p class="text-xs text-sentiment-medium-gray text-center">
                            We'll confirm your appointment within 24 hours via email or SMS.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 scroll-reveal">
                <span class="text-sentiment-gold font-semibold text-sm uppercase tracking-[0.2em] mb-4 block">Testimonials</span>
                <h2 class="font-playfair text-4xl lg:text-5xl font-bold text-sentiment-charcoal mb-4">What Our Patients Say</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="flex gap-1 mb-4">
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                    </div>
                    <p class="text-sentiment-medium-gray mb-6 italic">"Dr. Ellese made my root canal treatment completely painless. The clinic is modern, clean, and the staff is incredibly professional. Highly recommended!"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-sentiment-charcoal rounded-full flex items-center justify-center text-white font-bold">MR</div>
                        <div>
                            <p class="font-semibold text-sentiment-charcoal">Maria Rodriguez</p>
                            <p class="text-xs text-sentiment-gold">Root Canal Patient</p>
                        </div>
                    </div>
                </div>

                <div class="bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="flex gap-1 mb-4">
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                    </div>
                    <p class="text-sentiment-medium-gray mb-6 italic">"Finally got my braces done here after years of hesitation. The team explained everything clearly and the payment plans were very flexible."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 gold-gradient-bg rounded-full flex items-center justify-center text-white font-bold">JS</div>
                        <div>
                            <p class="font-semibold text-sentiment-charcoal">John Santos</p>
                            <p class="text-xs text-sentiment-gold">Orthodontics Patient</p>
                        </div>
                    </div>
                </div>

                <div class="bg-sentiment-cream p-8 rounded-2xl border border-sentiment-gold/10 scroll-reveal">
                    <div class="flex gap-1 mb-4">
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                        <i data-lucide="star" class="w-5 h-5 text-sentiment-gold fill-sentiment-gold"></i>
                    </div>
                    <p class="text-sentiment-medium-gray mb-6 italic">"My kids actually look forward to dental visits now! The pediatric care here is exceptional. Thank you for being so patient with them."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-sentiment-charcoal rounded-full flex items-center justify-center text-white font-bold">LC</div>
                        <div>
                            <p class="font-semibold text-sentiment-charcoal">Lisa Cruz</p>
                            <p class="text-xs text-sentiment-gold">Pediatric Patient Parent</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 bg-sentiment-charcoal text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23D4AF37%22%20fill-opacity%3D%220.05%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-30"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16">
                <div class="scroll-reveal">
                    <span class="text-sentiment-gold font-semibold text-sm uppercase tracking-[0.2em] mb-4 block">Get In Touch</span>
                    <h2 class="font-playfair text-4xl lg:text-5xl font-bold text-white mb-6">Visit SENTIMENTS Dental Clinic</h2>
                    <p class="text-white/70 mb-8 font-light">Experience the difference of personalized, modern dental care. We're here to help you achieve the smile you deserve.</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center border border-sentiment-gold/30">
                                <i data-lucide="map-pin" class="w-5 h-5 text-sentiment-gold"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold">Address</p>
                                <p class="text-white/60 text-sm">717 Lakandula St, Mabalacat City, Pampanga</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center border border-sentiment-gold/30">
                                <i data-lucide="phone" class="w-5 h-5 text-sentiment-gold"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold">Phone</p>
                                <p class="text-white/60 text-sm">+63 915 352 1006</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center border border-sentiment-gold/30">
                                <i data-lucide="mail" class="w-5 h-5 text-sentiment-gold"></i>
                            </div>
                            <div>
                                <p class="text-white font-semibold">Email</p>
                                <p class="text-white/60 text-sm">dr.ulysses@sentimentsdental.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-sentiment-gold transition-colors">
                            <i data-lucide="facebook" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-sentiment-gold transition-colors">
                            <i data-lucide="instagram" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-sentiment-gold transition-colors">
                            <i data-lucide="twitter" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>

                <div class="h-[400px] rounded-2xl overflow-hidden border border-sentiment-gold/20 scroll-reveal">
                    <iframe
                    src="https://www.google.com/maps?q=Sentiments+Dental+Clinic+-+Lakandula&output=embed"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-sentiment-charcoal border-t border-sentiment-gold/20 pt-12 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 gold-gradient-bg rounded-lg flex items-center justify-center">
                            <i data-lucide="tooth" class="w-6 h-6 text-white"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-playfair font-bold text-xl text-white">SENTIMENTS</span>
                            <span class="text-[10px] uppercase tracking-[0.3em] text-sentiment-gold">Dental Clinic</span>
                        </div>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
                        Providing exceptional dental care to Mabalacat City and surrounding areas. 
                        Your smile is our passion.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Quick Links</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#home" class="hover:text-sentiment-gold transition-colors">Home</a></li>
                        <li><a href="#about" class="hover:text-sentiment-gold transition-colors">About Us</a></li>
                        <li><a href="#services" class="hover:text-sentiment-gold transition-colors">Services</a></li>
                        <li><a href="#gallery" class="hover:text-sentiment-gold transition-colors">Gallery</a></li>
                        <li><a href="#booking" class="hover:text-sentiment-gold transition-colors">Book Now</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Services</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-sentiment-gold transition-colors">General Dentistry</a></li>
                        <li><a href="#" class="hover:text-sentiment-gold transition-colors">Cosmetic Dentistry</a></li>
                        <li><a href="#" class="hover:text-sentiment-gold transition-colors">Dental Implants</a></li>
                        <li><a href="#" class="hover:text-sentiment-gold transition-colors">Orthodontics</a></li>
                        <li><a href="#" class="hover:text-sentiment-gold transition-colors">Oral Surgery</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs text-slate-500">© 2025 SENTIMENTS Dental Clinic. All rights reserved.</p>
                <p class="text-xs text-slate-500">Owned by Dr. Ulysses Ellese Angeles Feliciano</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Scroll Reveal Animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach((el) => observer.observe(el));

        // Form Submission
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your booking request! We will confirm your appointment within 24 hours.');
            this.reset();
        });

        // Set minimum date to today
        const dateInput = document.querySelector('input[type="date"]');
        if (dateInput) {
            dateInput.min = new Date().toISOString().split('T')[0];
        }
    </script>
</body>
</html>