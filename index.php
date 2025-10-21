<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Baskin Robbins - Ice Cream Paradise</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="Acces/CSS/ClassforCSS.css">
</head>

<body>
    <!-- ===== HEADER & NAVBAR ===== -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
            <div class="container">
                <a class="navbar-brand" href="#Home">
                    <img src="Foto/Logo.png" alt="Baskin Robbins Logo" class="nav-logo rounded-pill">
                    <span class="brand-text">Baskin Robbins</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="#Home"><i class="fas fa-home me-2"></i>Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#Services"><i class="fas fa-ice-cream me-2"></i>Our Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#About"><i class="fas fa-info-circle me-2"></i>About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#Contact"><i class="fas fa-envelope me-2"></i>Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- ===== SECTION: HOME (FULLSCREEN CAROUSEL) ===== -->
    <section id="Home" class="hero-section">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>
            
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="carousel-image" style="background-image: url('Foto/Ruko.png');"></div>
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption animate__animated animate__fadeInUp">
                        <h1 class="display-3 fw-bold">Welcome to <span class="brand-highlight">Baskin Robbins</span></h1>
                        <p class="lead">31 Flavors of Happiness! Discover your favorite ice cream experience.</p>
                        <div class="hero-buttons mt-4">
                            <a href="#Services" class="btn btn-primary btn-lg me-3"><i class="fas fa-ice-cream me-2"></i>Explore Menu</a>
                            <a href="#About" class="btn btn-outline-light btn-lg"><i class="fas fa-play-circle me-2"></i>Our Story</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="carousel-image" style="background-image: url('Foto/ruko2.webp');"></div>
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption animate__animated animate__fadeInUp">
                        <h1 class="display-3 fw-bold">Premium <span class="brand-highlight">Ice Cream</span></h1>
                        <p class="lead">Made with the finest ingredients for the ultimate taste experience.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="carousel-image" style="background-image: url('Foto/ruko3.jpg');"></div>
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption animate__animated animate__fadeInUp">
                        <h1 class="display-3 fw-bold">Sweet <span class="brand-highlight">Moments</span></h1>
                        <p class="lead">Create unforgettable memories with every scoop.</p>
                    </div>
                </div>
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        
        <!-- Floating Elements -->
        <div class="floating-elements">
            <div class="floating-icecream">🍦</div>
            <div class="floating-sprinkle">✨</div>
            <div class="floating-heart">❤️</div>
        </div>
    </section>

    <!-- ===== SECTION: SERVICES ===== -->
    <section id="Services" class="services-section">
        <div class="section-header">
            <div class="container text-center">
                <h1 class="display-4 fw-bold section-title">Our <span class="brand-highlight">Menu</span></h1>
                <p class="lead section-subtitle">Discover our delicious ice cream creations that will melt your heart</p>
                <div class="header-divider"></div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="menu-card animate__animated">
                        <div class="card-icon">
                        </div>
                        <div class="img-hover-zoom">
                            <img class="rounded-3" src="Foto/3.png" alt="Ice Cream Cup">
                        </div>
                        <div class="card-content">
                            <h3>Cup Delight</h3>
                            <p>Creamy ice cream served in our signature cup with your choice of toppings</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="menu-card animate__animated">
                        <div class="card-icon">
                        </div>
                        <div class="img-hover-zoom">
                            <img class="rounded-3" src="Foto/1.png" alt="Ice Cream Cone">
                        </div>
                        <div class="card-content">
                            <h3>Classic Cone</h3>
                            <p>Traditional cone filled with your favorite flavors and crispy wafer</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="menu-card animate__animated">
                        <div class="card-icon">
                        </div>
                        <div class="img-hover-zoom">
                            <img class="rounded-3" src="Foto/2.png" alt="Ice Cream Sundaes">
                        </div>
                        <div class="card-content">
                            <h3>Royal Sundae</h3>
                            <p>Decadent sundae with premium toppings, whipped cream, and cherry</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION: ABOUT ===== -->
    <section id="About" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-content animate__animated">
                        <h1 class="display-5 fw-bold">About <span class="brand-highlight">Baskin Robbins</span></h1>
                        <p class="lead">When you think of ice cream, Baskin-Robbins® is the brand that immediately comes to mind.</p>
                        <p>Founded in 1945, Baskin-Robbins is the world's largest chain of ice cream specialty shops, known for its iconic 31 Flavors® concept. Our mission is to make every day special by providing high-quality, innovative ice cream experiences.</p>
                        
                        <div class="features-list">
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span>31 Famous Flavors</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Premium Ingredients</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Family-Friendly Environment</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Customizable Treats</span>
                            </div>
                        </div>
                        
                        <button class="btn btn-primary btn-lg mt-4">
                            <i class="fas fa-history me-2"></i>Learn Our Story
                        </button>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="chart-container animate__animated">
                        <h3 class="text-center mb-4"><i class="fas fa-chart-bar me-2"></i>Flavor Popularity</h3>
                        <div class="chart-wrapper">
                            <canvas id="myChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SECTION: CONTACT ===== -->
    <section id="Contact" class="contact-section">
        <div class="container">
            <div class="section-header text-center">
                <h1 class="display-4 fw-bold section-title">Get In <span class="brand-highlight">Touch</span></h1>
                <p class="lead section-subtitle">We'd love to hear from you! Send us a message and we'll respond as soon as possible.</p>
                <div class="header-divider"></div>
            </div>
            
            <div class="row justify-content-center mt-5">
                <div class="col-lg-8">
                    <div class="contact-card">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="contact-info">
                                    <h4><i class="fas fa-map-marker-alt me-2"></i>Visit Us</h4>
                                    <p>123 Ice Cream Street<br>Sweet City, SC 12345</p>
                                    
                                    <h4><i class="fas fa-phone me-2"></i>Call Us</h4>
                                    <p>(555) 123-ICECREAM<br>Available 10AM - 10PM</p>
                                    
                                    <h4><i class="fas fa-envelope me-2"></i>Email Us</h4>
                                    <p>hello@baskinrobbins.com<br>We reply within 24 hours</p>
                                    
                                    <div class="social-links mt-4">
                                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                        <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <form class="contact-form">
                                    <div class="form-group">
                                        <label class="form-label">Your Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control" placeholder="Enter your name" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" placeholder="Enter your email" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Your Message</label>
                                        <textarea class="form-control" placeholder="Write your message here..." rows="5" required></textarea>
                                    </div>
                                    
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-lg px-5">
                                            <i class="fas fa-paper-plane me-2"></i>Send Message
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 text-center text-lg-start">
                    <img src="Foto/Logo.png" alt="Baskin Robbins Logo" class="footer-logo">
                    <p class="brand-tagline">31 Flavors of Happiness</p>
                </div>
                
                <div class="col-lg-4 text-center">
                    <p class="mb-0">&copy; 2025 Baskin Robbins. All Rights Reserved.</p>
                    <p class="small">Made with ❤️ and 🍦</p>
                </div>
                
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="footer-social">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart JS -->
    <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Chocolate', 'Vanilla', 'Strawberry', 'Mint Chip', 'Cookies & Cream', 'Butter Pecan'],
                datasets: [{
                    label: '# of Votes',
                    data: [18, 16, 14, 12, 10, 8],
                    backgroundColor: [
                        '#D70060',
                        '#0047AB', 
                        '#FF6B8B',
                        '#98FB98',
                        '#D2B48C',
                        '#DAA520'
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        },
                        ticks: {
                            color: '#333'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#333'
                        }
                    }
                }
            }
        });

        // Back to top button
        const backToTop = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Animation on scroll
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.animate__animated');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('animate__fadeInUp');
                }
            });
        };

        window.addEventListener('scroll', animateOnScroll);
        animateOnScroll(); // Initial check
    </script>
</body>
</html>