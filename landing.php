<?php
session_start();

// If user is already logged in, redirect to map
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to MapExplorer - Premium Navigation</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=SF+Pro+Display:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-white: #ffffff;
            --off-white: #fafafa;
            --light-grey: #f5f5f7;
            --medium-grey: #e5e5e7;
            --accent-blue: #007aff;
            --accent-green: #34c759;
            --accent-purple: #af52de;
            --text-primary: #1d1d1f;
            --text-secondary: #6e6e73;
            --glass-white: rgba(255, 255, 255, 0.8);
            --glass-light: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 16px 64px rgba(0, 0, 0, 0.15);
            --shadow-glow: 0 0 20px rgba(0, 122, 255, 0.3);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'SF Pro Display', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--off-white) 0%, var(--light-grey) 50%, var(--medium-grey) 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(52, 199, 89, 0.03) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(0, 122, 255, 0.03) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(175, 82, 222, 0.02) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .header {
            background: var(--glass-white);
            backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--glass-border);
            padding: 16px 32px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: var(--shadow-soft);
        }
        
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 600;
            color: var(--text-primary);
            text-decoration: none;
            letter-spacing: -0.02em;
        }
        
        .logo i {
            margin-right: 12px;
            color: var(--accent-blue);
            font-size: 22px;
        }
        
        .auth-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            letter-spacing: -0.01em;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-secondary {
            background: var(--glass-light);
            color: var(--text-primary);
            border: 1px solid var(--glass-border);
        }
        
        .btn-secondary:hover {
            background: var(--primary-white);
            transform: translateY(-1px);
            box-shadow: var(--shadow-soft);
        }
        
        .btn-primary {
            background: var(--accent-blue);
            color: var(--primary-white);
            box-shadow: var(--shadow-soft);
        }
        
        .btn-primary:hover {
            background: #0056cc;
            transform: translateY(-1px);
            box-shadow: var(--shadow-medium), var(--shadow-glow);
        }
        
        .hero {
            padding: 120px 32px 80px;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        
        .hero-content {
            max-width: 700px;
            margin: 0 auto;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .hero h1 {
            font-size: 56px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 24px;
            letter-spacing: -0.04em;
            line-height: 1.1;
        }
        
        .hero-subtitle {
            font-size: 24px;
            color: var(--text-secondary);
            margin-bottom: 40px;
            font-weight: 400;
            letter-spacing: -0.02em;
            line-height: 1.4;
        }
        
        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }
        
        .btn-cta {
            padding: 16px 32px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 16px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 180px;
            justify-content: center;
        }
        
        .btn-cta.primary {
            background: var(--accent-blue);
            color: var(--primary-white);
            box-shadow: var(--shadow-medium);
        }
        
        .btn-cta.primary:hover {
            background: #0056cc;
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium), var(--shadow-glow);
        }
        
        .btn-cta.secondary {
            background: var(--glass-white);
            color: var(--text-primary);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(20px);
        }
        
        .btn-cta.secondary:hover {
            background: var(--primary-white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
            margin: 80px 0;
            padding: 0 32px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .feature {
            background: var(--glass-white);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 32px;
            text-align: center;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .feature:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-medium);
        }
        
        .feature:nth-child(1) { animation-delay: 0.1s; }
        .feature:nth-child(2) { animation-delay: 0.2s; }
        .feature:nth-child(3) { animation-delay: 0.3s; }
        
        .feature-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 28px;
            animation: float 3s ease-in-out infinite;
        }
        
        .feature:nth-child(1) .feature-icon {
            background: linear-gradient(135deg, var(--accent-blue), #0056cc);
            color: var(--primary-white);
            animation-delay: 0s;
        }
        
        .feature:nth-child(2) .feature-icon {
            background: linear-gradient(135deg, var(--accent-green), #28a745);
            color: var(--primary-white);
            animation-delay: 1s;
        }
        
        .feature:nth-child(3) .feature-icon {
            background: linear-gradient(135deg, var(--accent-purple), #8e44ad);
            color: var(--primary-white);
            animation-delay: 2s;
        }
        
        .feature h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 16px;
            letter-spacing: -0.02em;
        }
        
        .feature p {
            color: var(--text-secondary);
            line-height: 1.6;
            font-size: 16px;
        }
        
        .bottom-cta {
            text-align: center;
            padding: 80px 32px;
            background: var(--glass-white);
            backdrop-filter: blur(20px) saturate(180%);
            border-top: 1px solid var(--glass-border);
            margin-top: 80px;
        }
        
        .bottom-cta h2 {
            font-size: 36px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 16px;
            letter-spacing: -0.03em;
        }
        
        .bottom-cta p {
            font-size: 18px;
            color: var(--text-secondary);
            margin-bottom: 32px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 40px;
            }
            
            .hero-subtitle {
                font-size: 20px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .features {
                grid-template-columns: 1fr;
                gap: 24px;
                padding: 0 20px;
            }
            
            .auth-buttons {
                gap: 8px;
            }
            
            .btn {
                padding: 8px 16px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav">
            <a href="#" class="logo">
                <i class="fas fa-map-location-dot"></i>
                MapExplorer
            </a>
            <div class="auth-buttons">
                <a href="login.php" class="btn btn-secondary">Login</a>
                <a href="register.php" class="btn btn-primary">Sign Up</a>
            </div>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Explore the World with Premium Navigation</h1>
            <p class="hero-subtitle">Discover amazing places, save your favorites, and navigate with style using our premium mapping platform.</p>
            
            <div class="cta-buttons">
                <a href="register.php" class="btn-cta primary">
                    <i class="fas fa-rocket"></i>
                    Get Started Free
                </a>
                <a href="login.php" class="btn-cta secondary">
                    <i class="fas fa-sign-in-alt"></i>
                    Already have an account?
                </a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="feature">
            <div class="feature-icon">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <h3>Interactive Maps</h3>
            <p>Explore detailed, high-quality maps with smooth navigation and real-time updates. Discover new places with our intuitive interface.</p>
        </div>
        
        <div class="feature">
            <div class="feature-icon">
                <i class="fas fa-star"></i>
            </div>
            <h3>Save Favorites</h3>
            <p>Mark and save your favorite locations for quick access. Build your personal collection of special places you want to remember.</p>
        </div>
        
        <div class="feature">
            <div class="feature-icon">
                <i class="fas fa-route"></i>
            </div>
            <h3>Smart Directions</h3>
            <p>Get precise directions between any locations with optimized routes. Plan your journeys efficiently with our advanced routing system.</p>
        </div>
    </section>

    <section class="bottom-cta">
        <h2>Ready to Start Exploring?</h2>
        <p>Join thousands of users who are already discovering amazing places with MapExplorer.</p>
        <a href="register.php" class="btn-cta primary">
            <i class="fas fa-user-plus"></i>
            Create Your Account Now
        </a>
    </section>

    <script>
        // Add smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add entrance animations on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.feature').forEach(feature => {
            feature.style.animationPlayState = 'paused';
            observer.observe(feature);
        });
    </script>
</body>
</html>
