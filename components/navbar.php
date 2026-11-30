<!-- Navbar / Header Atas -->
<header class="bg-white/80 backdrop-blur-md sticky top-0 z-30 border-b border-gray-100 shadow-sm w-full">
    <div class="flex items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        
        <div class="flex items-center gap-4">
            <!-- Tombol Hamburger Mobile -->
            <button @click="mobileSidebar = true" class="md:hidden flex items-center justify-center w-10 h-10 rounded-xl text-gray-500 hover:text-blue-600 bg-gray-50 hover:bg-blue-50 border border-gray-100 transition-colors">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
            
            <!-- Judul Halaman -->
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-gray-800 tracking-tight">
                    <?= isset($page_header) ? $page_header : 'Dashboard' ?>
                </h2>
            </div>
        </div>
        
        <!-- Tanggal / Info -->
        <div class="hidden sm:flex items-center gap-2 bg-blue-50/80 text-blue-600 px-4 py-2 rounded-xl border border-blue-100/50 shadow-inner">
            <i class="fa-regular fa-calendar-days text-sm"></i>
            <span class="text-xs font-bold uppercase tracking-wider"><?= date('d M Y') ?></span>
        </div>

    </div>
</header>