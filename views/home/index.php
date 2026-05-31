<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
        }
        
        .hero-section p {
            font-size: 1.25rem;
            opacity: 0.9;
        }
        
        .stats-section {
            padding: 60px 0;
            background-color: #f8f9fa;
        }
        
        .stat-card {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
        }
        
        .stat-card i {
            font-size: 3rem;
            color: var(--primary-color);
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 15px 0;
        }
        
        .events-section {
            padding: 80px 0;
        }
        
        .event-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            overflow: hidden;
        }
        
        .event-card:hover {
            transform: translateY(-5px);
        }
        
        .event-card img {
            height: 200px;
            object-fit: cover;
        }
        
        .event-date {
            background-color: var(--primary-color);
            color: white;
            padding: 10px;
            text-align: center;
            position: absolute;
            top: 15px;
            left: 15px;
            border-radius: 8px;
        }
        
        .event-date .day {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1;
        }
        
        .event-date .month {
            font-size: 0.875rem;
            text-transform: uppercase;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .btn-outline-light {
            border: 2px solid white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .btn-outline-light:hover {
            background-color: white;
            color: var(--primary-color);
        }
        
        footer {
            background-color: #212529;
            color: white;
            padding: 60px 0 30px;
        }
        
        footer a {
            color: white;
            text-decoration: none;
        }
        
        footer a:hover {
            color: #adb5bd;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-calendar-check text-primary"></i>
                <?= SITE_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#eventos">Eventos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#servicios">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary" href="/login">Iniciar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1>Sistema Profesional de Registro de Visitantes</h1>
                    <p class="mb-4">Gestiona eficientemente el registro, control de acceso y seguimiento de visitantes en ferias comerciales, exposiciones y eventos empresariales.</p>
                    <div class="d-flex gap-3">
                        <a href="/registro" class="btn btn-outline-light">Registrarse</a>
                        <a href="#eventos" class="btn btn-light">Ver Eventos</a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="text-center">
                        <i class="bi bi-people" style="font-size: 15rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-calendar-event"></i>
                        <h3><?= number_format($stats['total_eventos']) ?></h3>
                        <p class="text-muted mb-0">Eventos Activos</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-people"></i>
                        <h3><?= number_format($stats['total_visitantes']) ?></h3>
                        <p class="text-muted mb-0">Visitantes Registrados</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <i class="bi bi-shop"></i>
                        <h3><?= number_format($stats['total_expositores']) ?></h3>
                        <p class="text-muted mb-0">Expositores</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Events Section -->
    <section class="events-section" id="eventos">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Eventos Activos</h2>
                <p class="text-muted">Descubre los eventos disponibles para registrarte</p>
            </div>
            
            <?php if (empty($eventos_activos)): ?>
                <div class="text-center">
                    <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3">No hay eventos activos en este momento</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($eventos_activos as $evento): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card event-card">
                                <div class="position-relative">
                                    <?php if ($evento['imagen']): ?>
                                        <img src="<?= htmlspecialchars($evento['imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($evento['nombre']) ?>">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/400x200/0d6efd/ffffff?text=Evento" class="card-img-top" alt="<?= htmlspecialchars($evento['nombre']) ?>">
                                    <?php endif; ?>
                                    <div class="event-date">
                                        <div class="day"><?= date('d', strtotime($evento['fecha_inicio'])) ?></div>
                                        <div class="month"><?= date('M', strtotime($evento['fecha_inicio'])) ?></div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($evento['nombre']) ?></h5>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($evento['ciudad'] ?? $evento['ubicacion']) ?>
                                    </p>
                                    <p class="card-text"><?= htmlspecialchars(substr($evento['descripcion'], 0, 100)) ?>...</p>
                                    <a href="/registro?evento=<?= $evento['id'] ?>" class="btn btn-primary w-100">Registrarse</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Upcoming Events Section -->
    <?php if (!empty($eventos_proximos)): ?>
    <section class="events-section bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Próximos Eventos</h2>
                <p class="text-muted">No te pierdas estos eventos futuros</p>
            </div>
            
            <div class="row">
                <?php foreach ($eventos_proximos as $evento): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card event-card">
                            <div class="position-relative">
                                <?php if ($evento['imagen']): ?>
                                    <img src="<?= htmlspecialchars($evento['imagen']) ?>" class="card-img-top" alt="<?= htmlspecialchars($evento['nombre']) ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/400x200/6c757d/ffffff?text=Próximo" class="card-img-top" alt="<?= htmlspecialchars($evento['nombre']) ?>">
                                <?php endif; ?>
                                <div class="event-date bg-secondary">
                                    <div class="day"><?= date('d', strtotime($evento['fecha_inicio'])) ?></div>
                                    <div class="month"><?= date('M', strtotime($evento['fecha_inicio'])) ?></div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($evento['nombre']) ?></h5>
                                <p class="card-text text-muted small">
                                    <i class="bi bi-calendar"></i> <?= date('d/m/Y', strtotime($evento['fecha_inicio'])) ?>
                                </p>
                                <p class="card-text"><?= htmlspecialchars(substr($evento['descripcion'], 0, 100)) ?>...</p>
                                <a href="/registro?evento=<?= $evento['id'] ?>" class="btn btn-outline-primary w-100">Pre-registro</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Contact Section -->
    <section class="events-section" id="contacto">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">Contáctanos</h2>
                    <p class="text-muted mb-4">¿Tienes preguntas sobre nuestros servicios? Estamos aquí para ayudarte.</p>
                    
                    <div class="d-flex mb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                            <i class="bi bi-envelope text-primary"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Email</h5>
                            <p class="text-muted mb-0">info@sistema.com</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                            <i class="bi bi-telephone text-primary"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Teléfono</h5>
                            <p class="text-muted mb-0">+52 55 1234 5678</p>
                        </div>
                    </div>
                    
                    <div class="d-flex">
                        <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                            <i class="bi bi-geo-alt text-primary"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Ubicación</h5>
                            <p class="text-muted mb-0">Ciudad de México, México</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" class="form-control" placeholder="Tu nombre">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="tu@email.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Mensaje</label>
                                    <textarea class="form-control" rows="4" placeholder="Tu mensaje"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Enviar Mensaje</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3"><?= SITE_NAME ?></h5>
                    <p class="text-muted">Sistema profesional de registro de visitantes para ferias comerciales y eventos empresariales.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#eventos">Eventos</a></li>
                        <li class="mb-2"><a href="#servicios">Servicios</a></li>
                        <li class="mb-2"><a href="#contacto">Contacto</a></li>
                        <li class="mb-2"><a href="/login">Iniciar Sesión</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Síguenos</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="fs-4"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="fs-4"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="fs-4"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="fs-4"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // Smooth scroll
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $(this.getAttribute('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 70
                }, 500);
            }
        });
    });
    </script>
</body>
</html>
