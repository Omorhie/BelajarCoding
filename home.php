<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EduCoding</title>
    <style>

        html {
            scroll-behavior: smooth;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fa;
            overflow-x: hidden;
        }

        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: #211C84;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
        }

        .logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .nav-links a:hover {
            text-shadow: 0 0 10px white, 0 0 20px white;
        }

        .hero {
            padding: 100px 20px 50px;
            text-align: center;
            background: #211C84;
            color: white;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 1.1rem;
        }

        .announcement {
            max-width: 900px;
            margin: 40px auto;
            padding: 15px;
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            border-radius: 5px;
        }

 .info-section {
        max-width: 1100px;
        margin: 40px auto;
        text-align: center;
        padding: 20px;
    }

    .info-section h2 {
        font-size: 2rem;
        margin-bottom: 20px;
        color: #211C84;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .info-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .info-card img {
        width: 100%;
        border-radius: 10px;
        margin-bottom: 15px;
    }

    .info-card h3 {
        color: #0077ff;
        margin-bottom: 10px;
    }

    .info-card p {
        color: #555;
        font-size: 0.95rem;
        line-height: 1.4;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
 
        .materi-section {
            max-width: 900px;
            margin: 40px auto;
        }

        .materi-section h2 {
            padding-bottom: 10px;
            color: #211C84;
            text-align: center;
            
        }

        .materi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .materi-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .materi-card img {
            max-width: 100%;
            border-radius: 8px;
        }

        .materi-card h3 {
            color: #0077ff;
        }

        .materi-card a {
            display: inline-block;
            padding: 8px 15px;
            background: #0077ff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .stats {
            max-width: 900px;
            margin: 40px auto;
            display: flex;
            gap: 20px;
        }

        .stat-box {
            flex: 1;
            background: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .stat-box h2 {
            color: #0077ff;
        }

  .faqs-section {
        max-width: 900px;
        margin: 50px auto;
        padding: 20px;
    }

    .faqs-section h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #211C84;
    }

    .accordion-item {
        background: white;
        border-radius: 8px;
        margin-bottom: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        overflow: hidden;
        transition: box-shadow 0.3s ease;
    }

    .accordion-item:hover {
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    .accordion-header {
        width: 100%;
        background: #f8f9fa;
        border: none;
        outline: none;
        padding: 15px 20px;
        text-align: left;
        font-size: 1rem;
        font-weight: bold;
        color: #333;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .accordion-header:hover {
        background: #ececec;
    }

    .accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease, padding 0.4s ease;
        background: white;
        padding: 0 20px;
    }

    .accordion-content p {
        padding: 15px 0;
        color: #555;
    }

    .accordion-item.active .accordion-content {
        max-height: 200px;
        padding: 0 20px 15px;
    }

    .accordion-item.active .accordion-header span {
        transform: rotate(45deg);
    }

    .accordion-header span {
        font-size: 1.5rem;
        transition: transform 0.3s ease;
    }

        .announcement {
            padding: 20px;
            background: #fff7e6;
            border-left: 6px solid #f59e0b;
            border-radius: 10px;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
        }

.schedule-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    margin-bottom: 40px;
    max-width: 900px;
    margin: auto;
}

.schedule-card h2 {
    margin-bottom: 15px;
    color: #2563eb;
}

.schedule-item {
    padding: 12px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.schedule-item:last-child {
    border-bottom: none;
}

.schedule-date {
    color: #4f46e5;
    font-weight: bold;
}

@media (max-width: 600px) {
    .schedule-card {
        padding: 15px;
    }

    .schedule-item {
        flex-direction: column;
        align-items: flex-start;
    }

    .schedule-date {
        font-size: 0.9rem;
    }
}


.testimoni {
  max-width: 900px;
  margin: 40px auto;
  padding: 0 15px;
}

.testimoni h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #211C84;
}

.testimoni-list {
  display: flex;
  flex-wrap: wrap;
  gap: 25px;
  justify-content: center;
}

.testimoni-list blockquote {
  background: white;
  padding: 20px 25px;
  border-radius: 12px;
  box-shadow: 0 3px 12px rgba(0,0,0,0.1);
  max-width: 280px;
  font-style: italic;
  color: #555;
  position: relative;
}

.testimoni-list blockquote cite {
  display: block;
  margin-top: 15px;
  font-style: normal;
  font-weight: 600;
  color: #0077ff;
  text-align: right;
}

.footer {
    background: #211C84;
    color: white;
    padding: 30px 20px;
    margin-top: 50px;
}

.footer-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 20px;
}

.footer-section {
    flex: 1;
    min-width: 250px;
}

.footer-section h3, .footer-section h4 {
    margin-bottom: 10px;
}

.footer-section p {
    color: #ddd;
    line-height: 1.6;
}

.footer-section ul {
    list-style: none;
    padding: 0;
    line-height: 1.8;
}

.footer-section ul li a {
    color: #fff;
    text-decoration: none;
    transition: color 0.3s;
}

.footer-section ul li a:hover {
    color: #00c3ff;
}

.footer hr {
    margin: 20px 0;
    border: 0;
    height: 1px;
    background: rgba(255,255,255,0.2);
}

.footer-bottom {
    text-align: center;
    font-size: 0.9rem;
    color: #ccc;
}

.nav-links a.active {
    color: #00c3ff;
    text-shadow: 0 0 10px #00c3ff, 0 0 20px #00c3ff;
}

.menu-toggle {
  display: none;
  flex-direction: column;
  cursor: pointer;
}

.menu-toggle span {
  background: white;
  height: 3px;
  width: 25px;
  margin: 4px 0;
  transition: 0.3s;
}

.menu-toggle span {
  transition: 0.3s;
}

.materi-card a{
    background: #0077ff;
    transition: all 300ms;
}

.materi-card a:hover{
    background: #211C84;
}



@media (max-width: 768px) {
  .nav-links {
    display: none;
    flex-direction: column;
    position: absolute;
    top: 70px;
    right: 0;
    background: #211C84;
    width: 200px;
    padding: 20px;
    border-radius: 0 0 10px 10px;
  }

  .nav-links.active {
    display: flex;
  }

  .menu-toggle {
    display: flex;
  }
}



@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        text-align: center;
    }
}


    </style>
</head>
<body>

<nav>
    <div class="logo">EduCoding</div>
    <div class="menu-toggle" id="menu-toggle">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <div class="nav-links" id="nav-links">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#faq">FAQ</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>


<!-- Hero Section -->
<div id="home" class="hero">
    <h1>Selamat Datang, <?php echo $_SESSION['user']; ?> 🎉</h1>
    <p>Belajar, Berlatih, dan Raih impian coding-mu 🚀</p>
</div>

<!-- Pengumuman -->
    <div class="announcement">
        📢 <span>Update terbaru: Materi JavaScript DOM sudah tersedia! Yuk cek sekarang!</span>
    </div>

    <!-- Jadwal -->
    <div class="schedule-card">
        <h2>📅 Jadwal Kegiatan</h2>
        <div class="schedule-item">
            <span>Workshop HTML & CSS untuk Pemula</span>
            <span class="schedule-date">15 Agustus 2025</span>
        </div>
        <div class="schedule-item">
            <span>Live Coding Session: Website Portfolio</span>
            <span class="schedule-date">20 Agustus 2025</span>
        </div>
        <div class="schedule-item">
            <span>Quiz JavaScript Tingkat Dasar</span>
            <span class="schedule-date">25 Agustus 2025</span>
        </div>
    </div>

<!-- Info Tentang Website -->
<div id="about" class="info-section">
    <h2>Tentang EduCoding</h2>
    <div class="info-grid">
        <div class="info-card">
            <h3>Belajar Coding dari Nol</h3>
            <p>Materi pembelajaran disusun untuk pemula hingga mahir, mulai dari HTML, CSS, JavaScript, hingga framework populer.</p>
        </div>
        <div class="info-card">
            <h3>Komunitas Aktif</h3>
            <p>Bergabunglah dengan komunitas belajar kami untuk berdiskusi, berbagi tips, dan memecahkan masalah bersama.</p>
        </div>
        <div class="info-card">
            <h3>Sertifikat Penyelesaian</h3>
            <p>Dapatkan sertifikat resmi setelah menyelesaikan materi dan quiz sebagai bukti pencapaian kamu.</p>
        </div>
    </div>
</div>

<!-- Daftar Materi -->
<div class="materi-section">
    <h2>Materi EduCoding</h2>
    <div class="materi-grid">
        <div class="materi-card">
            <h3>Kelas Interaktif</h3>
            <p>Ikuti kelas live coding bersama mentor berpengalaman secara online.</p>
            <a href="">Lean more</a>
        </div>
        <div class="materi-card">
            <h3>Project Based Learning</h3>
            <p>Belajar sambil membuat project nyata seperti website, game, dan aplikasi.</p>
            <a href="">Lean more</a>

        </div>
        <div class="materi-card">
            <h3>Forum Diskusi</h3>
            <p>Bertanya dan berbagi pengalaman dengan sesama coder di forum komunitas.</p>
            <a href="">Lean more</a>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="stats">
    <div class="stat-box">
        <h2>0</h2>
        <p>Materi</p>
    </div>
    <div class="stat-box">
        <h2>0</h2>
        <p>Pengguna</p>
    </div>
    <div class="stat-box">
        <h2>0%</h2>
        <p>Pengguna Puas</p>
    </div>
</div>

<div id="faq" class="faqs-section">
    <h2>Frequently Asked Questions</h2>
    <div class="accordion">
        <div class="accordion-item">
            <button class="accordion-header">Apa itu EduCoding? <span>+</span></button>
            <div class="accordion-content">
                <p>EduCoding adalah platform pembelajaran coding online yang menyediakan materi, quiz, dan komunitas untuk membantu kamu menjadi programmer handal.</p>
            </div>
        </div>
        <div class="accordion-item">
            <button class="accordion-header">Apakah semua materi gratis? <span>+</span></button>
            <div class="accordion-content">
                <p>Beberapa materi gratis, namun untuk fitur lanjutan dan kelas premium, kamu perlu berlangganan paket tertentu.</p>
            </div>
        </div>
        <div class="accordion-item">
            <button class="accordion-header">Bagaimana cara mendapatkan sertifikat? <span>+</span></button>
            <div class="accordion-content">
                <p>Kamu bisa mendapatkan sertifikat setelah menyelesaikan seluruh materi dan lulus quiz dengan nilai minimal 80.</p>
            </div>
        </div>
    </div>
</div>

    <!-- Testimoni -->
<section id="testimoni" class="testimoni">
  <h2>Testimoni Pengguna</h2>
  <div class="testimoni-list">
    <blockquote>
      "EduCoding membuat belajar coding jadi mudah dan menyenangkan!"
      <cite>- Rina, Pelajar</cite>
    </blockquote>
    <blockquote>
      "Materi lengkap dan videonya sangat membantu saya memahami konsep."
      <cite>- Budi, Mahasiswa</cite>
    </blockquote>
    <blockquote>
      "Quiz interaktif bikin saya lebih semangat belajar!"
      <cite>- Sari, Developer Pemula</cite>
    </blockquote>
  </div>
</section>

</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        
        <div class="footer-section">
            <h3>EduCoding</h3>
            <p>
                Platform belajar coding online yang interaktif, lengkap, dan menyenangkan.
                Mulai dari HTML, CSS, JavaScript, hingga framework populer.
            </p>
        </div>

        <div class="footer-section">
            <h4>Navigasi</h4>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Materi</a></li>
                <li><a href="#">Quiz</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4>Kontak</h4>
            <p>📧 email@educoding.com</p>
            <p>📱 +62 812-3456-7890</p>
            <p>🏢 Jakarta, Indonesia</p>
        </div>
    </div>

    <hr>
    <p class="footer-bottom">&copy; 2025 EduCoding. All Rights Reserved.</p>
</footer>


</body>

<script>
   const accordions = document.querySelectorAll(".accordion-item");

    accordions.forEach(item => {
        const header = item.querySelector(".accordion-header");
        header.addEventListener("click", () => {
            // Tutup semua yang lain
            accordions.forEach(acc => {
                if (acc !== item) {
                    acc.classList.remove("active");
                }
            });
            item.classList.toggle("active");
        });
    });

     const sections = document.querySelectorAll("section, .hero, .info-section, .faqs-section");
    const navLinks = document.querySelectorAll(".nav-links a");

    window.addEventListener("scroll", () => {
        let current = "";
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 100;
            const sectionHeight = section.clientHeight;
            if (pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
                current = section.getAttribute("id");
            }
        });

        navLinks.forEach(link => {
            link.classList.remove("active");
            if (link.getAttribute("href") === `#${current}`) {
                link.classList.add("active");
            }
        });
    });

        // Toggle hamburger menu
    const menuToggle = document.getElementById("menu-toggle");
    const navLinksMenu = document.getElementById("nav-links");

    menuToggle.addEventListener("click", () => {
        navLinksMenu.classList.toggle("active");
        menuToggle.classList.toggle("open");
    });
</script>
</html>
