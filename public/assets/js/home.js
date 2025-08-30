// Data berita
const newsData = [
    {
        id: 1,
        title: "Penerimaan Siswa Baru Tahun Ajaran 2023/2024",
        date: "15 Mei 2023",
        excerpt: "Pendaftaran siswa baru untuk tahun ajaran 2023/2024 telah dibuka. Daftarkan segera putra/putri Anda.",
        image: "https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
    },
    {
        id: 2,
        title: "Siswa Sekolah Cerdas Raih Medali Olimpiade Sains Nasional",
        date: "10 April 2023",
        excerpt: "Selamat kepada Ahmad Fauzi yang berhasil meraih medali emas dalam Olimpiade Sains Nasional 2023.",
        image: "https://images.unsplash.com/photo-1571260899304-425eee4c7efc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
    },
    {
        id: 3,
        title: "Workshop Pembelajaran Digital untuk Guru",
        date: "28 Maret 2023",
        excerpt: "Sekolah menyelenggarakan workshop pemanfaatan teknologi digital dalam pembelajaran untuk para guru.",
        image: "https://images.unsplash.com/photo-1501504905252-473c47e087f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
    }
];

// Data galeri
const galleryData = [
    {
        id: 1,
        image: "https://images.unsplash.com/photo-1543269865-cbf427effbad?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        title: "Kegiatan Belajar Mengajar"
    },
    {
        id: 2,
        image: "https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        title: "Ekstrakurikuler Musik"
    },
    {
        id: 3,
        image: "https://images.unsplash.com/photo-1511632765486-a01980e01a18?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        title: "Olahraga"
    },
    {
        id: 4,
        image: "https://images.unsplash.com/photo-1584697964358-3e14ca57658b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        title: "Pelajaran Seni"
    },
    {
        id: 5,
        image: "https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        title: "Kelulusan"
    },
    {
        id: 6,
        image: "https://images.unsplash.com/photo-1524178232409-7ce3b2ebc504?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80",
        title: "Studi Lapangan"
    }
];

// Fungsi untuk menampilkan berita
function displayNews() {
    const newsContainer = document.getElementById('news-container');
    let newsHTML = '';

    newsData.forEach(news => {
        newsHTML += `
            <div class="col-md-4 mb-4">
                <div class="card news-card h-100 shadow-hover">
                    <img src="${news.image}" class="card-img-top news-img" alt="${news.title}">
                    <div class="card-body">
                        <span class="news-date d-block mb-2"><i class="far fa-calendar me-1"></i> ${news.date}</span>
                        <h5 class="card-title fw-bold">${news.title}</h5>
                        <p class="card-text">${news.excerpt}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <a href="#" class="btn btn-sm btn-outline-primary rounded-pill">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        `;
    });

    newsContainer.innerHTML = newsHTML;
}

// Fungsi untuk menampilkan galeri
function displayGallery() {
    const galleryContainer = document.getElementById('gallery-container');
    let galleryHTML = '';

    galleryData.forEach(item => {
        galleryHTML += `
            <div class="col-md-4 col-sm-6">
                <div class="gallery-item">
                    <img src="${item.image}" class="gallery-img img-fluid w-100" alt="${item.title}">
                    <div class="gallery-overlay">
                        <h5 class="text-white text-center">${item.title}</h5>
                    </div>
                </div>
            </div>
        `;
    });

    galleryContainer.innerHTML = galleryHTML;
}

// Fungsi untuk animasi counter
function animateCounter() {
    const counters = document.querySelectorAll('[data-counter]');
    const speed = 200;

    counters.forEach(counter => {
        const target = +counter.getAttribute('data-counter');
        const count = +counter.innerText;
        const increment = Math.ceil(target / speed);

        if (count < target) {
            counter.innerText = Math.min(count + increment, target);
            setTimeout(() => animateCounter(), 1);
        }
    });
}

// Fungsi untuk validasi form
function validateForm() {
    const form = document.getElementById('contactForm');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;

        let isValid = true;

        // Validasi nama
        if (name.trim() === '') {
            showAlert('Nama lengkap harus diisi', 'danger');
            isValid = false;
        }

        // Validasi email
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            showAlert('Format email tidak valid', 'danger');
            isValid = false;
        }

        // Validasi subject
        if (subject.trim() === '') {
            showAlert('Subjek harus diisi', 'danger');
            isValid = false;
        }

        // Validasi message
        if (message.trim() === '') {
            showAlert('Pesan harus diisi', 'danger');
            isValid = false;
        }

        if (isValid) {
            showAlert('Pesan Anda telah berhasil dikirim! Kami akan segera merespons.', 'success');
            form.reset();
        }
    });
}

// Fungsi untuk menampilkan alert
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Menambahkan alert ke sebelum form
    const form = document.getElementById('contactForm');
    form.parentNode.insertBefore(alertDiv, form);

    // Menghapus alert setelah 5 detik
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Fungsi untuk back to top button
function setupBackToTop() {
    const backToTopButton = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTopButton.style.display = 'block';
        } else {
            backToTopButton.style.display = 'none';
        }
    });

    backToTopButton.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Fungsi untuk navbar scroll effect
function setupNavbarScroll() {
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

// Fungsi untuk smooth scrolling
function setupSmoothScrolling() {
    document.querySelectorAll('a.nav-link').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 70,
                    behavior: 'smooth'
                });

                // Tutup navbar mobile setelah mengklik tautan
                const navbarToggler = document.querySelector('.navbar-toggler');
                const navbarNav = document.querySelector('.navbar-collapse');

                if (navbarToggler && navbarNav.classList.contains('show')) {
                    navbarToggler.click();
                }
            }
        });
    });
}

// Fungsi untuk inisialisasi
function init() {
    displayNews();
    displayGallery();
    validateForm();
    setupBackToTop();
    setupNavbarScroll();
    setupSmoothScrolling();

    // Jalankan animasi counter ketika elemen terlihat di viewport
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    const statsSection = document.querySelector('.bg-primary');
    if (statsSection) {
        observer.observe(statsSection);
    }
}

// Inisialisasi ketika halaman dimuat
document.addEventListener('DOMContentLoaded', init);
