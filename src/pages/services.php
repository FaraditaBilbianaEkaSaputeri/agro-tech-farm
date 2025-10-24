<?php 
$page_title = "Layanan - AgroTech Farm";
include '../includes/header.php'; 

// Data layanan
$services = [
    [
        'icon' => 'fas fa-tint',
        'title' => 'Sistem Irigasi Otomatis',
        'description' => 'Sistem irigasi cerdas yang mengoptimalkan penggunaan air berdasarkan kondisi tanah dan cuaca.'
    ],
    [
        'icon' => 'fas fa-tablet-alt',
        'title' => 'Monitoring Tanaman',
        'description' => 'Pantau pertumbuhan tanaman dan kondisi lahan secara real-time melalui aplikasi mobile.'
    ],
    [
        'icon' => 'fas fa-robot',
        'title' => 'Robot Pertanian',
        'description' => 'Teknologi robotik untuk penanaman, pemeliharaan, dan panen dengan presisi tinggi.'
    ],
    [
        'icon' => 'fas fa-cloud',
        'title' => 'Analisis Data Pertanian',
        'description' => 'Analisis data komprehensif untuk prediksi hasil panen dan rekomendasi perawatan.'
    ],
    [
        'icon' => 'fas fa-sun',
        'title' => 'Energi Terbarukan',
        'description' => 'Solusi energi surya untuk operasional pertanian yang ramah lingkungan dan efisien biaya.'
    ],
    [
        'icon' => 'fas fa-shopping-cart',
        'title' => 'Pasar Digital',
        'description' => 'Platform digital untuk menghubungkan petani langsung dengan konsumen dan distributor.'
    ]
];
?>

<!-- Services Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">Layanan Kami</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">Kami menyediakan berbagai solusi teknologi untuk mendukung pertanian modern yang efisien dan berkelanjutan.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($services as $service): ?>
            <div class="bg-white p-8 rounded-xl shadow-md card-hover">
                <div class="feature-icon">
                    <i class="<?php echo $service['icon']; ?>"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-4"><?php echo $service['title']; ?></h3>
                <p class="text-gray-600 mb-6"><?php echo $service['description']; ?></p>
                <a href="contact.php" class="text-green-600 font-medium flex items-center">
                    Pelajari lebih lanjut
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>