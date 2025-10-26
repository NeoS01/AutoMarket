<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AutoMarket - Vehículos Premium</title>
    <link rel="icon" type="image/png" href="{{ asset('images/car_naranja.png') }}">
    <link rel="stylesheet" href="{{ asset('public-styles.css') }}">
</head>
<body>
    <!-- Nav glass con logo centrado -->
    <nav class="nav-glass">
        <img src="{{ asset('images/Logo_Automarket_blanco.png') }}" alt="AutoMarket">
    </nav>

    <!-- Hero header con video de fondo y mensaje de bienvenida -->
    <header class="hero-header">
        <!-- Video de fondo usando archivo local auto.mp4 -->
        <video autoplay muted loop playsinline class="hero-video">
            <source src="{{ asset('images/auto.mp4') }}" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <!-- Título con efecto cascada letra por letra -->
            <h1>
                <span class="word">
                    <span class="char" data-char="B">B</span><span class="char" data-char="i">i</span><span class="char" data-char="e">e</span><span class="char" data-char="n">n</span><span class="char" data-char="e">v</span><span class="char" data-char="n">e</span><span class="char" data-char="i">n</span><span class="char" data-char="i">i</span><span class="char" data-char="i">d</span><span class="char" data-char="o">o</span>
                </span>
                <span class="word">
                    <span class="char" data-char="a">a</span>
                </span>
                <span class="word">
                    <span class="char" data-char="A">A</span><span class="char" data-char="u">u</span><span class="char" data-char="t">t</span><span class="char" data-char="o">o</span><span class="char" data-char="E">M</span><span class="char" data-char="l">a</span><span class="char" data-char="i">r</span><span class="char" data-char="e">k</span><span class="char" data-char="E">e</span><span class="char" data-char="E">t</span>
                </span>
            </h1>
            <p>
                La mejor selección de <strong>vehículos premium</strong> en Bolivia. Ofrecemos autos de alta calidad, financiamiento flexible y garantía extendida. Tu próximo auto te está esperando con las mejores condiciones del mercado.
            </p>
            <div class="scroll-down" onclick="scrollToAutos()">
                <svg viewBox="0 0 24 24">
                    <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
                </svg>
            </div>
        </div>
    </header>

    <!-- Sección de autos con diseño alternado -->
    <section class="autos-section">
        @if($autos->count() > 0)
            @foreach($autos->take(4) as $index => $auto)
                <div class="auto-showcase {{ $index % 2 == 0 ? 'right' : 'left' }}">
                    <img src="{{ $auto->imagen }}" alt="{{ $auto->marca }} {{ $auto->modelo }}" class="auto-bg">
                    <div class="auto-content">
                        <h2>{{ $auto->marca }} {{ $auto->modelo }}</h2>
                        <p class="year">Año {{ $auto->anio }}</p>
                        <div class="price">${{ number_format($auto->precio, 0, ',', '.') }}</div>
                        <p class="description">{{ $auto->descripcion }}</p>
                        <div class="auto-buttons">
                            <a href="https://wa.me/78243739?text=Hola, estoy interesado en el {{ $auto->marca }} {{ $auto->modelo }} {{ $auto->anio }}" 
                               class="btn btn-whatsapp" 
                               onclick="registrarInteraccion({{ $auto->id }})"
                               target="_blank">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                WhatsApp
                            </a>
                            @if($auto->modelo_3d)
                                <button class="btn btn-visualizar" onclick="abrirModal('{{ $auto->modelo_3d }}')">
                                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                    </svg>
                                    Visualizar
                                </button>
                            @else
                                <button class="btn btn-visualizar" onclick="abrirModalSinModelo()">
                                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                    </svg>
                                    Visualizar
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="empty-state">
                <h2>No hay autos disponibles</h2>
                <p>Pronto tendremos nuevos vehículos para ti</p>
            </div>
        @endif
    </section>

    <!-- Nueva sección: Nuestros Números -->
    <section class="numeros-section">
        <div class="numeros-container">
            <div class="numeros-header">
                <h2>Nuestros números hablan</h2>
                <p>Resultados que respaldan nuestra calidad y compromiso.</p>
            </div>
            <div class="numeros-content">
                <div class="numeros-stats">
                    <div class="stat-item">
                        <div class="stat-number">95%</div>
                        <div class="stat-label">Satisfacción del cliente</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Autos vendidos</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">10</div>
                        <div class="stat-label">Años de experiencia</div>
                    </div>
                </div>
                <div class="numeros-video">
                    <!-- Video usando archivo local vendedor.mp4 -->
                    <video controls class="video-player">
                        <source src="{{ asset('images/vendedor.mp4') }}" type="video/mp4">
                        Tu navegador no soporta el elemento de video.
                    </video>
                </div>
            </div>
        </div>
    </section>

    <!-- Nueva sección: Testimonios -->
    <section class="testimonios-section">
        <div class="testimonios-container">
            <div class="testimonios-header">
                <h2>Testimonios</h2>
                <p>Lo que dicen nuestros clientes sobre nosotros.</p>
            </div>
            <div class="testimonios-grid">
                <div class="testimonio-card">
                    <div class="stars">
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    </div>
                    <p class="testimonio-text">
                        El proceso de compra fue increíblemente fácil y transparente.
                    </p>
                    <div class="testimonio-author">
                        <div class="author-avatar">MG</div>
                        <div class="author-info">
                            <h4>María González</h4>
                            <p>Gerente de marketing</p>
                        </div>
                    </div>
                </div>

                <div class="testimonio-card">
                    <div class="stars">
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    </div>
                    <p class="testimonio-text">
                        Encontré mi auto perfecto con un servicio excepcional.
                    </p>
                    <div class="testimonio-author">
                        <div class="author-avatar">CR</div>
                        <div class="author-info">
                            <h4>Carlos Rodríguez</h4>
                            <p>Empresario</p>
                        </div>
                    </div>
                </div>

                <div class="testimonio-card">
                    <div class="stars">
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    </div>
                    <p class="testimonio-text">
                        Recomiendo completamente esta tienda de autos.
                    </p>
                    <div class="testimonio-author">
                        <div class="author-avatar">AM</div>
                        <div class="author-info">
                            <h4>Ana Martínez</h4>
                            <p>Diseñadora independiente</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal para visualizar modelo 3D -->
    <div id="modal3d" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="cerrarModal()">&times;</button>
            <iframe id="iframe3d" class="modal-iframe" allowfullscreen></iframe>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 AutoMarket. Todos los derechos reservados.</p>
        <p><a href="{{ route('login') }}">Acceso Administrativo</a></p>
    </footer>

    <script src="{{ asset('public-scripts.js') }}"></script>
</body>
</html>
