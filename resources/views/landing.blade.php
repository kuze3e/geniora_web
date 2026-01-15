@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="relative bg-white dark:bg-gray-900 overflow-hidden min-h-screen flex items-center transition-colors duration-300">
        <div class="max-w-7xl mx-auto w-full">
            <div class="relative z-10 pb-8 bg-white/0 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left" data-aos="fade-right">
                        <!-- Hero Logo -->
                        <div class="mb-6 flex justify-center lg:justify-start">
                             <img src="{{ asset('images/members/logo.png') }}" class="w-24 h-24 md:w-32 md:h-32 object-contain drop-shadow-xl animate-bounce-subtle" alt="Geniora Logo">
                        </div>
                        
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Welcome to</span>
                            <span class="block text-brand-red dark:text-red-500 xl:inline">Geniora Student Company</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 dark:text-gray-400 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Empowering students to become future leaders through innovation and entrepreneurship.
                        </p>
                        <div class="mt-8 sm:mt-10 sm:flex sm:justify-center lg:justify-start gap-4">
                            <div class="rounded-md shadow">
                                <a href="#product" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-brand-red hover:bg-brand-red/90 transition-transform hover:scale-105 md:py-4 md:text-lg md:px-10">
                                    Our Products
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0">
                                <a href="#about" class="w-full flex items-center justify-center px-8 py-3 border-2 border-brand-red dark:border-red-500 text-base font-medium rounded-md text-brand-red dark:text-red-500 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-gray-700 transition-transform hover:scale-105 md:py-4 md:text-lg md:px-10">
                                    About Us
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        
        <!-- Hero Background/Image -->
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-gray-50 dark:bg-gray-900 flex items-center justify-center overflow-hidden transition-colors duration-300" data-aos="fade-left">
            <div class="absolute inset-0 bg-gradient-to-br from-brand-red/10 to-brand-gold/10 dark:from-red-900/20 dark:to-yellow-900/20"></div>
            <!-- Decorative Circles -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-gold/20 dark:bg-yellow-600/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-brand-red/20 dark:bg-red-900/20 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 p-10">
                 <span class="text-8xl md:text-9xl font-extrabold text-gray-900/5 dark:text-white/5 select-none text-center block rotate-12">
                    GENIORA<br>SC 2026
                 </span>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white dark:bg-gray-800 relative transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center" data-aos="fade-up">
                <h2 class="text-base text-brand-red dark:text-brand-gold font-bold tracking-wide uppercase">About Us</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    Visi & Misi Perusahaan
                </p>
                
                <!-- Visi Misi Container -->
                <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-12 text-left">
                    <!-- Visi -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                            <span class="w-2 h-8 bg-brand-red mr-3 rounded-full"></span>
                            Visi
                        </h3>
                        <p class="text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                            Menjadi perusahaan yang inovatif dan berkelanjutan, yang mengembangkan produk bermanfaat serta menciptakan dampak positif bagi sekolah dan lingkungan.
                        </p>
                    </div>

                    <!-- Misi -->
                    <div class="bg-brand-red/5 dark:bg-gray-700/50 p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                             <span class="w-2 h-8 bg-brand-gold mr-3 rounded-full"></span>
                             Misi
                        </h3>
                        <ul class="space-y-3 text-lg text-gray-600 dark:text-gray-300">
                            <li class="flex items-start">
                                <svg class="h-6 w-6 text-brand-gold mr-2 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Mengembangkan produk yang kreatif, ramah lingkungan, dan bermanfaat bagi masyarakat.</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="h-6 w-6 text-brand-gold mr-2 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Mendorong budaya berpikir inovatif dalam setiap proses kerja dan pengambilan keputusan.</span>
                            </li>
                             <li class="flex items-start">
                                <svg class="h-6 w-6 text-brand-gold mr-2 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Menjalin kolaborasi dengan berbagai pihak untuk menciptakan dampak sosial yang positif.</span>
                            </li>
                             <li class="flex items-start">
                                <svg class="h-6 w-6 text-brand-gold mr-2 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Menginspirasi teman-teman untuk berani berinovasi dan berkontribusi bagi masa depan yang lebih baik.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meaning of Geniora Section (New) -->
    <section class="py-16 bg-white dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
             <div class="lg:text-center mb-12" data-aos="fade-up">
                <h2 class="text-base text-brand-red dark:text-brand-gold font-semibold tracking-wide uppercase">Corporate Identity</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    Makna Logo Geniora SC
                </p>
            </div>

            <div class="flex flex-col lg:flex-row items-center gap-12">
                <!-- Logo Image -->
                <div class="w-full lg:w-1/3 flex justify-center" data-aos="fade-right">
                     <div class="relative bg-white p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700">
                        <img src="{{ asset('images/members/logo.png') }}" class="w-64 h-64 object-contain" alt="Geniora Logo Large">
                     </div>
                </div>

                <!-- Meaning List -->
                <div class="w-full lg:w-2/3" data-aos="fade-left">
                    <ul class="space-y-8">
                        <li class="flex">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-full bg-brand-red text-white font-bold text-xl shadow-lg">1</div>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Inisial G dan I</h4>
                                <p class="text-gray-600 dark:text-gray-300 text-lg">Melambangkan <span class="font-semibold text-brand-red dark:text-brand-gold">Gen</span> dan <span class="font-semibold text-brand-red dark:text-brand-gold">Iora</span>.</p>
                            </div>
                        </li>
                         <li class="flex">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-full bg-brand-gold text-white font-bold text-xl shadow-lg">2</div>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">3 Sayap</h4>
                                <p class="text-gray-600 dark:text-gray-300 text-lg">Melambangkan kekuatan, kemajuan, dan semangat untuk terbang tinggi.</p>
                            </div>
                        </li>
                         <li class="flex">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-full bg-brand-red text-white font-bold text-xl shadow-lg">3</div>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Geniora</h4>
                                <p class="text-gray-600 dark:text-gray-300 text-lg">Generasi yang berjaya melalui karya, inovasi, dan kolaborasi.</p>
                            </div>
                        </li>
                         <li class="flex">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-full bg-brand-gold text-white font-bold text-xl shadow-lg">4</div>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Tagline</h4>
                                <p class="text-gray-600 dark:text-gray-300 text-lg italic">"Solving Problem, Creating Solution"</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CSR Section -->
    <section id="csr" class="py-20 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center mb-16" data-aos="fade-up">
                <h2 class="text-base text-brand-gold font-semibold tracking-wide uppercase">Social Impact</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    KEGIATAN CSR
                </p>
                <p class="mt-4 max-w-3xl text-xl text-gray-500 dark:text-gray-400 lg:mx-auto">
                    Komitmen kami untuk memberikan dampak positif bagi masyarakat dan lingkungan.
                </p>
            </div>

            <div class="flex flex-col lg:flex-row gap-16">
                <!-- CSR Benefits List -->
                <div class="w-full lg:w-1/3" data-aos="fade-right">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg border border-gray-100 dark:border-gray-700">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Manfaat CSR Kami</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <span class="bg-brand-red text-white p-1 rounded-full mr-3 mt-1 text-xs">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </span>
                                <span class="text-gray-600 dark:text-gray-300">Meningkatkan citra dan reputasi GENIORA SC</span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-brand-red text-white p-1 rounded-full mr-3 mt-1 text-xs">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </span>
                                <span class="text-gray-600 dark:text-gray-300">Membangun hubungan baik dengan pihak-pihak terkait (stakeholder)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-brand-red text-white p-1 rounded-full mr-3 mt-1 text-xs">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </span>
                                <span class="text-gray-600 dark:text-gray-300">Mendukung keberlanjutan perusahaan</span>
                            </li>
                            <li class="flex items-start">
                                <span class="bg-brand-red text-white p-1 rounded-full mr-3 mt-1 text-xs">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </span>
                                <span class="text-gray-600 dark:text-gray-300">Memberikan manfaat nyata bagi masyarakat dan lingkungan</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- CSR Activities Cards -->
                <div class="w-full lg:w-2/3" data-aos="fade-left">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                         <!-- BASORA -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden group hover:shadow-2xl transition-all duration-300 border-t-4 border-brand-red">
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white group-hover:text-brand-red transition-colors">BASORA</h3>
                                    <span class="bg-red-100 text-brand-red text-xs font-bold px-3 py-1 rounded-full uppercase">Charity</span>
                                </div>
                                <p class="text-lg font-medium text-gray-700 dark:text-gray-300 italic mb-4">
                                    "Bakti Sosial Ceria di salah satu panti asuhan"
                                </p>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">
                                    Berbagi kebahagiaan dan kepedulian bersama adik-adik panti asuhan, menciptakan momen penuh senyum dan harapan.
                                </p>
                            </div>
                        </div>

                        <!-- GPPH -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden group hover:shadow-2xl transition-all duration-300 border-t-4 border-brand-gold">
                             <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white group-hover:text-brand-gold transition-colors">GPPH</h3>
                                     <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full uppercase">Environment</span>
                                </div>
                                <p class="text-lg font-medium text-gray-700 dark:text-gray-300 italic mb-4">
                                    "Gerakan Pelajar Peduli Hijau"
                                </p>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">
                                    Aksi nyata pelajar untuk lingkungan yang lebih hijau dan asri, menanamkan kesadaran ekologis sejak dini.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Members Section -->
    <section id="members" class="py-20 bg-white dark:bg-gray-800 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">Meet Our Team</h2>
                <p class="mt-4 text-lg text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">The talented individuals driving Geniora forward.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach ($members as $index => $member)
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-xl shadow-md overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group" 
                         data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="aspect-w-3 aspect-h-4 bg-gray-200 dark:bg-gray-600 relative overflow-hidden">
                            @php
                                // Default fitting
                                $objectFit = 'object-cover object-top';
                                // Specific Fix for Nadine (or others if needed) using case-insensitive check
                                if (stripos($member->name, 'NADINE EKA') !== false) {
                                    $objectFit = 'object-contain object-bottom bg-white'; 
                                    // Use contain + white bg to ensure full visibility if crop is bad, or standard center if just alignment issue.
                                    // Based on feedback "belum fit", likely head cut off or too much space. "Contain" is safest if ratio is weird.
                                }
                            @endphp
                            <img class="w-full h-80 {{ $objectFit }} transform group-hover:scale-105 transition-transform duration-500" 
                                 src="{{ asset($member->image) }}" 
                                 alt="{{ $member->name }}"
                                 loading="lazy">
                            <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="p-6 relative">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-brand-red dark:group-hover:text-brand-gold transition-colors">{{ $member->name }}</h3>
                            <p class="text-sm text-brand-gold font-bold uppercase tracking-wider mt-1">{{ $member->position }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Product Section -->
    <section id="product" class="py-20 bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
             <div class="lg:text-center mb-16" data-aos="fade-up">
                <h2 class="text-brand-red dark:text-brand-gold font-semibold tracking-wide uppercase">Our Product</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                    SHOERA LUZE
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 dark:text-gray-400 lg:mx-auto italic">
                    Clean Shoes, No Fuss!
                </p>
            </div>

            <div class="flex flex-col lg:flex-row gap-12 items-center justify-center">
                <!-- Product Image -->
                <div class="w-full lg:w-1/3 flex justify-center" data-aos="fade-right">
                    <div class="relative bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-xl group max-w-sm cursor-pointer">
                         <img src="{{ asset('images/product_shura.jpg') }}" 
                              class="w-full h-auto object-contain transform transition-transform duration-700 group-hover:scale-110" 
                              alt="Shoera Luze Product">
                         <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors duration-300"></div>
                         <div class="absolute top-4 right-4 bg-brand-gold text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg animate-pulse">BEST SELLER</div>
                    </div>
                </div>
                
                <!-- Product Description -->
                <div class="w-full lg:w-1/2" data-aos="fade-left">
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">About SHOERA LUZE</h3>
                    
                    <div class="prose prose-lg text-gray-600 dark:text-gray-300 mb-8">
                        <p class="leading-relaxed">
                            Deskripsi produk: Shoera Luze, berkemasan lucu, mini dan praktis. Cocok untuk Anda yang sepatunya ingin cepat bersih dan mengkilap tanpa ribet.
                        </p>
                        <p class="leading-relaxed mt-4">
                            Bahan cotton premium yang lembut dan aman digunakan, tidak menyebabkan iritasi dan berjamur.
                        </p>
                    </div>
                    
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border-l-4 border-brand-red dark:border-brand-gold mb-8">
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Contact Our Business</h4>
                         <div class="space-y-3">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">Coming Soon</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                <span class="text-gray-700 dark:text-gray-300 font-medium">Coming Soon</span>
                            </div>
                             <div class="flex items-center">
                                <svg class="w-6 h-6 text-pink-600 mr-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                <a href="https://instagram.com/genioraofc_sc" target="_blank" class="text-gray-700 dark:text-gray-300 font-medium hover:text-brand-red">@genioraofc_sc</a>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-black dark:text-white mr-3" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a3.16 3.16 0 01-2.76 3.14 3.2 3.2 0 01-3.61-3.14 3.21 3.21 0 012.39-3.11V8.69a6.6 6.6 0 101.06 13 6.63 6.63 0 006.37-6.64V7.6a8.93 8.93 0 003.77 2.06V6.69z"/></svg>
                                <a href="https://tiktok.com/@geniora.sc" target="_blank" class="text-gray-700 dark:text-gray-300 font-medium hover:text-brand-red">@geniora.sc</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                         <div class="flex items-center space-x-4">
                            <span class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-semibold">Mini & Praktis</span>
                            <span class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-semibold">Cotton Premium</span>
                            <span class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg text-sm font-semibold">Anti Jamur</span>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
