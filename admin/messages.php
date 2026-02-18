<?php
// admin/messages.php
require_once '../includes/koneksi.php';

// Simple authentication (tambahkan sesuai kebutuhan)
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit();
// }

$messages = getMessages($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Messages</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">
    
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Contact Messages</h1>
        
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-yellow-500 text-black">
                    <tr>
                        <th class="px-6 py-3 text-left">ID</th>
                        <th class="px-6 py-3 text-left">Name</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Message</th>
                        <th class="px-6 py-3 text-left">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4"><?php echo $msg['id']; ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($msg['name']); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($msg['email']); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars(substr($msg['message'], 0, 50)) . '...'; ?></td>
                        <td class="px-6 py-4"><?php echo date('d M Y H:i', strtotime($msg['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
</body>
</html>