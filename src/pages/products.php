<?php 
$page_title = "Produk - AgroTech Farm";
include '../includes/header.php'; 

// Data produk
$products = [
    [
        'icon' => 'fas fa-water',
        'title' => 'Smart Irrigation System',
        'description' => 'Sistem irigasi otomatis dengan sensor kelembaban tanah.',
        'price' => 'Rp 4.500.000'
    ],
    [
        'icon' => 'fas fa-tablet-alt',
        'title' => 'Farm Monitoring App',
        'description' => 'Aplikasi monitoring tanaman dan kondisi lahan.',
        'price' => 'Rp 1.200.000/tahun'
    ],
    [
        'icon' => 'fas fa-robot',
        'title' => 'AgroBot Planter',
        'description' => 'Robot penanam benih dengan presisi tinggi.',
        'price' => 'Rp 25.000.000'
    ],
    [
        'icon' => 'fas fa-cloud-sun',
        'title' => 'Solar Farm Kit',
        'description' => 'Kit panel surya untuk kebutuhan energi pertanian.',
        'price' => 'Rp 8.500.000'
    ]
];
?>

<!-- Products Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">Produk Unggulan</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">Temukan produk-produk teknologi pertanian terbaru dari AgroTech Farm.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($products as $product): ?>
            <div class="bg-gray-50 rounded-xl overflow-hidden shadow-md card-hover">
                <div class="h-48 bg-green-200 flex items-center justify-center">
                    <i class="<?php echo $product['icon']; ?> text-green-600 text-6xl"></i>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo $product['title']; ?></h3>
                    <p class="text-gray-600 text-sm mb-4"><?php echo $product['description']; ?></p>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-bold"><?php echo $product['price']; ?></span>
                        <a href="contact.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition">Detail</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>