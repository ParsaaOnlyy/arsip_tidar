<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Arsip Surat Terminal Tidar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #fef3c7 0%, #fee2e2 50%, #fef3c7 100%);
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #f59e0b 100%);
            box-shadow: 0 8px 30px rgba(220, 38, 38, 0.3);
            padding: 1rem 0;
            border-bottom: 4px solid #fbbf24;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
        }

        .brand-icon {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            padding: 0.5rem 0.75rem;
            border-radius: 12px;
            font-size: 1.8rem;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        .btn-upload-nav {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border: none;
            color: #7c2d12;
            font-weight: 700;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-upload-nav:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.5);
            color: white;
        }

        .container-custom {
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .footer {
            background: linear-gradient(135deg, #1f2937 0%, #374151 100%);
            color: white;
            padding: 2rem 0;
            margin-top: 4rem;
            border-top: 4px solid #fbbf24;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: #fbbf24;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
        }

        .footer-link {
            color: #d1d5db;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .footer-link:hover {
            color: #fbbf24;
            transform: translateY(-2px);
        }

        .footer-info {
            color: #9ca3af;
            font-size: 0.9rem;
            margin-top: 1rem;
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid #4b5563;
        }

        .navbar-toggler {
            border: 2px solid #fbbf24;
            padding: 0.5rem;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(251, 191, 36, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .navbar-collapse {
            justify-content: flex-end;
        }

        /* Logo styling */
.navbar-brand {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.navbar-brand img {
    width: 45px;
    height: 45px;
    object-fit: contain;
    background: white;
    padding: 5px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

/* Alternatif jika logo memiliki background transparan */
.navbar-brand img.transparent-logo {
    width: 45px;
    height: 45px;
    object-fit: contain;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
}

/* Untuk layar mobile */
@media (max-width: 768px) {
    .navbar-brand img {
        width: 35px;
        height: 35px;
    }
    
    .navbar-brand span {
        font-size: 1rem;
    }
}

        /* Decorative elements */
        .bg-decoration {
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
            pointer-events: none;
        }

        .decoration-1 {
            background: radial-gradient(circle, #dc2626 0%, transparent 70%);
            top: -100px;
            left: -100px;
        }

        .decoration-2 {
            background: radial-gradient(circle, #f59e0b 0%, transparent 70%);
            bottom: -100px;
            right: -100px;
        }

        .decoration-3 {
            background: radial-gradient(circle, #dc2626 0%, transparent 70%);
            top: 50%;
            right: -150px;
            width: 400px;
            height: 400px;
        }

        /* Breadcrumb custom */
        .breadcrumb-custom {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 2px solid #fee2e2;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-custom a {
            color: #dc2626;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .breadcrumb-custom a:hover {
            color: #f59e0b;
        }

        .breadcrumb-custom .active {
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.2rem;
            }

            .brand-icon {
                font-size: 1.5rem;
                padding: 0.4rem 0.6rem;
            }

            .btn-upload-nav {
                padding: 0.6rem 1.5rem;
                font-size: 0.9rem;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }

            .footer-links {
                flex-direction: column;
                gap: 1rem;
            }
        }

                /* Logo styling */
.footer-brand {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.footer-brand img {
    width: 45px;
    height: 45px;
    object-fit: contain;
    background: white;
    padding: 5px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

/* Alternatif jika logo memiliki background transparan */
.footer-brand img.transparent-logo {
    width: 45px;
    height: 45px;
    object-fit: contain;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
}

/* Untuk layar mobile */
@media (max-width: 768px) {
    .footer-brand img {
        width: 35px;
        height: 35px;
    }
    
    .footer-brand span {
        font-size: 1rem;
    }
}

        /* Loading animation */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #dc2626 0%, #f59e0b 50%, #dc2626 100%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .page-loader.active {
            opacity: 1;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }
    </style>
</head>
<body>
    <!-- Loading bar -->
    <div class="page-loader" id="pageLoader"></div>

    <!-- Background decorations -->
    <div class="bg-decoration decoration-1"></div>
    <div class="bg-decoration decoration-2"></div>
    <div class="bg-decoration decoration-3"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a href="{{ route('documents.index') }}" class="navbar-brand">
                <img src="{{ asset('tidar_logo.png') }}" alt="Logo" class="brand-icon">
                <span>Arsip Surat Terminal Tidar</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto">
                    <a href="{{ route('documents.create') }}" class="btn btn-upload-nav">
                        <span>📤</span>
                        <span>Upload Dokumen</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container container-custom" style="position: relative; z-index: 1;">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <img src="{{ asset('tidar_logo.png') }}" alt="Logo" class="brand-icon">
                    <span>Arsip Surat Terminal Tidar</span>
                </div>
                <div class="footer-links">
                    <a href="{{ route('documents.index') }}" class="footer-link">📋 Dokumen</a>
                    <a href="{{ route('documents.create') }}" class="footer-link">📤 Upload</a>
                    <a href="{{ route('admin.logout') }}" class="footer-link">🚫 Logout</a>
                </div>
            </div>
            <div class="footer-info">
                <p>&copy; {{ date('Y') }} Terminal Tidar. Sistem Arsip Digital yang Aman dan Terpercaya.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show loading bar on page transitions
        document.addEventListener('DOMContentLoaded', function() {
            const loader = document.getElementById('pageLoader');
            
            // Show loader on link clicks
            document.querySelectorAll('a:not([target="_blank"])').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.href && !this.href.includes('#')) {
                        loader.classList.add('active');
                    }
                });
            });

            // Show loader on form submits
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    loader.classList.add('active');
                });
            });

            // Hide loader when page is fully loaded
            window.addEventListener('load', function() {
                loader.classList.remove('active');
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>