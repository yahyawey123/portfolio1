<?php
require_once 'includes/koneksi.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data project
$stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$project = $result->fetch_assoc();

// Jika project tidak ditemukan
if (!$project) {
    header('Location: index.php#projects');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($project['title']); ?> - Project Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-gray-50">
    
    <!-- Navbar -->
    <nav class="bg-black text-white fixed w-full z-50 top-0">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="index.php" class="text-2xl font-bold text-yellow-500">Portfolio.</a>
                <a href="index.php#projects" class="hover:text-yellow-500 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Projects
                </a>
            </div>
        </div>
    </nav>

    <!-- Project Detail -->
    <section class="pt-24 pb-20">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-xl overflow-hidden">
                
                <!-- Project Image -->
                <div class="relative h-96">
                    <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($project['title']); ?>"
                         class="w-full h-full object-cover">
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <h1 class="text-4xl font-bold text-white text-center px-4">
                            <?php echo htmlspecialchars($project['title']); ?>
                        </h1>
                    </div>
                </div>
                
                <!-- Project Info -->
                <div class="p-8">
                    <!-- Description -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold mb-4 text-yellow-500">About The Project</h2>
                        <p class="text-gray-700 leading-relaxed">
                            <?php echo nl2br(htmlspecialchars($project['description'])); ?>
                        </p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-4">
                        <?php if (!empty($project['link'])): ?>
                        <a href="<?php echo htmlspecialchars($project['link']); ?>" 
                           target="_blank"
                           rel="noopener noreferrer"
                           class="bg-yellow-500 text-black px-8 py-3 rounded-lg font-semibold hover:bg-yellow-400 transition inline-flex items-center">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            Visit Live Demo
                        </a>
                        <?php endif; ?>
                        
                        <a href="index.php#projects" 
                           class="border-2 border-yellow-500 text-yellow-500 px-8 py-3 rounded-lg font-semibold hover:bg-yellow-500 hover:text-black transition inline-flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Projects
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-black text-white py-8 mt-20">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2024 John Doe. All rights reserved.</p>
        </div>
    </footer>
    
</body>
</html>