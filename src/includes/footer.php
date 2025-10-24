    <!-- Footer -->
    <footer class="bg-green-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center">
                        <i class="fas fa-seedling text-2xl mr-2"></i>
                        <span class="text-xl font-bold"><?php echo $company_name; ?></span>
                    </div>
                    <p class="text-green-200 mt-2"><?php echo $company_slogan; ?></p>
                </div>
                
                <div class="text-center md:text-right">
                    <p class="text-green-200">&copy; <?php echo date('Y'); ?> <?php echo $company_name; ?>. All rights reserved.</p>
                    <div class="mt-2">
                        <a href="#" class="text-green-200 hover:text-white mx-2">Kebijakan Privasi</a>
                        <a href="#" class="text-green-200 hover:text-white mx-2">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-6 right-6 bg-green-600 hover:bg-green-700 text-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center transition opacity-0 invisible">
        <i class="fas fa-chevron-up"></i>
    </button>
</body>
</html>