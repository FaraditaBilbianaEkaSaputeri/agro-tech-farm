<?php
// Mulai session dan include config
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_title; ?></title>
    <script src="../js/script.js" defer></script>
    <script src="../js/animations.js" defer></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/output.css">
    
</head>
<body class="bg-gray-50">
    <!-- Header & Navigation -->
    <header class="sticky top-0 z-50 bg-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                <i class="fas fa-seedling text-green-600 text-2xl mr-2"></i>
                <span class="text-xl font-bold text-green-700"><?php echo $company_name; ?></span>
            </div>
            
            <nav class="hidden md:flex space-x-8">
                <a href="../pages/index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-green-700' : 'text-gray-600'; ?> font-medium hover:text-green-500 transition">Beranda</a>
                <a href="../pages/about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'text-green-700' : 'text-gray-600'; ?> font-medium hover:text-green-500 transition">Tentang Kami</a>
                <a href="../pages/services.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'text-green-700' : 'text-gray-600'; ?> font-medium hover:text-green-500 transition">Layanan</a>
                <a href="../pages/products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'text-green-700' : 'text-gray-600'; ?> font-medium hover:text-green-500 transition">Produk</a>
                <a href="../pages/contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-green-700' : 'text-gray-600'; ?> font-medium hover:text-green-500 transition">Kontak</a>
            </nav>
            
            <button class="md:hidden text-gray-600" id="mobileMenuButton">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden hidden bg-white shadow-lg" id="mobileMenu">
            <div class="container mx-auto px-4 py-4 flex flex-col space-y-4">
                <a href="../pages/index.php" class="text-gray-600 font-medium hover:text-green-500 transition py-2">Beranda</a>
                <a href="../pages/about.php" class="text-gray-600 font-medium hover:text-green-500 transition py-2">Tentang Kami</a>
                <a href="../pages/services.php" class="text-gray-600 font-medium hover:text-green-500 transition py-2">Layanan</a>
                <a href="../pages/products.php" class="text-gray-600 font-medium hover:text-green-500 transition py-2">Produk</a>
                <a href="../pages/contact.php" class="text-gray-600 font-medium hover:text-green-500 transition py-2">Kontak</a>
            </div>
        </div>
    </header>