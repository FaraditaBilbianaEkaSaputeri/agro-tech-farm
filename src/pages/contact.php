<?php 
$page_title = "Kontak - AgroTech Farm";
include '../includes/header.php'; 
?>

<!-- Contact Section -->
<section class="py-16 bg-green-700 text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h1 class="text-3xl font-bold mb-4">Hubungi Kami</h1>
            <p class="max-w-2xl mx-auto">Siap untuk mengubah pertanian Anda dengan teknologi? Hubungi tim kami sekarang.</p>
        </div>
        
        <div class="flex flex-col md:flex-row">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <h2 class="text-2xl font-bold mb-6">Informasi Kontak</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-green-600 p-3 rounded-full mr-4">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h4 class="font-bold">Alamat</h4>
                            <p><?php echo $company_address; ?></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-green-600 p-3 rounded-full mr-4">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h4 class="font-bold">Telepon</h4>
                            <p><?php echo $company_phone; ?></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-green-600 p-3 rounded-full mr-4">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h4 class="font-bold">Email</h4>
                            <p><?php echo $company_email; ?></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-green-600 p-3 rounded-full mr-4">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4 class="font-bold">Jam Operasional</h4>
                            <p><?php echo $business_hours; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8">
                    <h4 class="font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <?php foreach ($social_media as $platform => $link): ?>
                        <a href="<?php echo $link; ?>" class="bg-green-600 hover:bg-green-500 w-10 h-10 rounded-full flex items-center justify-center transition">
                            <i class="fab fa-<?php echo $platform; ?>"></i>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="md:w-1/2 md:pl-12">
                <h2 class="text-2xl font-bold mb-6">Kirim Pesan</h2>
                
                <form class="space-y-4" method="POST" action="process_contact.php">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-2">Nama Lengkap</label>
                            <input type="text" name="name" class="w-full px-4 py-3 rounded-lg bg-green-600 border border-green-500 text-white placeholder-green-200 focus:outline-none focus:ring-2 focus:ring-green-300" placeholder="Nama Anda" required>
                        </div>
                        <div>
                            <label class="block mb-2">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-3 rounded-lg bg-green-600 border border-green-500 text-white placeholder-green-200 focus:outline-none focus:ring-2 focus:ring-green-300" placeholder="email@example.com" required>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block mb-2">Subjek</label>
                        <input type="text" name="subject" class="w-full px-4 py-3 rounded-lg bg-green-600 border border-green-500 text-white placeholder-green-200 focus:outline-none focus:ring-2 focus:ring-green-300" placeholder="Subjek pesan" required>
                    </div>
                    
                    <div>
                        <label class="block mb-2">Pesan</label>
                        <textarea name="message" rows="5" class="w-full px-4 py-3 rounded-lg bg-green-600 border border-green-500 text-white placeholder-green-200 focus:outline-none focus:ring-2 focus:ring-green-300" placeholder="Tulis pesan Anda di sini..." required></textarea>
                    </div>
                    
                    <button type="submit" class="bg-white text-green-700 hover:bg-green-50 px-6 py-3 rounded-lg font-medium transition">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="bg-white py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Lokasi Kami</h2>
        <div class="bg-gray-200 h-96 rounded-xl flex items-center justify-center">
            <div class="text-center">
                <i class="fas fa-map-marked-alt text-green-600 text-6xl mb-4"></i>
                <p class="text-gray-600">Peta lokasi akan ditampilkan di sini</p>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>