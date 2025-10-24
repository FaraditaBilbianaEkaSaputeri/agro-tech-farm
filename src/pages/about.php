<?php 
$page_title = "Tentang Kami - AgroTech Farm";
include '../includes/header.php'; 
?>

<!-- About Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">Tentang AgroTech Farm</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">Kami adalah perusahaan teknologi pertanian yang berfokus pada pengembangan solusi inovatif untuk meningkatkan produktivitas dan keberlanjutan sektor pertanian.</p>
        </div>
        
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="AgroTech Farm" class="rounded-xl shadow-lg responsive-img">
            </div>
            <div class="md:w-1/2 md:pl-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Mengubah Pertanian dengan Teknologi</h2>
                <p class="text-gray-600 mb-6">AgroTech Farm didirikan pada tahun 2020 dengan misi untuk merevolusi industri pertanian melalui penerapan teknologi terkini seperti IoT, AI, dan analitik data.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start">
                        <div class="feature-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-2">Pertanian Berkelanjutan</h4>
                            <p class="text-gray-600 text-sm">Mengoptimalkan penggunaan sumber daya untuk pertanian yang ramah lingkungan.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="feature-icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-2">Teknologi Terdepan</h4>
                            <p class="text-gray-600 text-sm">Memanfaatkan IoT, AI, dan data analytics untuk hasil yang optimal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision Mission Section -->
<section class="py-16 bg-green-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Visi Kami</h2>
                <p class="text-gray-600 mb-4">Menjadi pelopor dalam transformasi digital sektor pertanian Indonesia, menciptakan ekosistem pertanian yang berkelanjutan, efisien, dan menguntungkan bagi semua pihak.</p>
            </div>
            
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Misi Kami</h2>
                <ul class="text-gray-600 space-y-3">
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                        <span>Mengembangkan solusi teknologi inovatif untuk pertanian modern</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                        <span>Meningkatkan produktivitas dan kesejahteraan petani Indonesia</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                        <span>Mendorong praktik pertanian berkelanjutan dan ramah lingkungan</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>