<?php
// File: index.php
include 'config/database.php';

// 1. Rekam Pengunjung
$ip = $_SERVER['REMOTE_ADDR'];
$date = date('Y-m-d');
$check = $conn->query("SELECT id FROM visitors WHERE ip_address='$ip' AND access_date='$date'");
if ($check->num_rows == 0) {
    $conn->query("INSERT INTO visitors (ip_address, access_date) VALUES ('$ip', '$date')");
}

// 2. LOGIKA DATA
$sold_data = $conn->query("SELECT SUM(qty_cumi) as cumi, SUM(qty_bawang) as bawang FROM orders WHERE status='Selesai'")->fetch_assoc();
$total_sold_cumi = $sold_data['cumi'] ?? 0;
$total_sold_bawang = $sold_data['bawang'] ?? 0;

$products = $conn->query("SELECT * FROM products ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur Kusuma - Sambal Rumahan Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { scroll-behavior: smooth; }
        .product-card:hover { transform: translateY(-5px); }
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: visible !important; }

        /* Custom Styles & Animations */
        .logo-glow { filter: drop-shadow(0 0 30px rgba(255, 160, 0, 0.6)); will-change: filter, transform; }
        
        @keyframes slow-pulse { 
            0%, 100% { transform: scale(1); opacity: 1; } 
            50% { transform: scale(1.02); opacity: 0.95; } 
        }
        
        @keyframes ken-burns {
            0% { transform: scale(1); }
            100% { transform: scale(1.1); }
        }

        .animate-slow-pulse { animation: slow-pulse 6s ease-in-out infinite; }
        .animate-ken-burns { animation: ken-burns 20s ease-out infinite alternate; }
        
        .text-gradient-gold { background: linear-gradient(to right, #facc15, #ea580c); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        .glass-nav { background: rgba(153, 27, 27, 0.9); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    <nav class="glass-nav p-4 shadow-2xl sticky top-0 z-50 transition-all duration-300">
        <div class="container mx-auto flex justify-between items-center">
            <a href="#" class="flex items-center gap-2">
                <img src="https://dapurkusuma.my.id/logodapurkusuma.png" alt="Logo Dapur Kusuma" class="h-10 md:h-12 object-contain hover:opacity-90 transition filter drop-shadow-md">
                <span class="text-white font-bold tracking-widest text-sm hidden md:block uppercase">Dapur Kusuma</span>
            </a>
            
            <div class="hidden md:flex space-x-8 items-center">
                <a href="#tentang" class="text-white/90 font-medium hover:text-yellow-400 transition tracking-widest text-xs uppercase py-2 border-b-2 border-transparent hover:border-yellow-400">Tentang Kami</a>
                <a href="#produk" class="text-white/90 font-medium hover:text-yellow-400 transition tracking-widest text-xs uppercase py-2 border-b-2 border-transparent hover:border-yellow-400">Menu</a>
                <a href="#testimoni" class="text-white/90 font-medium hover:text-yellow-400 transition tracking-widest text-xs uppercase py-2 border-b-2 border-transparent hover:border-yellow-400">Ulasan</a>
                <a href="#kontak" class="text-white/90 font-medium hover:text-yellow-400 transition tracking-widest text-xs uppercase py-2 border-b-2 border-transparent hover:border-yellow-400">Kontak</a>
            </div>
            <a href="#pesan" class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white px-7 py-2.5 rounded-full font-bold hover:from-yellow-400 hover:to-yellow-500 transition shadow-[0_0_20px_rgba(234,179,8,0.4)] transform hover:scale-105 border border-yellow-400/30 text-sm tracking-wide">PESAN SEKARANG</a>
        </div>
    </nav>

    <header class="relative h-screen flex items-center justify-center overflow-hidden bg-gray-900">
        
        <div class="absolute inset-0 z-0 animate-ken-burns bg-cover bg-center" 
             style="background-image: url('https://dapurkusuma.my.id/latar.jpeg');">
        </div>

        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-black/80 z-10"></div>
        <div class="absolute inset-0 bg-red-900/20 mix-blend-multiply z-10"></div>

        <div class="relative z-40 text-center px-4 max-w-5xl mx-auto mt-0 md:mt-10">
            <div class="relative inline-block mb-6">
                 <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 bg-orange-500/20 blur-[80px] rounded-full -z-10"></div>
                 <img src="https://dapurkusuma.my.id/logodapurkusuma.png" alt="Logo Besar Berkilau" class="h-32 md:h-56 mx-auto logo-glow animate-slow-pulse object-contain">
            </div>

            <h2 class="text-4xl md:text-7xl font-extrabold text-white mb-6 tracking-tight leading-tight drop-shadow-2xl">
                Pedasnya <span class="text-gradient-gold relative z-10">Nendang</span>, <br>
                Gurihnya <span class="italic font-serif font-light text-yellow-100">Berkelas.</span>
            </h2>
            <p class="text-gray-100 text-base md:text-xl mb-10 max-w-2xl mx-auto font-light tracking-wider opacity-90 leading-relaxed drop-shadow-lg">
                Nikmati sensasi sambal rumahan autentik Bali dengan bahan premium. <br class="hidden md:block">Tanpa pengawet, dibuat fresh setiap hari.
            </p>

            <div class="flex flex-col md:flex-row justify-center gap-4 md:gap-6">
                <a href="#produk" class="group relative bg-red-700 hover:bg-red-600 text-white font-bold py-4 px-10 rounded-full shadow-2xl transition transform hover:scale-105 overflow-hidden ring-1 ring-red-500">
                    <div class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-[shimmer_1.5s_infinite]"></div>
                    <span class="relative tracking-widest text-sm md:text-base uppercase">Lihat Menu</span>
                </a>
                <a href="#testimoni" class="bg-white/10 backdrop-blur-md text-white hover:bg-white/20 font-bold py-4 px-10 rounded-full shadow-lg transition transform hover:scale-105 border border-white/30 tracking-widest text-sm md:text-base uppercase flex items-center justify-center gap-2">
                    <span>Apa Kata Mereka?</span>
                </a>
            </div>
        </div>
        
        <div class="absolute bottom-0 left-0 w-full h-48 bg-gradient-to-t from-white via-white/80 to-transparent z-30 pointer-events-none"></div>
    </header>

    <section id="tentang" class="pt-10 pb-20 bg-white relative z-20">
        <div class="container mx-auto px-4 text-center max-w-4xl">
            <div class="w-16 h-1 bg-red-600 mx-auto mb-6 rounded-full"></div>
            <span class="text-red-600 font-bold tracking-[0.2em] text-xs uppercase mb-3 block">Authentic Balinese Taste</span>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8">Tentang Dapur Kusuma</h3>
            <p class="text-gray-600 text-lg md:text-xl leading-relaxed mb-10 font-light px-4">
                “Dapur Kusuma lahir dari kecintaan akan cita rasa nusantara yang otentik. Setiap botol sambal kami diolah secara tradisional dengan bahan-bahan <span class="text-red-600 font-medium">segar pilihan</span>, tanpa pengawet buatan, memastikan rasa pedas yang jujur dan bikin nagih di setiap suapan.”
            </p>
            <div class="flex flex-wrap justify-center gap-3 md:gap-5">
                <div class="flex items-center gap-2 px-5 py-2 bg-red-50 rounded-full border border-red-100">
                    <span class="text-red-500">🔥</span> <span class="text-red-800 font-semibold text-xs md:text-sm">Pedas Nampol</span>
                </div>
                <div class="flex items-center gap-2 px-5 py-2 bg-green-50 rounded-full border border-green-100">
                    <span class="text-green-500">🌿</span> <span class="text-green-800 font-semibold text-xs md:text-sm">Bahan Segar</span>
                </div>
                <div class="flex items-center gap-2 px-5 py-2 bg-yellow-50 rounded-full border border-yellow-100">
                    <span class="text-yellow-500">✨</span> <span class="text-yellow-800 font-semibold text-xs md:text-sm">Premium Quality</span>
                </div>
            </div>
        </div>
    </section>

    <section id="produk" class="py-24 bg-gray-50 container mx-auto px-4 relative">
        <div class="text-center mb-16">
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Koleksi Sambal Premium</h3>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto">Pilih tingkat pedas favoritmu. Dibuat fresh saat pesanan masuk.</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12 max-w-6xl mx-auto">
            <?php if($products->num_rows > 0): ?>
                <?php while($item = $products->fetch_assoc()): 
                    $sold_count = 0;
                    if(stripos($item['code'], 'CUMI') !== false) {
                        $sold_count = $total_sold_cumi;
                    } elseif(stripos($item['code'], 'BAWANG') !== false) {
                        $sold_count = $total_sold_bawang;
                    }
                    $p_name = $item['name'];
                    $rating_data = $conn->query("SELECT AVG(rating) as rate, COUNT(*) as total FROM reviews WHERE product_name = '$p_name'")->fetch_assoc();
                    $rating_val = round($rating_data['rate'] ?? 5, 1);
                    $rating_count = $rating_data['total'] ?? 0;
                ?>
                <div class="bg-white rounded-[2rem] shadow-xl hover:shadow-2xl overflow-hidden transition-all duration-500 product-card h-full flex flex-col relative group border border-gray-100">
                    <div class="absolute top-5 right-5 bg-white/90 backdrop-blur text-gray-800 text-xs font-bold px-4 py-2 rounded-full shadow-md z-10 flex items-center gap-1">
                        <span class="text-yellow-500">★</span> <?= $sold_count > 0 ? $sold_count . ' Terjual' : 'New Arrival' ?>
                    </div>
                    
                    <div class="h-80 overflow-hidden bg-gray-100 relative">
                         <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10"></div>
                        <img src="assets/img/<?= $item['image'] ?>" alt="<?= $item['name'] ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700 ease-in-out">
                    </div>
                    
                    <div class="p-8 flex-1 flex flex-col justify-between relative bg-white">
                        <div class="absolute -top-6 left-8 bg-red-600 text-white px-4 py-2 rounded-lg shadow-lg text-sm font-bold">
                            <?= formatRupiah($item['price']) ?>
                        </div>

                        <div class="mt-4">
                            <h4 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-red-600 transition"><?= $item['name'] ?></h4>
                            <div class="flex items-center gap-2 mb-4">
                                <div class="flex text-yellow-400 text-sm">★★★★★</div>
                                <span class="font-bold text-gray-700 text-sm"><?= $rating_val ?></span>
                                <span class="text-gray-400 text-xs">(<?= $rating_count ?> reviews)</span>
                            </div>
                            <p class="text-gray-500 mb-6 text-sm line-clamp-3 leading-relaxed font-light"><?= $item['description'] ?></p>
                        </div>
                        <div>
                            <button onclick="addToOrder('<?= $item['code'] ?>', '<?= $item['name'] ?>', <?= $item['price'] ?>)" class="w-full block text-center bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-red-700 transition shadow-lg hover:shadow-red-600/30 tracking-wide text-sm uppercase">
                                + Keranjang
                            </button>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-20"><p class="text-gray-400 text-xl italic">Stok sambal sedang habis, nantikan segera.</p></div>
            <?php endif; ?>
        </div>
    </section>

    <section id="testimoni" class="py-24 relative overflow-hidden bg-white">
        <div class="absolute inset-0 opacity-50" style="background-image: radial-gradient(#f3f4f6 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                 <span class="text-yellow-500 font-bold tracking-widest text-xs uppercase mb-2 block">Testimonials</span>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900">Kata Mereka Tentang Kami</h3>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <?php 
                $latest_reviews = $conn->query("SELECT * FROM reviews WHERE rating >= 4 ORDER BY created_at DESC LIMIT 3");
                if($latest_reviews->num_rows > 0):
                    while($rev = $latest_reviews->fetch_assoc()):
                ?>
                <div class="bg-gray-50 p-8 rounded-2xl border border-gray-100 relative group hover:bg-white hover:shadow-xl transition duration-300">
                    <div class="text-yellow-400 text-lg mb-4 flex gap-1">
                        <?= str_repeat('★', $rev['rating']) ?>
                    </div>
                    <p class="text-gray-600 mb-6 text-base italic leading-relaxed">"<?= $rev['comment'] ?>"</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-md">
                            <?= substr($rev['customer_name'], 0, 1) ?>
                        </div>
                        <div>
                             <h5 class="font-bold text-gray-900 text-sm"><?= $rev['customer_name'] ?></h5>
                             <p class="text-gray-400 text-xs uppercase tracking-wide">Via Website</p>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div class="col-span-3 text-center text-gray-400 py-10">Belum ada ulasan yang ditampilkan.</div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-16">
                <button onclick="toggleModal('modalReview')" class="inline-flex items-center justify-center text-gray-900 font-bold hover:text-red-600 transition border-b-2 border-gray-900 hover:border-red-600 pb-1 text-sm uppercase tracking-widest">
                    Bagikan Ceritamu
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </button>
            </div>
        </div>
    </section>

    <section id="pesan" class="py-24 bg-red-800 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-red-600 rounded-full blur-[150px] opacity-50"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-yellow-600 rounded-full blur-[150px] opacity-30"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl mx-auto bg-white/95 backdrop-blur-sm rounded-[2.5rem] shadow-2xl p-8 md:p-14 border border-white/50">
                <div class="text-center mb-10">
                    <h3 class="text-3xl font-bold text-gray-900 mb-2">Formulir Pemesanan</h3>
                    <p class="text-gray-500">Lengkapi data di bawah, kami akan kirimkan invoice via WhatsApp.</p>
                </div>
                
                <form action="order_process.php" method="POST">
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-2">
                            <label class="block text-gray-700 font-bold text-xs uppercase tracking-wide">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-4 focus:outline-none focus:border-red-500 focus:bg-white transition text-gray-900 font-medium">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-gray-700 font-bold text-xs uppercase tracking-wide">No. WhatsApp <span class="text-red-500">*</span></label>
                            <input type="number" name="whatsapp" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-4 focus:outline-none focus:border-red-500 focus:bg-white transition text-gray-900 font-medium" placeholder="08...">
                        </div>
                    </div>
                    
                    <div class="mb-8 space-y-2">
                        <label class="block text-gray-700 font-bold text-xs uppercase tracking-wide">Alamat Pengiriman <span class="text-red-500">*</span></label>
                        <textarea name="alamat" rows="3" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-4 focus:outline-none focus:border-red-500 focus:bg-white transition resize-none text-gray-900 font-medium" placeholder="Jalan, No. Rumah, Kecamatan..."></textarea>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-6 mb-8 border border-gray-200/60">
                        <h4 class="block text-gray-900 font-bold mb-5 flex items-center text-sm uppercase tracking-wide">
                            <span class="bg-red-100 text-red-600 p-1 rounded mr-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg></span>
                            Detail Pesanan
                        </h4>
                        <?php 
                        if($products->num_rows > 0) {
                            $products->data_seek(0);
                            while($p = $products->fetch_assoc()): 
                        ?>
                        <div class="flex justify-between items-center mb-4 border-b border-gray-200 pb-4 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex items-center">
                                <div class="w-14 h-14 bg-gray-200 rounded-lg overflow-hidden mr-4 hidden sm:block shadow-sm">
                                    <img src="assets/img/<?= $p['image'] ?>" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <span class="font-bold text-gray-900 block text-base"><?= $p['name'] ?></span>
                                    <span class="text-xs text-red-600 font-bold bg-red-50 px-2 py-0.5 rounded"><?= formatRupiah($p['price']) ?></span>
                                </div>
                            </div>
                            <div class="flex items-center bg-white rounded-lg border border-gray-300 shadow-sm">
                                <button type="button" onclick="updateQty('<?= $p['code'] ?>', -1, <?= $p['price'] ?>)" class="w-10 h-10 rounded-l-lg font-bold text-gray-400 hover:bg-gray-100 hover:text-red-600 transition flex items-center justify-center">-</button>
                                <input type="number" id="qty_<?= $p['code'] ?>" name="qty[<?= $p['code'] ?>]" value="0" readonly class="w-12 text-center border-none focus:ring-0 font-bold text-gray-900 bg-transparent p-0">
                                <button type="button" onclick="updateQty('<?= $p['code'] ?>', 1, <?= $p['price'] ?>)" class="w-10 h-10 rounded-r-lg font-bold text-gray-400 hover:bg-gray-100 hover:text-green-600 transition flex items-center justify-center">+</button>
                            </div>
                        </div>
                        <?php endwhile; } ?>
                    </div>

                    <div class="flex justify-between items-center mb-8 p-6 bg-red-50 rounded-2xl border border-red-100">
                        <span class="text-sm font-bold text-gray-600 uppercase tracking-wide">Total Estimasi:</span>
                        <span id="total_display" class="text-3xl font-extrabold text-red-700">Rp 0</span>
                        <input type="hidden" name="total_harga" id="total_input" value="0">
                    </div>

                    <button type="submit" class="w-full bg-gray-900 text-white font-bold py-5 rounded-xl hover:bg-black transition shadow-2xl transform hover:-translate-y-1 text-base tracking-widest uppercase flex justify-center items-center group">
                        Buat Pesanan
                        <svg class="w-5 h-5 ml-3 group-hover:translate-x-1 transition text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                    <p class="text-center text-xs text-gray-400 mt-6 flex items-center justify-center">
                        <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                        Pembayaran aman & terverifikasi manual.
                    </p>
                </form>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-24 bg-gray-950 text-white relative overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 flex flex-col md:flex-row gap-12 items-center">
            <div class="md:w-1/2 text-left">
                <span class="text-red-500 font-bold tracking-widest text-xs uppercase mb-4 block">Get In Touch</span>
                <h3 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">Ada Pertanyaan? <br> <span class="text-gray-500">Hubungi Kami.</span></h3>
                <p class="text-gray-400 mb-8 text-lg font-light leading-relaxed">
                    Kami siap melayani pesanan partai besar, reseller, atau sekadar menjawab rasa penasaran Anda tentang Dapur Kusuma.
                </p>
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center text-red-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider">WhatsApp</p>
                            <p class="font-bold text-lg">0857-3925-3598</p>
                        </div>
                    </div>
                     <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center text-red-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Lokasi</p>
                            <p class="font-bold text-lg">Denpasar, Bali</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="md:w-1/2 w-full bg-gray-900 p-8 rounded-3xl border border-gray-800 shadow-2xl">
                <form action="process_message.php" method="POST" class="space-y-4">
                    <div>
                        <input type="text" name="name" required class="w-full p-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-red-500 focus:bg-gray-800 transition" placeholder="Nama Anda">
                    </div>
                    <div>
                        <input type="number" name="whatsapp" required class="w-full p-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-red-500 focus:bg-gray-800 transition" placeholder="Nomor WhatsApp">
                    </div>
                    <div>
                        <textarea name="message" rows="4" required class="w-full p-4 rounded-xl bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-red-500 focus:bg-gray-800 transition resize-none" placeholder="Tulis pesan..."></textarea>
                    </div>
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 rounded-xl transition shadow-lg flex justify-center items-center text-base tracking-wide">
                        Kirim Sekarang
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer class="bg-black text-white py-10 border-t border-gray-900">
        <div class="container mx-auto px-4 text-center">
            <div class="flex justify-center items-center gap-2 mb-4">
                 <img src="https://dapurkusuma.my.id/logodapurkusuma.png" alt="Logo Footer" class="h-8 grayscale opacity-70">
                 <span class="font-bold text-xl tracking-widest uppercase text-gray-400">Dapur Kusuma</span>
            </div>
            <p class="text-gray-600 text-sm mb-6 max-w-md mx-auto">Menghadirkan cita rasa pedas premium dari dapur rumahan ke meja makan Anda.</p>
            <p class="text-xs text-gray-800">&copy; 2026 Dapur Kusuma Bali. All Rights Reserved.</p>
        </div>
    </footer>

    <div id="modalReview" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50 px-4">
        <div class="modal-overlay absolute w-full h-full bg-black/80 backdrop-blur-sm" onclick="toggleModal('modalReview')"></div>
        <div class="modal-container bg-white w-full md:max-w-md mx-auto rounded-3xl shadow-2xl z-50 overflow-y-auto transform transition-all scale-95">
            <div class="modal-content py-8 text-left px-8 relative">
                <div class="absolute top-4 right-4 cursor-pointer z-50 bg-gray-100 hover:bg-gray-200 rounded-full p-2 transition" onclick="toggleModal('modalReview')">
                    <svg class="fill-current text-gray-600" width="18" height="18" viewBox="0 0 18 18"><path d="M14.53 4.53l-1.06-1.06L9 7.94 4.53 3.47 3.47 4.53 7.94 9l-4.47 4.47 1.06 1.06L9 10.06l4.47 4.47 1.06-1.06L10.06 9z"></path></svg>
                </div>
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900">Ulasan Anda</h3>
                    <p class="text-gray-500 text-sm mt-1">Bantu kami menjadi lebih baik.</p>
                </div>
                <form action="submit_review.php" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 text-xs font-bold uppercase mb-2">Nama</label>
                        <input type="text" name="name" required class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-xs font-bold uppercase mb-2">Produk</label>
                        <select name="product_code" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition bg-white">
                            <?php 
                            if($products->num_rows > 0) {
                                $products->data_seek(0);
                                while($p = $products->fetch_assoc()): 
                            ?>
                                <option value="<?= $p['code'] ?>"><?= $p['name'] ?></option>
                            <?php endwhile; } ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-xs font-bold uppercase mb-2">Rating</label>
                        <select name="rating" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-yellow-500 font-bold text-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition bg-white">
                            <option value="5">★★★★★ (Sempurna)</option>
                            <option value="4">★★★★ (Puas)</option>
                            <option value="3">★★★ (Cukup)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 text-xs font-bold uppercase mb-2">Pesan</label>
                        <textarea name="comment" required rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-red-600 text-white font-bold py-4 rounded-xl hover:bg-red-700 transition shadow-lg mt-2">Kirim Ulasan</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let total = 0;
        function updateQty(code, change, price) {
            let input = document.getElementById('qty_' + code);
            if(!input) return; 
            let val = parseInt(input.value);
            let newVal = val + change;
            if (newVal < 0) newVal = 0;
            let diff = newVal - val;
            total += diff * price;
            input.value = newVal;
            document.getElementById('total_display').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('total_input').value = total;
        }
        function addToOrder(code, name, price) {
            updateQty(code, 1, price);
            const pesanSection = document.getElementById('pesan');
            pesanSection.scrollIntoView({behavior: 'smooth', block: 'start'});
            setTimeout(() => {
                 let input = document.getElementById('qty_' + code);
                 if(input) {
                     input.parentElement.parentElement.parentElement.classList.add('bg-yellow-50');
                     setTimeout(() => input.parentElement.parentElement.parentElement.classList.remove('bg-yellow-50'), 1000);
                 }
            }, 500);
        }
        function toggleModal(modalID){
            const modal = document.getElementById(modalID);
            const container = modal.querySelector('.modal-container');
            modal.classList.toggle('opacity-0');
            modal.classList.toggle('pointer-events-none');
            document.body.classList.toggle('modal-active');
            if (!modal.classList.contains('opacity-0')) {
                setTimeout(() => { container.classList.remove('scale-95'); container.classList.add('scale-100'); }, 10);
            } else {
                 container.classList.remove('scale-100'); container.classList.add('scale-95');
            }
        }
    </script>
</body>
</html>