<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cotizador</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/forms.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/utilities.css'); ?>">
    
    <!-- Estilos específicos del login -->
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 25%, #0f3460 50%, #533483 75%, #e94560 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Fondo extraordinario con elementos de construcción */
        .extraordinary-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 107, 53, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(135, 206, 235, 0.1) 0%, transparent 50%);
        }
        
        /* Elementos de construcción flotantes */
        .construction-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        
        /* Grúas en el fondo */
        .background-crane {
            position: absolute;
            bottom: 0;
            right: 10%;
            width: 80px;
            height: 200px;
            opacity: 0.3;
            animation: craneFloat 15s ease-in-out infinite;
        }
        
        .crane-tower-bg {
            width: 8px;
            height: 150px;
            background: linear-gradient(to top, #FFD700, #FFA500);
            position: absolute;
            left: 36px;
            bottom: 0;
            border-radius: 2px;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
        }
        
        .crane-boom-bg {
            width: 60px;
            height: 4px;
            background: linear-gradient(to right, #FFD700, #FFA500);
            position: absolute;
            top: 20px;
            left: 20px;
            transform-origin: left center;
            animation: boomFloat 8s ease-in-out infinite;
        }
        
        /* Excavadoras en el fondo */
        .background-excavator {
            position: absolute;
            bottom: 0;
            left: 5%;
            width: 60px;
            height: 40px;
            opacity: 0.2;
            animation: excavatorFloat 20s linear infinite;
        }
        
        .excavator-body-bg {
            width: 40px;
            height: 25px;
            background: linear-gradient(45deg, #FF6B35, #FF8C42);
            border-radius: 3px;
            position: relative;
            box-shadow: 0 2px 10px rgba(255, 107, 53, 0.2);
        }
        
        .excavator-arm-bg {
            width: 30px;
            height: 4px;
            background: #FF6B35;
            position: absolute;
            top: 10px;
            right: -25px;
            transform-origin: left center;
            animation: armFloat 6s ease-in-out infinite;
        }
        
        /* Edificios en construcción */
        .background-building {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: 200px;
            opacity: 0.15;
            animation: buildingPulse 10s ease-in-out infinite;
        }
        
        .building-structure {
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, #696969, #A9A9A9);
            position: relative;
            border-radius: 3px 3px 0 0;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
        }
        
        .building-floors-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        .floor-bg {
            height: 25px;
            background: rgba(220, 220, 220, 0.8);
            margin-bottom: 1px;
            border: 1px solid rgba(192, 192, 192, 0.5);
            position: relative;
            animation: floorGlow 3s ease-in-out infinite;
        }
        
        .floor-bg:nth-child(1) { animation-delay: 0s; }
        .floor-bg:nth-child(2) { animation-delay: 0.5s; }
        .floor-bg:nth-child(3) { animation-delay: 1s; }
        .floor-bg:nth-child(4) { animation-delay: 1.5s; }
        .floor-bg:nth-child(5) { animation-delay: 2s; }
        .floor-bg:nth-child(6) { animation-delay: 2.5s; }
        .floor-bg:nth-child(7) { animation-delay: 3s; }
        .floor-bg:nth-child(8) { animation-delay: 3.5s; }
        
        /* Partículas de construcción */
        .construction-particles {
            position: absolute;
            width: 100%;
            height: 100%;
        }
        
        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: particleFloat 4s ease-in-out infinite;
        }
        
        .particle:nth-child(1) { left: 10%; top: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { left: 20%; top: 40%; animation-delay: 1s; }
        .particle:nth-child(3) { left: 30%; top: 60%; animation-delay: 2s; }
        .particle:nth-child(4) { left: 40%; top: 30%; animation-delay: 3s; }
        .particle:nth-child(5) { left: 50%; top: 50%; animation-delay: 4s; }
        .particle:nth-child(6) { left: 60%; top: 25%; animation-delay: 5s; }
        .particle:nth-child(7) { left: 70%; top: 45%; animation-delay: 6s; }
        .particle:nth-child(8) { left: 80%; top: 35%; animation-delay: 7s; }
        .particle:nth-child(9) { left: 90%; top: 55%; animation-delay: 8s; }
        
        /* Efectos de luz */
        .light-effects {
            position: absolute;
            width: 100%;
            height: 100%;
        }
        
        .light-beam {
            position: absolute;
            width: 2px;
            height: 100px;
            background: linear-gradient(to bottom, rgba(255, 215, 0, 0.8), transparent);
            animation: lightSweep 6s ease-in-out infinite;
        }
        
        .light-beam:nth-child(1) {
            left: 15%;
            top: 0;
            animation-delay: 0s;
        }
        
        .light-beam:nth-child(2) {
            left: 35%;
            top: 0;
            animation-delay: 2s;
        }
        
        .light-beam:nth-child(3) {
            left: 55%;
            top: 0;
            animation-delay: 4s;
        }
        
        .light-beam:nth-child(4) {
            left: 75%;
            top: 0;
            animation-delay: 6s;
        }
        
        /* Olas de energía */
        .energy-waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: linear-gradient(to top, rgba(255, 107, 53, 0.1), transparent);
            animation: energyPulse 8s ease-in-out infinite;
        }
        
        /* Animaciones keyframes */
        @keyframes craneFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }
        
        @keyframes boomFloat {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(15deg); }
        }
        
        @keyframes excavatorFloat {
            0% { left: -100px; }
            100% { left: calc(100vw + 100px); }
        }
        
        @keyframes armFloat {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(-20deg); }
        }
        
        @keyframes buildingPulse {
            0%, 100% { transform: scale(1); opacity: 0.15; }
            50% { transform: scale(1.05); opacity: 0.25; }
        }
        
        @keyframes floorGlow {
            0%, 100% { box-shadow: 0 0 5px rgba(255, 215, 0, 0.3); }
            50% { box-shadow: 0 0 15px rgba(255, 215, 0, 0.6); }
        }
        
        @keyframes particleFloat {
            0%, 100% {
                opacity: 0;
                transform: translateY(0) scale(0);
            }
            50% {
                opacity: 1;
                transform: translateY(-50px) scale(1);
            }
        }
        
        @keyframes lightSweep {
            0%, 100% {
                opacity: 0;
                transform: translateY(-100px);
            }
            50% {
                opacity: 1;
                transform: translateY(100vh);
            }
        }
        
        @keyframes energyPulse {
            0%, 100% {
                height: 50px;
                opacity: 0.1;
            }
            50% {
                height: 150px;
                opacity: 0.3;
            }
        }
        
        /* Optimización para dispositivos móviles */
        @media (max-width: 768px) {
            .extraordinary-background {
                display: none;
            }
        }
        
        /* Reducir animaciones si se prefiere */
        @media (prefers-reduced-motion: reduce) {
            .background-crane, .background-excavator, .background-building, .particle, .light-beam, .energy-waves {
                animation: none;
            }
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            z-index: 10;
        }
        
        .login-card {
            background: var(--primary-white);
            border-radius: var(--border-radius);
            box-shadow: 0 20px 40px var(--shadow-heavy);
            overflow: hidden;
            max-width: 400px;
            width: 100%;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            background: var(--primary-yellow);
            padding: 30px 20px;
            text-align: center;
            position: relative;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, var(--primary-yellow), #ffd700);
            opacity: 0.9;
        }
        
        .login-header h2 {
            color: var(--primary-dark);
            font-weight: 700;
            margin: 0;
            position: relative;
            z-index: 1;
            font-size: 2rem;
        }
        
        .login-header p {
            color: var(--primary-dark);
            margin: 10px 0 0 0;
            position: relative;
            z-index: 1;
            opacity: 0.8;
        }
        
        .logo-container {
            text-align: center;
            position: relative;
            z-index: 1;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .logo-container:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
            box-shadow: 
                0 12px 40px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }
        
        /* Partículas alrededor del logo */
        .logo-particles {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 200px;
            pointer-events: none;
        }
        
        .logo-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 215, 0, 0.8);
            border-radius: 50%;
            animation: logoParticleFloat 4s ease-in-out infinite;
        }
        
        .logo-particle:nth-child(1) {
            top: 20%;
            left: 20%;
            animation-delay: 0s;
        }
        
        .logo-particle:nth-child(2) {
            top: 30%;
            right: 20%;
            animation-delay: 0.5s;
        }
        
        .logo-particle:nth-child(3) {
            bottom: 30%;
            left: 15%;
            animation-delay: 1s;
        }
        
        .logo-particle:nth-child(4) {
            bottom: 20%;
            right: 25%;
            animation-delay: 1.5s;
        }
        
        .logo-particle:nth-child(5) {
            top: 50%;
            left: 5%;
            animation-delay: 2s;
        }
        
        .logo-particle:nth-child(6) {
            top: 50%;
            right: 5%;
            animation-delay: 2.5s;
        }
        
        @keyframes logoParticleFloat {
            0%, 100% {
                opacity: 0;
                transform: scale(0) translateY(0);
            }
            50% {
                opacity: 1;
                transform: scale(1) translateY(-20px);
            }
        }
        
        .login-logo {
            max-width: 140px;
            height: auto;
            border-radius: var(--border-radius-small);
            box-shadow: 
                0 8px 25px rgba(0, 0, 0, 0.3),
                0 0 20px rgba(255, 215, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 215, 0, 0.3);
            position: relative;
            z-index: 2;
        }
        
        .login-logo::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #FFD700, #FFA500, #FF6B35, #FFD700);
            border-radius: var(--border-radius-small);
            z-index: -1;
            animation: logoGlow 3s ease-in-out infinite;
        }
        
        .login-logo:hover {
            transform: scale(1.1) rotate(2deg);
            box-shadow: 
                0 12px 35px rgba(0, 0, 0, 0.4),
                0 0 30px rgba(255, 215, 0, 0.6),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 215, 0, 0.6);
        }
        
        .login-logo:hover::before {
            animation: logoGlowFast 1s ease-in-out infinite;
        }
        
        @keyframes logoGlow {
            0%, 100% {
                opacity: 0.3;
                transform: scale(1);
            }
            50% {
                opacity: 0.6;
                transform: scale(1.02);
            }
        }
        
        @keyframes logoGlowFast {
            0%, 100% {
                opacity: 0.4;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }
        
        .login-body {
            padding: 40px 30px;
        }
        
        .form-floating {
            margin-bottom: 20px;
        }
        
        .btn-login {
            background: var(--primary-yellow);
            border: none;
            color: var(--primary-dark);
            padding: 15px;
            border-radius: var(--border-radius-small);
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-login:hover {
            background: var(--primary-yellow-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(254, 196, 34, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .input-group-text {
            background: var(--primary-dark);
            border: 2px solid var(--primary-dark);
            color: var(--primary-white);
            border-radius: var(--border-radius-small) 0 0 var(--border-radius-small);
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 var(--border-radius-small) var(--border-radius-small) 0;
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 20px;
        }
        
        .forgot-password a {
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .forgot-password a:hover {
            color: var(--primary-yellow);
        }
        
        /* Responsive adjustments */
        @media (max-width: 576px) {
            .login-card {
                margin: 10px;
                border-radius: var(--border-radius-small);
            }
            
            .login-header {
                padding: 25px 15px;
            }
            
            .login-header h2 {
                font-size: 1.75rem;
            }
            
            .login-body {
                padding: 30px 20px;
            }
            
            .login-logo {
                max-width: 100px;
            }
        }
        
        @media (max-width: 400px) {
            .login-container {
                padding: 10px;
            }
            
            .login-card {
                margin: 5px;
            }
            
            .login-logo {
                max-width: 80px;
            }
        }
    </style>
</head>
<body>
    <!-- Fondo extraordinario -->
    <div class="extraordinary-background">
        <!-- Elementos de construcción flotantes -->
        <div class="construction-elements">
            <!-- Grúas en el fondo -->
            <div class="background-crane">
                <div class="crane-tower-bg">
                    <div class="crane-boom-bg"></div>
                </div>
            </div>
            
            <!-- Excavadoras en el fondo -->
            <div class="background-excavator">
                <div class="excavator-body-bg">
                    <div class="excavator-arm-bg"></div>
                </div>
            </div>
            
            <!-- Edificios en construcción -->
            <div class="background-building">
                <div class="building-structure">
                    <div class="building-floors-bg">
                        <div class="floor-bg"></div>
                        <div class="floor-bg"></div>
                        <div class="floor-bg"></div>
                        <div class="floor-bg"></div>
                        <div class="floor-bg"></div>
                        <div class="floor-bg"></div>
                        <div class="floor-bg"></div>
                        <div class="floor-bg"></div>
                    </div>
                </div>
            </div>
            
            <!-- Partículas de construcción -->
            <div class="construction-particles">
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
            </div>
            
            <!-- Efectos de luz -->
            <div class="light-effects">
                <div class="light-beam"></div>
                <div class="light-beam"></div>
                <div class="light-beam"></div>
                <div class="light-beam"></div>
            </div>
            
            <!-- Olas de energía -->
            <div class="energy-waves"></div>
        </div>
    </div>
    
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-container mb-3">
                    <div class="logo-particles">
                        <div class="logo-particle"></div>
                        <div class="logo-particle"></div>
                        <div class="logo-particle"></div>
                        <div class="logo-particle"></div>
                        <div class="logo-particle"></div>
                        <div class="logo-particle"></div>
                    </div>
                    <img src="<?php echo base_url('assets/images/logos/logorepase.png'); ?>" alt="Logo Cotizador" class="login-logo">
                </div>
                <h2><i class="fas fa-user-lock me-2"></i>Login Repase</h2>
                <p>Sistema de Cotizador</p>
            </div>
            
            <div class="login-body">
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php echo form_open('login/authenticate', ['id' => 'loginForm']); ?>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="username" name="username" placeholder="Usuario" required>
                        <label for="username"><i class="fas fa-user me-2"></i>Usuario</label>
                    </div>
                    
                    <div class="form-floating mb-4">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
                        <label for="password"><i class="fas fa-lock me-2"></i>Contraseña</label>
                    </div>
                    
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                    </button>
                <?php echo form_close(); ?>
                
                <div class="forgot-password">
                    <a href="#"><i class="fas fa-question-circle me-1"></i>¿Olvidaste tu contraseña?</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!username || !password) {
                e.preventDefault();
                alert('Por favor, completa todos los campos');
                return false;
            }
        });
    </script>
</body>
</html>
