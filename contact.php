<?php
session_start();
include 'config.php';

$response = [];

// Handle AJAX POST untuk submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validasi
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }
    
    if (strlen($message) < 10) {
        echo json_encode(['status' => 'error', 'message' => 'Message must be at least 10 characters']);
        exit;
    }
    
    // Insert ke database - GUNAKAN contact_messages
    $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
    
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['status' => 'success', 'message' => 'Thank you! Your message has been sent successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to send message. Please try again.']);
    }
    
    mysqli_stmt_close($stmt);
    exit;
}

// Handle Delete Message
if (isset($_GET['delete']) && isset($_SESSION['username'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM contact_messages WHERE id_message = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['alert'] = ['type' => 'success', 'message' => 'Message deleted successfully!'];
    } else {
        $_SESSION['alert'] = ['type' => 'danger', 'message' => 'Failed to delete message.'];
    }
    mysqli_stmt_close($stmt);
    header("Location: contact.php");
    exit;
}

// Ambil semua pesan jika user sudah login - GUNAKAN contact_messages
$messages = [];
if (isset($_SESSION['username'])) {
    $query = "SELECT id_message, name, email, message, created_at FROM contact_messages ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $messages[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - Baskin Robbins</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-bottom: 50px;
        }
        .contact-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .section-header {
            color: white;
            margin: 40px 0 30px 0;
        }
        .brand-highlight {
            color: #ffd700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            height: 100%;
        }
        .info-card h4 {
            border-bottom: 2px solid rgba(255,255,255,0.3);
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .messages-table {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            transition: transform 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .navbar {
            background: rgba(0,0,0,0.9) !important;
            backdrop-filter: blur(10px);
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark navbar-expand-lg shadow-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-ice-cream fa-2x me-2"></i>
                <span class="fw-bold">Baskin Robbins</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-2"></i>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php"><i class="fas fa-envelope me-2"></i>Contact</a>
                    </li>
                    <?php if (isset($_SESSION['username'])): ?>
                        <li class="nav-item ms-3">
                            <span class="navbar-text text-light me-3">
                                <i class="fas fa-user-circle me-2"></i><?= htmlspecialchars($_SESSION['username']) ?>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a href="logout.php" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-3">
                            <a href="login.php" class="btn btn-light btn-sm me-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="register.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Alert Messages -->
        <?php if (isset($_SESSION['alert'])): ?>
            <div class="alert alert-<?= $_SESSION['alert']['type'] ?> alert-dismissible fade show mt-4 animate__animated animate__fadeInDown" role="alert">
                <i class="fas fa-<?= $_SESSION['alert']['type'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
                <?= $_SESSION['alert']['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>

        <!-- Contact Form Section -->
        <div class="section-header text-center animate__animated animate__fadeInDown">
            <h1 class="display-3 fw-bold">Get In <span class="brand-highlight">Touch</span></h1>
            <p class="lead">We'd love to hear from you! Send us a message and we'll respond as soon as possible.</p>
        </div>

        <div class="row justify-content-center mb-5 animate__animated animate__fadeInUp">
            <div class="col-lg-10">
                <div class="contact-card">
                    <div class="row g-0">
                        <!-- Contact Info -->
                        <div class="col-md-5">
                            <div class="info-card">
                                <h3 class="mb-4"><i class="fas fa-info-circle me-2"></i>Contact Information</h3>
                                
                                <div class="mb-4">
                                    <h5><i class="fas fa-map-marker-alt me-2"></i>Visit Us</h5>
                                    <p class="mb-0">123 Ice Cream Street<br>Sweet City, SC 12345</p>
                                </div>
                                
                                <div class="mb-4">
                                    <h5><i class="fas fa-phone me-2"></i>Call Us</h5>
                                    <p class="mb-0">(555) 123-ICECREAM<br>Available 10AM - 10PM Daily</p>
                                </div>
                                
                                <div class="mb-4">
                                    <h5><i class="fas fa-envelope me-2"></i>Email Us</h5>
                                    <p class="mb-0">hello@baskinrobbins.com<br>We reply within 24 hours</p>
                                </div>

                                <div class="mt-5">
                                    <h5 class="mb-3"><i class="fas fa-share-alt me-2"></i>Follow Us</h5>
                                    <div class="d-flex gap-3">
                                        <a href="#" class="text-white fs-4"><i class="fab fa-facebook"></i></a>
                                        <a href="#" class="text-white fs-4"><i class="fab fa-instagram"></i></a>
                                        <a href="#" class="text-white fs-4"><i class="fab fa-twitter"></i></a>
                                        <a href="#" class="text-white fs-4"><i class="fab fa-youtube"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Form -->
                        <div class="col-md-7">
                            <div class="p-5">
                                <h3 class="mb-4"><i class="fas fa-paper-plane me-2"></i>Send Us a Message</h3>
                                <form id="contactForm">
                                    <input type="hidden" name="ajax" value="1">
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Full Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Your Message</label>
                                        <textarea name="message" class="form-control" placeholder="Write your message here..." rows="5" required></textarea>
                                        <small class="text-muted">Minimum 10 characters</small>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </form>
                                <div id="notification" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages List Section (Only for Logged In Users) -->
        <?php if (isset($_SESSION['username'])): ?>
        <div class="row animate__animated animate__fadeInUp">
            <div class="col-12">
                <div class="messages-table">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="mb-0">
                            <i class="fas fa-inbox me-2 text-primary"></i>Incoming Messages
                            <span class="badge bg-primary ms-2"><?= count($messages) ?></span>
                        </h3>
                    </div>
                    
                    <?php if (!empty($messages)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="15%">Name</th>
                                        <th width="20%">Email</th>
                                        <th width="35%">Message</th>
                                        <th width="15%">Date</th>
                                        <th width="10%" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    foreach ($messages as $msg): 
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?= $no++ ?></td>
                                        <td>
                                            <i class="fas fa-user-circle text-primary me-2"></i>
                                            <?= htmlspecialchars($msg['name']) ?>
                                        </td>
                                        <td>
                                            <a href="mailto:<?= htmlspecialchars($msg['email']) ?>" class="text-decoration-none">
                                                <i class="fas fa-envelope me-2"></i>
                                                <?= htmlspecialchars($msg['email']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= htmlspecialchars(substr($msg['message'], 0, 50)) ?>
                                                <?= strlen($msg['message']) > 50 ? '...' : '' ?>
                                            </small>
                                        </td>
                                        <td>
                                            <small>
                                                <i class="fas fa-calendar me-1"></i>
                                                <?= date('d/m/Y', strtotime($msg['created_at'])) ?><br>
                                                <i class="fas fa-clock me-1"></i>
                                                <?= date('H:i', strtotime($msg['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-info btn-sm me-1" data-bs-toggle="modal" data-bs-target="#msgModal<?= $msg['id_message'] ?>" title="View Message">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="?delete=<?= $msg['id_message'] ?>" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete this message?')"
                                               title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal untuk setiap pesan -->
                                    <div class="modal fade" id="msgModal<?= $msg['id_message'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fas fa-envelope-open-text me-2"></i>
                                                        Message from <?= htmlspecialchars($msg['name']) ?>
                                                    </h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <strong><i class="fas fa-user me-2 text-primary"></i>Name:</strong>
                                                        <p class="ms-4"><?= htmlspecialchars($msg['name']) ?></p>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong><i class="fas fa-envelope me-2 text-primary"></i>Email:</strong>
                                                        <p class="ms-4">
                                                            <a href="mailto:<?= htmlspecialchars($msg['email']) ?>">
                                                                <?= htmlspecialchars($msg['email']) ?>
                                                            </a>
                                                        </p>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong><i class="fas fa-calendar me-2 text-primary"></i>Date & Time:</strong>
                                                        <p class="ms-4"><?= date('l, d F Y - H:i:s', strtotime($msg['created_at'])) ?></p>
                                                    </div>
                                                    <hr>
                                                    <div>
                                                        <strong><i class="fas fa-comment-dots me-2 text-primary"></i>Message:</strong>
                                                        <div class="ms-4 p-3 bg-light rounded mt-2">
                                                            <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <a href="mailto:<?= htmlspecialchars($msg['email']) ?>" class="btn btn-primary">
                                                        <i class="fas fa-reply me-2"></i>Reply via Email
                                                    </a>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center py-5">
                            <i class="fas fa-inbox fa-4x mb-3 d-block"></i>
                            <h5>No messages yet</h5>
                            <p class="mb-0">Messages from the contact form will appear here</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Back to Home Button -->
        <div class="text-center mt-5 mb-4">
            <a href="index.php" class="btn btn-light btn-lg shadow">
                <i class="fas fa-arrow-left me-2"></i>Back to Home
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center text-white mt-5 py-3" style="background: rgba(0,0,0,0.3);">
        <p class="mb-0">&copy; 2025 Baskin Robbins. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Handle Contact Form Submission with AJAX
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const notification = document.getElementById('notification');
        
        // Disable button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
        
        fetch('contact.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                notification.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown">
                        <i class="fas fa-check-circle me-2"></i>${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
                form.reset();
                
                // Reload halaman setelah 2 detik jika user login (untuk update list)
                <?php if (isset($_SESSION['username'])): ?>
                setTimeout(() => location.reload(), 2000);
                <?php endif; ?>
            } else {
                notification.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown">
                        <i class="fas fa-exclamation-triangle me-2"></i>${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
            }
            
            // Reset button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Message';
            
            // Auto hide notification after 5 seconds
            setTimeout(() => {
                const alerts = notification.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    alert.classList.remove('show');
                    setTimeout(() => alert.remove(), 150);
                });
            }, 5000);
        })
        .catch(error => {
            notification.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-times-circle me-2"></i>Network error. Please try again.
                </div>
            `;
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Message';
            console.error('Error:', error);
        });
    });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>