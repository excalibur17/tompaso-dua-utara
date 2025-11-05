document.addEventListener('DOMContentLoaded', function() {
    // === Deklarasi Elemen Umum ===
    const siteHeader = document.querySelector('.site-header');
    const navToggle = document.getElementById('navToggle');
    const navList = document.querySelector('.nav-list');
    const navLinks = navList ? navList.querySelectorAll('a') : [];
    const elYear = document.getElementById('year');
    
    // --- Header Scroll Transition Logic ---
    function checkScroll() {
        // Hanya jalankan logic jika header tidak memiliki class 'is-solid-header' (yaitu, di halaman Beranda)
        if (!document.body.classList.contains('is-solid-header') && siteHeader) {
            const scrollThreshold = 50; 
            if (window.scrollY > scrollThreshold) {
                siteHeader.classList.add('scrolled');
            } else {
                siteHeader.classList.remove('scrolled');
            }
        }
    }

    // Panggil fungsi sekali saat halaman dimuat
    if (siteHeader) checkScroll();

    // Tambahkan event listener untuk menjalankan fungsi setiap kali digulir
    window.addEventListener('scroll', checkScroll);

    // --- Mobile Nav Toggle & Fix Navigasi Bolak-balik ---
    if (navToggle && navList) {
        // Toggle menu saat tombol burger diklik
        navToggle.addEventListener('click', function() {
            navList.classList.toggle('is-open'); 
        });

        // Close mobile menu on link click (Fix Navigasi Antar Halaman)
        navLinks.forEach(a => {
            a.addEventListener('click', function() {
                // Tambahkan sedikit delay untuk memastikan navigasi sempat dieksekusi 
                // sebelum menu mobile ditutup.
                if (navList.classList.contains('is-open')) {
                    setTimeout(() => {
                        navList.classList.remove('is-open');
                    }, 50); 
                }
            });
        });
    }

    // --- Smooth Scroll for Internal Links ---
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.length === 1) return; // Skip if only '#'
            e.preventDefault();
            
            const target = document.querySelector(href);
            if (!target) return;
            
            window.scrollTo({
                // Offset 85px untuk mengkompensasi tinggi header
                top: target.offsetTop - 85, 
                behavior: 'smooth'
            });
        });
    });
    
    // --- Tahun Footer ---
    if (elYear) {
        elYear.textContent = new Date().getFullYear();
    }
    
    // --- SLIDER HERO LOGIC --- (Hanya jalankan jika elemen slider ada)
    const slides = document.querySelectorAll('.slide');
    const prevButton = document.querySelector('.slide-btn.prev');
    const nextButton = document.querySelector('.slide-btn.next');
    let currentSlide = 0;
    let slideInterval;
    const slideDuration = 10000; 

    if (slides.length > 0) { 
        function showSlide(index) {
            slides.forEach(slide => {
                slide.classList.remove('active');
            });

            if (index >= slides.length) {
                currentSlide = 0;
            } else if (index < 0) {
                currentSlide = slides.length - 1;
            } else {
                currentSlide = index;
            }

            slides[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function startAutoSlide() {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, slideDuration);
        }

        showSlide(currentSlide); 

        // Event Listener untuk Tombol Navigasi
        if (prevButton && nextButton) {
            prevButton.addEventListener('click', () => {
                showSlide(currentSlide - 1);
                startAutoSlide(); // Reset timer setelah klik
            });

            nextButton.addEventListener('click', () => {
                nextSlide();
                startAutoSlide(); // Reset timer setelah klik
            });
        }

        // Mulai slide otomatis saat halaman dimuat
        startAutoSlide();
    }
    
    // --- Simple Reveal Logic (Dihapus karena kode original tidak disertakan)
    // Jika Anda ingin menggunakan logic ini, pastikan kode CSS untuk '.inview' ada
    /*
    const sections = document.querySelectorAll('.section');
    const obs = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('inview');
        });
    }, {
        threshold: 0.18
    });
    sections.forEach(s => obs.observe(s));
    */
});