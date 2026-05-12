<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TEENS OF PINAESAAN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-purple: #6f42c1;
            --dark-purple: #4b2270;
            --soft-purple: #f3effb;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple));
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .login-card {
            background: white;
            border-radius: 30px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            position: relative;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -80px auto 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border: 4px solid var(--soft-purple);
        }

        .login-logo img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--dark-purple);
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            background-color: #fcfaff;
        }

        .form-control:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.1);
        }

        .btn-login {
            background: linear-gradient(45deg, var(--primary-purple), var(--dark-purple));
            color: white;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            border: none;
            width: 100%;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(111, 66, 193, 0.4);
            color: white;
        }

        .back-home {
            text-decoration: none;
            color: #888;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .back-home:hover {
            color: var(--primary-purple);
        }

        .bg-circle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: -1;
        }

        /* Style khusus untuk alert sesuai gambar yang kamu kirim */
        .alert-custom {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="bg-circle" style="width: 300px; height: 300px; top: -100px; right: -100px;"></div>
    <div class="bg-circle" style="width: 200px; height: 200px; bottom: -50px; left: -50px;"></div>

    <div class="container d-flex justify-content-center">
        <div class="login-card" data-aos="zoom-in">
            <div class="login-logo">
                <img src="assets/logotop.jpeg" alt="Logo">
            </div>

            <div class="text-center mb-4">
                <h4 class="fw-bold m-0" style="color: var(--dark-purple);">Selamat Datang</h4>
                <p class="text-muted small">Silakan login untuk akses dashboard</p>
            </div>

            <form action="proses_login.php" method="POST">
                
                <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
                    <div class="alert-custom">
                        Username atau kata sandi Anda salah!
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                            <i class="bi bi-person text-muted"></i>
                        </span>
                        <input type="text" name="username" class="form-control border-start-0" placeholder="Masukkan username" required style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0" style="border-radius: 12px 0 0 12px;">
                            <i class="bi bi-lock text-muted"></i>
                        </span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="Masukkan password" required style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <button type="submit" class="btn btn-login shadow-sm">Masuk Sekarang</button>
            </form>

            <div class="text-center mt-4">
                <a href="index.php" class="back-home">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>