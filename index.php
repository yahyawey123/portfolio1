<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yahya Store Portfolio</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* Custom styles tambahan untuk memastikan semuanya rapi */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
        
        body {
            overflow-x: hidden;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        
        /* Fix untuk navbar sticky */
        nav {
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        /* Fix untuk section padding karena navbar fixed */
        section {
            scroll-margin-top: 80px;
        }
        
        /* Fix untuk mobile menu */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            padding: 0;
        }
        
        #mobile-menu.show {
            max-height: 300px;
            opacity: 1;
            padding: 1rem 0;
        }
        
        /* Custom button hover */
        .hover-scale {
            transition: transform 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.05);
        }
        
        /* Custom card styles */
        .project-card {
            transition: all 0.3s ease;
        }
        
        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        /* Form input focus */
        input:focus, textarea:focus {
            outline: none;
            border-color: #fbbf24 !important;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

<?php
// Koneksi ke database
require_once 'includes/koneksi.php';

// Ambil data projects dari database
$projects = [];
$query = "SELECT * FROM projects ORDER BY created_at DESC";
$result = $conn->query($query);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $projects[] = $row;
    }
}
?>

<!-- ===== STICKY NAVBAR ===== -->
<nav class="bg-black text-white fixed w-full top-0 z-50 transition-all duration-300">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="#home" class="text-2xl font-bold text-yellow-500 hover:text-yellow-400 transition">
                Portfolio.
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="hover:text-yellow-500 transition">Beranda</a>
                <a href="#about" class="hover:text-yellow-500 transition">Tentang Saya</a>
                <a href="#skills" class="hover:text-yellow-500 transition">Keahlian</a>
                <a href="#projects" class="hover:text-yellow-500 transition">Link GB</a>
                <a href="#contact" class="hover:text-yellow-500 transition">Kontak</a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="menu-btn" class="md:hidden text-2xl focus:outline-none">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden bg-black">
            <div class="flex flex-col space-y-3 pb-4">
                <a href="#home" class="hover:text-yellow-500 transition py-2">Beranda</a>
                <a href="#about" class="hover:text-yellow-500 transition py-2">Tentang Saya</a>
                <a href="#skills" class="hover:text-yellow-500 transition py-2">Keahlian</a>
                <a href="#projects" class="hover:text-yellow-500 transition py-2">Link GB</a>
                <a href="#contact" class="hover:text-yellow-500 transition py-2">Kontak</a>
            </div>
        </div>
    </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<section id="home" class="pt-24 md:pt-32 min-h-screen flex items-center bg-gradient-to-r from-black via-gray-900 to-black text-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <!-- Left Content -->
            <div class="lg:w-1/2 text-center lg:text-left" data-aos="fade-right" data-aos-duration="1000">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-4">
                    Hi, Saya <span class="text-yellow-500 typed-text" data-words='["YAHYA STORE", "KANG STOK", "ADMIN JB"]'>YAHYA STORE</span>
                </h1>
                <p class="text-xl sm:text-2xl mb-4 text-gray-300">
                    Perintis Admin JB Yang Ingin Menjadi Terkenal.
                </p>
                <p class="text-gray-400 mb-8 max-w-lg mx-auto lg:mx-0">
                    Merintis Untuk Menjadi Admin JB Yang Jujur, Amanah, Dan Bertanggung Jawab.
                </p>
                
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#contact" 
                       class="bg-yellow-500 text-black px-8 py-3 rounded-lg font-semibold hover:bg-yellow-400 transition transform hover:scale-105 text-center">
                        <i class="fas fa-paper-plane mr-2"></i>Masukan
                    </a>
                    <a href="#" 
                       class="border-2 border-yellow-500 text-yellow-500 px-8 py-3 rounded-lg font-semibold hover:bg-yellow-500 hover:text-black transition transform hover:scale-105 text-center">
                        <i class="fas fa-download mr-2"></i>Link GB
                    </a>
                </div>
            </div>
            
            <!-- Right Content - Profile Image -->
            <div class="lg:w-1/2" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                <div class="relative">
                    <div class="w-64 h-64 sm:w-80 sm:h-80 lg:w-96 lg:h-96 mx-auto rounded-full overflow-hidden border-4 border-yellow-500 shadow-2xl">
                        <img src="assets/images/yahya-store.jpg" 
                             alt="Profile" 
                             class="w-full h-full object-cover"
                             onerror="this.src='https://via.placeholder.com/400x400?text=Profile'">
                    </div>
                    <div class="absolute -bottom-4 -right-4 bg-yellow-500 text-black p-4 rounded-full animate-pulse">
                        <i class="fas fa-code text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== ABOUT SECTION ===== -->
<section id="about" class="py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Title -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">
                Tentang <span class="text-yellow-500">Saya</span>
            </h2>
            <div class="w-24 h-1 bg-yellow-500 mx-auto"></div>
        </div>
        
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <!-- About Image -->
            <div class="lg:w-1/2" data-aos="fade-right">
                <img src="https://via.placeholder.com/600x400" 
                     alt="About me" 
                     class="rounded-lg shadow-xl w-full"
                     onerror="this.src='https://via.placeholder.com/600x400?text=About+Me'">
            </div>
            
            <!-- About Text -->
            <div class="lg:w-1/2" data-aos="fade-left">
                <h3 class="text-2xl font-bold mb-4">Passionate Developer with 5+ Years Experience</h3>
                <p class="text-gray-600 mb-4">
                    I'm a full-stack developer specializing in building exceptional digital experiences. 
                    Currently, I'm focused on building responsive web applications with modern technologies.
                </p>
                <p class="text-gray-600 mb-6">
                    I believe in writing clean, maintainable code and creating intuitive user interfaces 
                    that solve real-world problems.
                </p>
                
                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-yellow-500"></i>
                        <span>50+ Projects</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-yellow-500"></i>
                        <span>5+ Years Exp</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-yellow-500"></i>
                        <span>30+ Clients</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-yellow-500"></i>
                        <span>24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== SKILLS SECTION ===== -->
<section id="skills" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Title -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">
                My <span class="text-yellow-500">Skills</span>
            </h2>
            <div class="w-24 h-1 bg-yellow-500 mx-auto"></div>
        </div>
        
        <!-- Skills Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Skill 1 -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition skill-card" data-aos="fade-up">
                <div class="text-yellow-500 text-4xl mb-4">
                    <i class="fab fa-html5"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">HTML5 & CSS3</h3>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                    <div class="bg-yellow-500 h-2.5 rounded-full skill-bar" style="width: 95%" data-width="95%"></div>
                </div>
                <p class="text-gray-600">Expert in semantic HTML and modern CSS3 with Flexbox/Grid</p>
            </div>
            
            <!-- Skill 2 -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition skill-card" data-aos="fade-up" data-aos-delay="100">
                <div class="text-yellow-500 text-4xl mb-4">
                    <i class="fab fa-js"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">JavaScript</h3>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                    <div class="bg-yellow-500 h-2.5 rounded-full skill-bar" style="width: 90%" data-width="90%"></div>
                </div>
                <p class="text-gray-600">Modern ES6+, DOM manipulation, and asynchronous programming</p>
            </div>
            
            <!-- Skill 3 -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition skill-card" data-aos="fade-up" data-aos-delay="200">
                <div class="text-yellow-500 text-4xl mb-4">
                    <i class="fab fa-php"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">PHP</h3>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                    <div class="bg-yellow-500 h-2.5 rounded-full skill-bar" style="width: 85%" data-width="85%"></div>
                </div>
                <p class="text-gray-600">Native PHP with MySQL, prepared statements, and MVC pattern</p>
            </div>
            
            <!-- Skill 4 -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition skill-card" data-aos="fade-up">
                <div class="text-yellow-500 text-4xl mb-4">
                    <i class="fas fa-database"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">MySQL</h3>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                    <div class="bg-yellow-500 h-2.5 rounded-full skill-bar" style="width: 85%" data-width="85%"></div>
                </div>
                <p class="text-gray-600">Database design, optimization, and complex queries</p>
            </div>
            
            <!-- Skill 5 -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition skill-card" data-aos="fade-up" data-aos-delay="100">
                <div class="text-yellow-500 text-4xl mb-4">
                    <i class="fab fa-react"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">React</h3>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                    <div class="bg-yellow-500 h-2.5 rounded-full skill-bar" style="width: 80%" data-width="80%"></div>
                </div>
                <p class="text-gray-600">Building interactive UIs with React and modern hooks</p>
            </div>
            
            <!-- Skill 6 -->
            <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition skill-card" data-aos="fade-up" data-aos-delay="200">
                <div class="text-yellow-500 text-4xl mb-4">
                    <i class="fas fa-paint-brush"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">UI/UX Design</h3>
                <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
                    <div class="bg-yellow-500 h-2.5 rounded-full skill-bar" style="width: 90%" data-width="90%"></div>
                </div>
                <p class="text-gray-600">Creating beautiful and intuitive user interfaces</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== PROJECTS SECTION ===== -->
<section id="projects" class="py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Title -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">
                My <span class="text-yellow-500">Projects</span>
            </h2>
            <div class="w-24 h-1 bg-yellow-500 mx-auto"></div>
        </div>
        
        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $index => $project): ?>
<div class="bg-gray-50 rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition project-card" 
     data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
    
    <!-- Gambar Project -->
    <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
         alt="<?php echo htmlspecialchars($project['title']); ?>" 
         class="w-full h-48 object-cover">
    
    <!-- Info Project -->
    <div class="p-6">
        <h3 class="text-xl font-bold mb-2"><?php echo htmlspecialchars($project['title']); ?></h3>
        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($project['description']); ?></p>
        
        <!-- TOMBOL VIEW PROJECT - PASTI JALAN -->
        <a href="https://www.google.com/search?q=<?php echo urlencode($project['title'] . ' project'); ?>" 
           target="_blank"
           class="inline-block bg-yellow-500 text-black px-4 py-2 rounded hover:bg-yellow-400 transition">
            <i class="fas fa-search mr-2"></i>View Project
        </a>
    </div>
</div>
<?php endforeach; ?>
            <?php else: ?>
                <!-- Default projects jika database kosong -->
                <div class="bg-gray-50 rounded-lg overflow-hidden shadow-lg" data-aos="fade-up">
                    <img src="https://via.placeholder.com/600x400" alt="Project 1" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">E-Commerce Website</h3>
                        <p class="text-gray-600 mb-4">Full-stack e-commerce platform with payment gateway</p>
                        <a href="#" class="inline-block bg-yellow-500 text-black px-4 py-2 rounded hover:bg-yellow-400 transition">
                            <i class="fas fa-eye mr-2"></i>View Project
                        </a>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg overflow-hidden shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <img src="https://via.placeholder.com/600x400" alt="Project 2" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Mobile App Design</h3>
                        <p class="text-gray-600 mb-4">UI/UX design for fitness tracking application</p>
                        <a href="#" class="inline-block bg-yellow-500 text-black px-4 py-2 rounded hover:bg-yellow-400 transition">
                            <i class="fas fa-eye mr-2"></i>View Project
                        </a>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg overflow-hidden shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://via.placeholder.com/600x400" alt="Project 3" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Task Management App</h3>
                        <p class="text-gray-600 mb-4">Web application for team task management</p>
                        <a href="#" class="inline-block bg-yellow-500 text-black px-4 py-2 rounded hover:bg-yellow-400 transition">
                            <i class="fas fa-eye mr-2"></i>View Project
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== CONTACT SECTION ===== -->
<section id="contact" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Title -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">
                Get In <span class="text-yellow-500">Touch</span>
            </h2>
            <div class="w-24 h-1 bg-yellow-500 mx-auto"></div>
        </div>
        
        <!-- NOTIFICATION MESSAGES -->
        <?php
        
        if (isset($_SESSION['success_message'])): ?>
            <div class="max-w-2xl mx-auto mb-6" data-aos="fade-up">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md" role="alert">
                    <div class="flex items-center">
                        <div class="py-1">
                            <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        </div>
                        <div>
                            <p class="font-bold">Success!</p>
                            <p><?php echo $_SESSION['success_message']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="max-w-2xl mx-auto mb-6" data-aos="fade-up">
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md" role="alert">
                    <div class="flex items-center">
                        <div class="py-1">
                            <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                        </div>
                        <div>
                            <p class="font-bold">Error!</p>
                            <p><?php echo $_SESSION['error_message']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
        
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Contact Info -->
            <div class="lg:w-1/2" data-aos="fade-right">
                <h3 class="text-2xl font-bold mb-6">Let's work together</h3>
                <p class="text-gray-600 mb-8">
                    Have a project in mind? I'd love to hear about it. Send me a message and 
                    I'll get back to you as soon as possible.
                </p>
                
                <div class="space-y-6">
                    <!-- Phone -->
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-phone text-black"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Phone</h4>
                            <p class="text-gray-600">+62 123 4567 890</p>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-envelope text-black"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Email</h4>
                            <p class="text-gray-600">john.doe@example.com</p>
                        </div>
                    </div>
                    
                    <!-- Location -->
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fas fa-map-marker-alt text-black"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Location</h4>
                            <p class="text-gray-600">Jakarta, Indonesia</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="lg:w-1/2" data-aos="fade-left">
                <form id="contactForm" method="POST" action="includes/koneksi.php" class="bg-white p-8 rounded-lg shadow-lg">
                    <!-- Name Field -->
                    <div class="mb-6">
                        <label for="name" class="block text-gray-700 font-bold mb-2">
                            <i class="fas fa-user mr-2 text-yellow-500"></i>Your Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 transition"
                               placeholder="John Doe"
                               minlength="2">
                    </div>
                    
                    <!-- Email Field -->
                    <div class="mb-6">
                        <label for="email" class="block text-gray-700 font-bold mb-2">
                            <i class="fas fa-envelope mr-2 text-yellow-500"></i>Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 transition"
                               placeholder="john@example.com">
                    </div>
                    
                    <!-- Message Field -->
                    <div class="mb-6">
                        <label for="message" class="block text-gray-700 font-bold mb-2">
                            <i class="fas fa-comment mr-2 text-yellow-500"></i>Your Message <span class="text-red-500">*</span>
                        </label>
                        <textarea id="message" 
                                  name="message" 
                                  required
                                  rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 transition resize-none"
                                  placeholder="Tell me about your project..."
                                  minlength="10"></textarea>
                        <p class="text-xs text-gray-500 mt-1">Minimum 10 characters</p>
                    </div>
                    
                    <!-- Hidden field untuk detect form submission -->
                    <input type="hidden" name="submit_message" value="1">
                    
                    <!-- Submit Button -->
                    <button type="submit" 
                            id="submitBtn"
                            class="w-full bg-yellow-500 text-black py-3 rounded-lg font-bold hover:bg-yellow-400 transition transform hover:scale-105 flex items-center justify-center gap-2">
                        <i class="fas fa-paper-plane"></i>
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="bg-black text-white py-8">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="text-center md:text-left mb-4 md:mb-0">
                <p>&copy; 2024 John Doe. All rights reserved.</p>
            </div>
            
            <!-- Social Links -->
            <div class="flex space-x-4">
                <a href="#" class="text-white hover:text-yellow-500 transition text-2xl">
                    <i class="fab fa-github"></i>
                </a>
                <a href="#" class="text-white hover:text-yellow-500 transition text-2xl">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="#" class="text-white hover:text-yellow-500 transition text-2xl">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="text-white hover:text-yellow-500 transition text-2xl">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="js/script.js"></script>

<script>
    // Fallback jika gambar profile tidak ada
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function() {
            this.src = 'https://via.placeholder.com/400x400?text=Image+Not+Found';
        });
    });
</script>

</body>
</html>