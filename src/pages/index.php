<?php 
$page_title = "Beranda - AgroTech Farm";
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<section id="home" class="bg-linear-to-r from-green-50 to-emerald-100 py-16 md:py-24">
    <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mb-10 md:mb-0">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">Masa Depan Pertanian Berbasis <span class="text-green-600">Teknologi</span></h1>
            <p class="text-lg text-gray-600 mb-8"><?php echo $company_description; ?></p>
            <div class="flex space-x-4">
                <a href="./contact.php" class="btn-primary">Mulai Sekarang</a>
                <a href="./about.php" class="btn-secondary">Pelajari Lebih</a>
            </div>
        </div>
        <div class="md:w-1/2 flex justify-center">
            <div class="relative">
                <div class="bg-green-500 rounded-xl w-80 h-80 md:w-96 md:h-96 flex items-center justify-center shadow-xl">
                    <i class="fas fa-seedling text-white text-8xl"></i>
                </div>
                <div class="absolute -bottom-6 -right-6 bg-white p-4 rounded-lg shadow-lg">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-full mr-3">
                            <i class="fas fa-chart-line text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Peningkatan Hasil</p>
                            <p class="font-bold text-green-700">+45%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center card-hover">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Ramah Lingkungan</h3>
                <p class="text-gray-600">Teknologi kami mendukung praktik pertanian berkelanjutan dan ramah lingkungan.</p>
            </div>
            
            <div class="text-center card-hover">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Efisien</h3>
                <p class="text-gray-600">Optimalkan sumber daya dan tingkatkan produktivitas dengan solusi kami.</p>
            </div>
            
            <div class="text-center card-hover">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Terpercaya</h3>
                <p class="text-gray-600">Dipercaya oleh ratusan petani dan perusahaan agribisnis di Indonesia.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-green-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="counter">500+</div>
                <div class="counter-label">Petani Bergabung</div>
            </div>
            <div>
                <div class="counter">45%</div>
                <div class="counter-label">Peningkatan Hasil</div>
            </div>
            <div>
                <div class="counter">12</div>
                <div class="counter-label">Provinsi</div>
            </div>
            <div>
                <div class="counter">98%</div>
                <div class="counter-label">Kepuasan Klien</div>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>