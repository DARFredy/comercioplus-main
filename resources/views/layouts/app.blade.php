<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'ComercioPlus')</title>

  {{-- Tipografía --}}
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  {{-- Vite (Tailwind + JS) --}}
  @vite(['resources/css/app.css','resources/js/app.js'])

  <style>
    :root {
      --cp-primary: #FF6000;
      --cp-bg-50: #f9f9f9;
      --cp-bg-100: #f1f1f1;
      --cp-bg-200: #e5e5e5;
      --cp-text-800: #333333;
      --cp-text-700: #444444;
      --cp-text-900: #000000;

      --cp-dark-bg: #1f1f1f;         /* Gris oscuro de fondo */
      --cp-dark-navbar: #2a2a2a;     /* Navbar y footer */
      --cp-dark-text: #ffffff;       /* Letras blancas */
      --cp-dark-border: #444444;     /* Bordes */
      --cp-dark-input-bg: #2a2a2a;   /* Fondo inputs */
      --cp-dark-card-border: #ffffff; /* Borde blanco para tarjetas */
    }

    html, body {
      font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji','Segoe UI Emoji', 'Segoe UI Symbol';
    }

    /* Modo claro por defecto */
    body {
      background-color: var(--cp-bg-50);
      color: var(--cp-text-800);
      transition: background-color 0.3s, color 0.3s;
    }

    /* Modo oscuro */
    body.dark {
      background-color: var(--cp-dark-bg);
      color: var(--cp-dark-text);
    }

    /* Navbar y Footer */
    header, footer {
      background-color: white;
      border-color: var(--cp-bg-200);
      transition: background-color 0.3s, color 0.3s, border-color 0.3s;
    }
    body.dark header,
    body.dark footer {
      background-color: var(--cp-dark-navbar);
      color: var(--cp-dark-text);
      border-color: var(--cp-dark-border);
    }

    /* Links */
    a {
      color: var(--cp-text-800);
      transition: color 0.3s;
    }
    a:hover { color: var(--cp-primary); }
    body.dark a { color: var(--cp-dark-text); }
    body.dark a:hover { color: var(--cp-primary); }

    /* Bordes y fondos específicos */
    .border-[var(--cp-bg-200)] { border-color: var(--cp-bg-200); }
    body.dark .border-[var(--cp-bg-200)] { border-color: var(--cp-dark-border) !important; }

    .bg-white { background-color: white; }
    body.dark .bg-white { background-color: var(--cp-dark-navbar) !important; }

    /* Textos personalizados */
    .text-[var(--cp-text-800)],
    .text-[var(--cp-text-700)],
    .text-[var(--cp-text-900)] { color: var(--cp-text-800); }
    body.dark .text-[var(--cp-text-800)],
    body.dark .text-[var(--cp-text-700)],
    body.dark .text-[var(--cp-text-900)] { color: var(--cp-dark-text) !important; }

    /* Inputs, textarea, select, labels, botones de formulario */
    input, textarea, select, label, button,
    .text-input, .textarea-input {
      color: var(--cp-text-900);
      background-color: #ffffff;
      border-color: var(--cp-bg-200);
      transition: background-color 0.3s, color 0.3s, border-color 0.3s;
    }
    body.dark input,
    body.dark textarea,
    body.dark select,
    body.dark label,
    body.dark button,
    body.dark .text-input,
    body.dark .textarea-input {
      color: var(--cp-dark-text);
      background-color: var(--cp-dark-input-bg);
      border-color: var(--cp-dark-border);
    }

    /* Contenedores de formulario y catálogos */
    .product-card, .product-title, .product-price, .product-description,
    .form-container, .form-field {
      transition: background-color 0.3s, color 0.3s, border-color 0.3s;
      background-color: #ffffff;
      color: var(--cp-text-900);
      border: 1px solid var(--cp-bg-200);
    }
    /* Modo oscuro: tarjetas con borde blanco */
    body.dark .product-card,
    body.dark .product-title,
    body.dark .product-price,
    body.dark .product-description,
    body.dark .form-container,
    body.dark .form-field {
      background-color: var(--cp-dark-input-bg);
      color: var(--cp-dark-text);
      border-color: var(--cp-dark-card-border);
    }
    body.dark .product-card a { color: var(--cp-dark-text); }
    body.dark .product-card a:hover { color: var(--cp-primary); }
  </style>
</head>
<body class="min-h-full bg-[var(--cp-bg-50)] text-[var(--cp-text-800)]">

  <!-- NAVBAR -->
  <header class="sticky top-0 z-40 backdrop-blur bg-white/90 border-b border-[var(--cp-bg-200)]">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="h-16 flex items-center justify-between">
        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
          <div class="h-9 w-9 rounded-2xl bg-[var(--cp-primary)]/10 flex items-center justify-center ring-1 ring-[var(--cp-primary)]/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[var(--cp-primary)]" viewBox="0 0 24 24" fill="currentColor">
              <path d="M7 4h10a2 2 0 012 2v2H5V6a2 2 0 012-2zm-2 6h14l-1.2 7.2A2 2 0 0115.83 19H8.17a2 2 0 01-1.97-1.8L5 10zm6 7a1 1 0 102 0 1 1 0 00-2 0z"/>
            </svg>
          </div>
          <span class="text-lg font-extrabold tracking-tight text-[var(--cp-text-900)]">Comercio<span class="text-[var(--cp-primary)]">Plus</span></span>
        </a>

        {{-- Links desktop --}}
        <div class="hidden md:flex items-center gap-6">
          <a href="{{ url('/') }}" class="text-sm font-medium text-[var(--cp-text-800)] hover:text-[var(--cp-primary)] transition">Inicio</a>
          @auth
            @if(auth()->user()->store)
              <a href="{{ route('public.store.show', ['slug' => auth()->user()->store->slug]) }}" class="text-sm font-medium text-[var(--cp-text-800)] hover:text-[var(--cp-primary)] transition">Catálogo</a>
            @endif
          @else
            @if(Route::has('public.store.show'))
              <a href="{{ route('public.store.show', ['slug' => 'demo']) }}" class="text-sm font-medium text-[var(--cp-text-800)] hover:text-[var(--cp-primary)] transition">Catálogo</a>
            @endif
          @endauth
        </div>

        {{-- Acciones --}}
        <div class="hidden md:flex items-center gap-3">
          @auth
            @role('comerciante')
              <a href="{{ route('products.create') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-[var(--cp-primary)] text-white hover:opacity-90 transition">Nuevo Producto</a>
              @if(auth()->user()->store)
                <a href="{{ route('store.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium bg-[var(--cp-primary)] text-white hover:opacity-90 transition">Mi Tienda</a>
              @endif
            @endrole
            @role('admin')
              @if(Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-xl text-sm font-medium border border-[var(--cp-bg-200)] hover:bg-[var(--cp-bg-100)] transition">Admin</a>
              @endif
            @endrole
            <form method="POST" action="{{ route('logout') }}" class="m-0">
              @csrf
              <button class="px-4 py-2 rounded-xl text-sm font-medium border border-[var(--cp-bg-200)] hover:bg-[var(--cp-bg-100)] transition">Cerrar sesión</button>
            </form>
          @else
            @if (Route::has('login'))
              <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-medium border border-[var(--cp-bg-200)] hover:bg-[var(--cp-bg-100)] transition">Iniciar sesión</a>
            @endif
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-[var(--cp-primary)] text-white hover:opacity-90 transition">Crear cuenta</a>
            @endif
          @endauth
        </div>
      </div>
    </nav>
  </header>

  {{-- CONTENIDO --}}
  <main class="min-h-[calc(100vh-64px-200px)]">
    @yield('content')
  </main>

  {{-- FOOTER --}}
  <footer class="mt-16 border-t border-[var(--cp-bg-200)] bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div class="grid gap-8 md:grid-cols-3">
        <div>
          <div class="flex items-center gap-2 mb-3">
            <div class="h-8 w-8 rounded-xl bg-[var(--cp-primary)]/10 flex items-center justify-center ring-1 ring-[var(--cp-primary)]/20">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[var(--cp-primary)]" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7 4h10a2 2 0 012 2v2H5V6a2 2 0 012-2zM5 10h14l-1.2 7.2A2 2 0 0115.83 19H8.17a2 2 0 01-1.97-1.8L5 10z"/>
              </svg>
            </div>
            <span class="font-extrabold tracking-tight text-[var(--cp-text-900)]">Comercio<span class="text-[var(--cp-primary)]">Plus</span></span>
          </div>
          <p class="text-sm text-[var(--cp-text-700)]">Plataforma minimalista para crear tu tienda y compartir tu catálogo en minutos.</p>
        </div>
      </div>

      <div class="mt-8 pt-6 border-t border-[var(--cp-bg-200)] text-sm text-[var(--cp-text-700)] flex items-center justify-between">
        <span>© {{ now()->year }} ComercioPlus. Todos los derechos reservados.</span>
      </div>
    </div>
  </footer>

  {{-- Activar modo oscuro global si está habilitado --}}
  <script>
    if (localStorage.getItem('theme') === 'dark') {
      document.body.classList.add('dark');
    }
  </script>
</body>
</html>
