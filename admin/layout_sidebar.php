<?php
// File: admin/layout_sidebar.php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="md:hidden fixed top-0 left-0 w-full bg-gray-900 text-white z-40 flex justify-between items-center p-4 shadow-lg">
    <div class="flex items-center gap-2">
        <span class="text-xl">🔥</span>
        <span class="font-bold tracking-wider text-lg">ADMIN PANEL</span>
    </div>
    <button onclick="toggleSidebar()" class="text-white p-2 focus:outline-none hover:bg-gray-800 rounded">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
    </button>
</div>

<div class="md:hidden h-20"></div>

<aside id="sidebar" class="bg-gray-900 text-white w-64 h-[100dvh] md:h-screen fixed left-0 top-0 flex flex-col z-50 transition-transform duration-300 ease-in-out transform -translate-x-full md:translate-x-0 shadow-2xl">
    
    <div class="p-6 text-center border-b border-gray-800 shrink-0">
        <h1 class="text-2xl font-bold text-yellow-500 tracking-wider">ADMIN PANEL</h1>
        <p class="text-xs text-gray-400 mt-1">Dapur Kusuma</p>
    </div>

    <div class="md:hidden p-4 flex justify-between items-center border-b border-gray-800 shrink-0 bg-gray-900">
        <span class="font-bold text-yellow-500">MENU UTAMA</span>
        <button onclick="toggleSidebar()" class="text-gray-400 hover:text-white p-2">
            ✕ Tutup
        </button>
    </div>
    
    <nav class="flex-1 px-4 py-6 overflow-y-auto custom-scroll space-y-2">
        
        <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded transition <?= $current_page == 'dashboard.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <span>📊</span> <span class="font-medium">Dashboard</span>
        </a>

        <a href="products.php" class="flex items-center gap-3 px-4 py-3 rounded transition <?= $current_page == 'products.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <span>🌶️</span> <span class="font-medium">Data Produk</span>
        </a>

        <a href="orders.php" class="flex items-center gap-3 px-4 py-3 rounded transition <?= $current_page == 'orders.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <span>🛒</span> <span class="font-medium">Checkout / Order</span>
        </a>

        <a href="reviews.php" class="flex items-center gap-3 px-4 py-3 rounded transition <?= $current_page == 'reviews.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <span>⭐</span> <span class="font-medium">Ulasan & Rating</span>
        </a>

        <a href="messages.php" class="flex items-center gap-3 px-4 py-3 rounded transition <?= $current_page == 'messages.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <span>📩</span> <span class="font-medium">Pesan Masuk</span>
        </a>

        <a href="profile.php" class="flex items-center gap-3 px-4 py-3 rounded transition <?= $current_page == 'profile.php' ? 'bg-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white' ?>">
            <span>👤</span> <span class="font-medium">Edit Profil</span>
        </a>

        <div class="border-t border-gray-800 my-4 pt-2">
            <p class="px-4 text-xs font-bold text-gray-500 uppercase mb-2">Aksi Lainnya</p>
        </div>

        <a href="../index.php" target="_blank" class="flex items-center gap-3 px-4 py-3 rounded text-gray-400 hover:bg-gray-800 hover:text-white transition">
            <span>🌐</span> <span class="font-medium">Lihat Website</span>
        </a>
        
        <a href="logout.php" class="flex items-center gap-3 px-4 py-3 rounded text-red-400 hover:bg-red-900/50 hover:text-red-200 transition font-bold">
            <span>🚪</span> <span class="font-medium">Logout</span>
        </a>

        <div class="h-24 md:h-0"></div>
    </nav>
</aside>

<div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/60 z-40 hidden backdrop-blur-sm transition-opacity"></div>

<script>
    function toggleSidebar() {
        const sb = document.getElementById('sidebar');
        const ov = document.getElementById('sidebarOverlay');
        
        if (sb.classList.contains('-translate-x-full')) {
            // Buka Sidebar
            sb.classList.remove('-translate-x-full');
            ov.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; 
        } else {
            // Tutup Sidebar
            sb.classList.add('-translate-x-full');
            ov.classList.add('hidden');
            document.body.style.overflow = 'auto'; 
        }
    }
</script>

<style>
    .custom-scroll::-webkit-scrollbar { width: 4px; }
    .custom-scroll::-webkit-scrollbar-track { background: #111827; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #374151; border-radius: 4px; }
</style>