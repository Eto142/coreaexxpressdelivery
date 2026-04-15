<!doctype html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coreaexxpressdelivery Tracking</title>
    <!-- Dependencies -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    @stack('styles')
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        /* Global Reset & Base */
        body {
            margin: 0;
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background-color: #f9fafb;
        }
        
        /* Modern Clean Header */
        .main-header {
            background-color: #d8d4d1; /* Matched to the warm grey/beige from the reference image */
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 3rem;
            position: relative;
            z-index: 50;
        }

        .header-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #1a202c;
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.02em;
        }

        .header-logo .logo-icon {
            background-color: #ea580c; /* vibrant orange */
            color: white;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 1.1rem;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .header-link {
            text-decoration: none;
            color: #1a202c;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .header-link:hover {
            color: #ea580c;
        }

        .track-package-btn {
            background-color: white;
            color: #1a202c;
            text-decoration: none;
            padding: 0.7rem 1.5rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-left: 0.5rem;
        }

        .track-package-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Mobile Menu Setup */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #1a202c;
            cursor: pointer;
            padding: 0.5rem;
        }
        
        .mobile-nav-panel {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background-color: #d8d4d1;
            padding: 1rem 2rem 2rem;
            flex-direction: column;
            gap: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
            border-top: 1px solid rgba(0,0,0,0.05);
        }

        @media(max-width: 768px) {
            .header-nav {
                display: none; /* Desktop nav off */
            }
            .mobile-menu-btn {
                display: block; /* Hamburger on */
            }
            .main-header {
                padding: 1rem 1.5rem;
            }
            .mobile-nav-panel.open {
                display: flex;
            }
            .mobile-nav-panel .track-package-btn {
                margin-left: 0;
                text-align: center;
                display: block;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="main-header">
        <a href="{{ url('/') }}" class="header-logo">
            <div class="logo-icon"><i class="fas fa-cube"></i></div>
            Coreaexxpressdelivery
        </a>
        
        <!-- Desktop Nav -->
        <nav class="header-nav">
            <a href="{{ url('/') }}#how-it-works" class="header-link">How It Works</a>
            <a href="{{ url('/') }}#contact" class="header-link">Contact</a>
            <a href="{{ url('/') }}#faq" class="header-link">FAQ</a>
            <a href="{{ url('/track-now') }}" class="track-package-btn">Track Package</a>
        </nav>

        <!-- Mobile Toggle Button -->
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Mobile Nav Panel -->
        <div class="mobile-nav-panel" id="mobileNavPanel">
            <a href="{{ url('/') }}#how-it-works" class="header-link mobile-link">How It Works</a>
            <a href="{{ url('/') }}#contact" class="header-link mobile-link">Contact</a>
            <a href="{{ url('/') }}#faq" class="header-link mobile-link">FAQ</a>
            <a href="{{ url('/track-now') }}" class="track-package-btn">Track Package</a>
        </div>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileNavPanel = document.getElementById('mobileNavPanel');
            const mobileLinks = document.querySelectorAll('.mobile-link');
            
            // Toggle menu
            mobileMenuBtn.addEventListener('click', function() {
                mobileNavPanel.classList.toggle('open');
                const icon = mobileMenuBtn.querySelector('i');
                if (mobileNavPanel.classList.contains('open')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });

            // Close menu when a link is clicked
            mobileLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileNavPanel.classList.remove('open');
                    const icon = mobileMenuBtn.querySelector('i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                });
            });
        });
    </script>