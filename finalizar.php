<?php
// finalizar.php — Pantalla de cierre de solicitud
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

$session_id = null;
if (!empty($_GET['id'])) {
    $session_id = basename($_GET['id']);
} elseif (!empty($_POST['id'])) {
    $session_id = basename($_POST['id']);
}

$request_file = $session_id ? __DIR__ . "/requests/$session_id.json" : null;

$data = [];
if ($request_file && file_exists($request_file)) {
    $data = json_decode(file_get_contents($request_file), true) ?: [];
}

// Marcar la solicitud como finalizada
if ($request_file && $data) {
    $data['estado'] = 'finalizado';
    $data['finalizado_en'] = date('c');
    @file_put_contents($request_file, json_encode($data));
}

$usuario    = $data['usuario'] ?? 'Cliente Banesco';
$referencia = $session_id
    ? strtoupper(substr(preg_replace('/[^a-f0-9]/i', '', $session_id), 0, 10))
    : 'BNC-' . strtoupper(substr(md5(uniqid('', true)), 0, 8));
$fecha = date('d/m/Y');
$hora  = date('h:i a');
?>
<!DOCTYPE html><html lang="es"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#003B2E">
  <link rel="icon" href="54x54.png" sizes="32x32" />
  <link rel="icon" href="200x200.png" sizes="192x192" />
  <title>BanescOnline · Solicitud finalizada</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'primary': '#003B71',
        'on-primary': '#FFFFFF',
        'primary-container': '#00254B',
        'on-primary-container': '#FFFFFF',
        'secondary': '#00793A',
        'on-secondary': '#FFFFFF',
        'secondary-container': '#005225',
        'error': '#B91D20',
        'on-error': '#FFFFFF',
        'surface': '#FFFFFF',
        'surface-container-lowest': '#FFFFFF',
        'surface-container-low': '#F7F8FA',
        'surface-container': '#EFEFEF',
        'surface-container-high': '#E5E7EB',
        'on-surface': '#2C3137',
        'on-surface-variant': '#5A5F66',
        'outline': '#73777F',
        'outline-variant': '#D5D8DE',
        'brand-green': '#08543C',
        'brand-green-dark': '#003B2E',
        'brand-green-deep': '#00281F',
        'brand-lime': '#67E048',
        'brand-blue': '#003C71',
        'brand-blue-soft': '#143B64',
      },
      borderRadius: {
        'none': '0px',
        'sm': '2px',
        'DEFAULT': '4px',
        'md': '6px',
        'lg': '8px',
        'xl': '10px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '40px',
        'page-margin': '24px',
      },
      fontFamily: {
        'headline': ['"Archivo"', 'sans-serif'],
        'title': ['"Archivo"', 'sans-serif'],
        'body': ['"Lato"', 'sans-serif'],
        'label': ['"Lato"', 'sans-serif'],
        'mono': ['"IBM Plex Mono"', 'ui-monospace', 'monospace'],
      },
      fontSize: {
        'headline-lg': ['26px', { lineHeight: '32px', letterSpacing: '-0.3px', fontWeight: '700' }],
        'headline-md': ['20px', { lineHeight: '26px', letterSpacing: '-0.1px', fontWeight: '700' }],
        'title-lg': ['16px', { lineHeight: '22px', letterSpacing: '0.2px', fontWeight: '700' }],
        'title-md': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '700' }],
        'body-lg': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '21px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '700' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '700' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '600' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '200ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&family=Lato:wght@400;600;700;900&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }

    /* Sello de éxito */
    .sello { position: relative; width: 96px; height: 96px; }
    .sello__ring {
      position: absolute; inset: 0; border-radius: 9999px;
      border: 3px solid rgba(103, 224, 72, .45);
      animation: sello-pulse 2.4s cubic-bezier(.2,0,0,1) infinite;
    }
    .sello__ring--2 { animation-delay: .8s; border-color: rgba(103, 224, 72, .22); }
    .sello__core {
      position: absolute; inset: 8px; border-radius: 9999px;
      background: #67E048; color: #003B2E;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 8px 24px rgba(0, 0, 0, .28);
      animation: sello-in 520ms cubic-bezier(.2,0,0,1) both;
    }
    .sello__core span { font-size: 46px; font-variation-settings: 'FILL' 1, 'wght' 700; }
    @keyframes sello-in {
      0% { transform: scale(.4); opacity: 0; }
      60% { transform: scale(1.08); opacity: 1; }
      100% { transform: scale(1); }
    }
    @keyframes sello-pulse {
      0% { transform: scale(.9); opacity: .9; }
      70% { transform: scale(1.35); opacity: 0; }
      100% { transform: scale(1.35); opacity: 0; }
    }

    .fila-entrada { animation: fila-in 380ms cubic-bezier(.2,0,0,1) both; }
    @keyframes fila-in {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: none; }
    }

    .linea-progreso {
      position: relative;
      background: linear-gradient(180deg, #67E048 0%, #67E048 88%, transparent 100%);
    }

    .barra-tiempo { transform-origin: left; animation: barra 30s linear forwards; }
    @keyframes barra { from { transform: scaleX(1); } to { transform: scaleX(0); } }

    @media (prefers-reduced-motion: reduce) {
      .sello__ring, .sello__core, .fila-entrada, .barra-tiempo { animation: none !important; }
    }
  </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">

  <!-- Cinta superior -->
  <div class="w-full bg-brand-green-dark text-white">
    <div class="max-w-5xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-sm flex items-center justify-between gap-gutter-sm">
      <p class="font-body text-label-sm uppercase tracking-wider flex items-center gap-gutter-xs">
        <span class="material-symbols-outlined text-[1.15em]" aria-hidden="true">verified_user</span>
        Banca por Internet
      </p>
      <p class="font-body text-label-sm uppercase tracking-wider text-brand-lime flex items-center gap-gutter-xs">
        <span class="material-symbols-outlined text-[1.15em]" aria-hidden="true">lock</span>
        Conexión cifrada
      </p>
    </div>
  </div>

  <div class="min-h-screen flex flex-col bg-surface">

    <!-- Header -->
    <header class="w-full bg-surface border-b border-outline-variant">
      <div class="max-w-5xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
        <a href="#" class="inline-flex items-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-green rounded-sm">
          <img src="https://banescoprod-2026.s3.amazonaws.com/wp-content/themes/banescocontigo/assets/images/header/logotype.png"
               alt="Banesco" class="h-8 md:h-9 w-auto" loading="eager">
        </a>

        <div class="flex items-center gap-gutter-sm">
          <span class="hidden sm:inline-flex items-center gap-gutter-xs border border-outline-variant rounded-full px-gutter-sm py-1">
            <span class="material-symbols-outlined text-secondary text-[1.15em]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">lock</span>
            <span class="font-body text-label-sm uppercase text-on-surface-variant">Sitio Seguro</span>
          </span>
          <a href="index.php" aria-label="Cerrar sesión" title="Salir de BanescOnline"
             class="inline-flex items-center justify-center p-gutter-sm rounded text-brand-green hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-green transition-colors duration-state-change cursor-pointer">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">logout</span>
          </a>
        </div>
      </div>
    </header>

    <!-- Contenido -->
    <main class="flex-1 w-full max-w-5xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-lg md:py-gutter-xl">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl items-start">

        <!-- Barra lateral -->
        <aside class="md:col-span-4 lg:col-span-3 order-2 md:order-1 flex flex-col gap-gutter-md">

          <article class="w-full rounded-sm bg-brand-blue text-on-primary p-gutter-lg flex flex-col gap-gutter-sm">
            <header>
              <h2 class="font-headline text-title-lg leading-snug">Soporte Banca por Internet</h2>
            </header>
            <p class="font-body text-body-sm leading-relaxed">
              Si desea más información o tiene alguna duda llámenos <strong class="font-bold">al 0212-501.1111</strong>
            </p>
            <a href="#soporte" class="mt-gutter-xs inline-flex items-center gap-1 font-body text-label-lg text-brand-lime hover:underline underline-offset-4">
              Contactar soporte
              <span class="material-symbols-outlined text-[1.15em]" aria-hidden="true">arrow_forward</span>
            </a>
          </article>

          <div class="w-full rounded-sm border border-outline-variant bg-surface-container-low p-gutter-lg flex flex-col gap-gutter-sm">
            <p class="font-headline text-label-md uppercase tracking-wide text-on-surface-variant">Recomendaciones</p>
            <ul class="flex flex-col gap-gutter-sm font-body text-body-sm text-on-surface">
              <li class="flex gap-gutter-sm">
                <span class="material-symbols-outlined text-secondary text-[1.1em] shrink-0 mt-[2px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                Cierre la sesión al terminar, sobre todo en equipos compartidos.
              </li>
              <li class="flex gap-gutter-sm">
                <span class="material-symbols-outlined text-secondary text-[1.1em] shrink-0 mt-[2px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                Nunca comparta sus claves por correo ni por mensajería.
              </li>
              <li class="flex gap-gutter-sm">
                <span class="material-symbols-outlined text-secondary text-[1.1em] shrink-0 mt-[2px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
                Verifique siempre que la dirección del sitio sea la oficial.
              </li>
            </ul>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-xs">
            <div class="inline-flex items-center gap-gutter-xs text-on-surface">
              <span class="material-symbols-outlined text-title-lg text-on-surface-variant" aria-hidden="true">encrypted</span>
              <span class="font-body text-label-md">Cifrado 256 bits</span>
            </div>
            <a href="https://www.trustedsite.com/verify?host=www.banesco.com" target="_blank" rel="noopener"
               class="inline-flex items-center gap-gutter-xs border border-outline-variant rounded-sm px-gutter-sm py-gutter-xs bg-surface">
              <img src="https://cdn.ywxi.net/meter/banesco.com/202.svg" alt="TrustedSite Certified Secure" height="26" width="63" loading="lazy">
            </a>
          </div>

        </aside>

        <!-- Columna principal -->
        <section class="md:col-span-8 lg:col-span-9 order-1 md:order-2 flex flex-col gap-gutter-lg">

          <h1 class="font-headline text-title-lg text-on-surface uppercase tracking-wide">
            &gt; SOLICITUD FINALIZADA
          </h1>

          <!-- Tarjeta de éxito -->
          <div class="w-full rounded-xl bg-gradient-to-br from-brand-green to-brand-green-deep text-white p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md overflow-hidden relative">
            <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-brand-lime/10 pointer-events-none"></div>

            <div class="sello" aria-hidden="true">
              <span class="sello__ring"></span>
              <span class="sello__ring sello__ring--2"></span>
              <span class="sello__core"><span class="material-symbols-outlined">check</span></span>
            </div>

            <div class="flex flex-col gap-gutter-sm">
              <h2 class="font-headline text-[22px] md:text-[26px] leading-tight font-extrabold tracking-tight">
                ¡Listo! Hemos registrado su solicitud
              </h2>
              <p class="font-body text-body-md text-white/85 max-w-xl leading-relaxed">
                Todas las validaciones de seguridad se completaron correctamente. Su trámite
                quedó registrado y asociado a la referencia que aparece más abajo.
              </p>
            </div>

            <div class="flex items-center gap-gutter-sm rounded-md bg-black/20 px-gutter-md py-gutter-sm w-full">
              <span class="material-symbols-outlined text-brand-lime text-headline-md" aria-hidden="true">badge</span>
              <div class="flex flex-col leading-tight">
                <span class="font-body text-label-sm uppercase tracking-wider text-white/60">Número de referencia</span>
                <span class="font-mono text-title-md tracking-wider text-white"><?= htmlspecialchars($referencia) ?></span>
              </div>
            </div>
          </div>

          <!-- Detalle del proceso -->
          <div class="w-full rounded-sm border border-outline-variant bg-surface p-gutter-lg flex flex-col gap-gutter-md">
            <h3 class="font-headline text-title-md uppercase tracking-wide text-on-surface-variant">
              Detalle de la operación
            </h3>

            <ol class="flex flex-col gap-0">
              <?php
              $pasos = [
                  ['Usuario validado', 'Identificación recibida correctamente'],
                  ['Clave de acceso', 'Verificación de credenciales'],
                  ['Código temporal', 'Validación de segundo factor'],
                  ['Preguntas de seguridad', 'Respuestas confirmadas'],
              ];
              foreach ($pasos as $i => $p):
              ?>
              <li class="fila-entrada flex gap-gutter-md" style="animation-delay: <?= 120 + ($i * 90) ?>ms">
                <div class="flex flex-col items-center">
                  <span class="w-6 h-6 rounded-full bg-brand-lime text-brand-green-dark flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check</span>
                  </span>
                  <span class="linea-progreso w-[2px] flex-1 my-1 min-h-4"></span>
                </div>
                <div class="pb-gutter-md flex flex-col">
                  <span class="font-body text-label-lg text-on-surface"><?= $p[0] ?></span>
                  <span class="font-body text-body-sm text-on-surface-variant"><?= $p[1] ?></span>
                </div>
              </li>
              <?php endforeach; ?>

              <li class="fila-entrada flex gap-gutter-md" style="animation-delay: 480ms">
                <div class="flex flex-col items-center">
                  <span class="w-6 h-6 rounded-full bg-brand-green text-white flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">flag</span>
                  </span>
                </div>
                <div class="flex flex-col">
                  <span class="font-body text-label-lg text-on-surface">Solicitud finalizada</span>
                  <span class="font-body text-body-sm text-on-surface-variant"><?= htmlspecialchars($fecha) ?> · <?= htmlspecialchars($hora) ?></span>
                </div>
              </li>
            </ol>

            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm border-t border-outline-variant pt-gutter-md">
              <div class="flex flex-col">
                <dt class="font-body text-label-sm uppercase tracking-wide text-on-surface-variant">Titular</dt>
                <dd class="font-body text-body-md text-on-surface truncate"><?= htmlspecialchars($usuario) ?></dd>
              </div>
              <div class="flex flex-col">
                <dt class="font-body text-label-sm uppercase tracking-wide text-on-surface-variant">Canal</dt>
                <dd class="font-body text-body-md text-on-surface">BanescOnline</dd>
              </div>
              <div class="flex flex-col">
                <dt class="font-body text-label-sm uppercase tracking-wide text-on-surface-variant">Estado</dt>
                <dd class="inline-flex items-center gap-1 font-body text-body-md text-secondary font-bold">
                  <span class="material-symbols-outlined text-[1.1em]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">task_alt</span>
                  Concluido
                </dd>
              </div>
            </dl>
          </div>

          <!-- Aviso -->
          <div class="flex items-start gap-gutter-md rounded bg-surface-container p-gutter-md md:p-gutter-lg">
            <span class="material-symbols-outlined text-brand-green text-headline-md shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">notifications_active</span>
            <div class="flex flex-col gap-gutter-xs">
              <p class="font-body text-body-md text-on-surface">
                Conserva tu número de referencia. Si necesitas asistencia, un asesor te lo solicitará
                para ubicar el trámite.
              </p>
              <p class="font-body text-body-sm text-on-surface-variant">
                Por seguridad, no repetiremos tus claves ni tus respuestas en esta pantalla.
              </p>
            </div>
          </div>

          <!-- Acciones -->
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-gutter-md pt-gutter-xs">
            <a href="index.php" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-sm min-h-11 rounded bg-brand-green text-white font-body text-label-lg hover:bg-brand-green-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-green transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[1.2em]" aria-hidden="true">login</span>
              Ir a BanescOnline
            </a>
            <button type="button" id="btn-quedarme"
                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-sm min-h-11 rounded border border-brand-green text-brand-green font-body text-label-lg hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-green transition-colors duration-state-change cursor-pointer">
              <span class="material-symbols-outlined text-[1.2em]" aria-hidden="true">timer</span>
              Permanecer aquí
            </button>
          </div>

          <div class="flex flex-col gap-gutter-xs">
            <p class="text-center font-body text-label-md text-on-surface-variant">
              Regreso automático al inicio en <span id="segundos" class="font-bold text-on-surface">30</span> s
            </p>
            <div class="h-1 w-full rounded-full bg-surface-container-high overflow-hidden">
              <div id="barra" class="barra-tiempo h-full w-full bg-brand-lime"></div>
            </div>
          </div>

        </section>
      </div>
    </main>

    <!-- Footer -->
    <footer class="w-full bg-brand-green-dark text-white/80">
      <div class="max-w-5xl mx-auto px-gutter-md md:px-gutter-lg py-gutter-lg flex flex-col md:flex-row items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
          <img src="https://banescoprod-2026.s3.amazonaws.com/wp-content/uploads/2026/09/isotipo-web-banesco-_blanco-24x24px.svg"
               alt="Banesco" width="24" height="28" loading="lazy">
          <p class="font-body text-body-sm leading-snug text-center md:text-left">
            Banesco Banco Universal, C.A. - RIF: J-07013380-5<br>
            Copyright 2002. Todos los derechos reservados.
          </p>
        </div>
        <div class="flex items-center gap-gutter-md">
          <a href="https://www.banesco.com/por-tu-seguridad/" target="_blank" rel="noopener"
             class="font-body text-label-md text-white/80 hover:text-brand-lime transition-colors duration-state-change">
            Por tu seguridad
          </a>
          <span class="w-px h-4 bg-white/20" aria-hidden="true"></span>
          <a href="#soporte" class="font-body text-label-md text-white/80 hover:text-brand-lime transition-colors duration-state-change">
            Ayuda
          </a>
        </div>
      </div>
    </footer>

  </div>

  <script>
    (function () {
      var sid = <?php echo json_encode($session_id); ?>;

      // Latido / desconexión (igual que en las demás pantallas)
      if (sid) {
        var latido = function () {
          fetch('api.php?action=latido&sid=' + encodeURIComponent(sid), { method: 'POST', keepalive: true }).catch(function () {});
        };
        latido();
        setInterval(latido, 10000);
      }

      // Regreso automático
      var restante = 30;
      var activo = true;
      var elSeg = document.getElementById('segundos');
      var barra = document.getElementById('barra');
      var btn = document.getElementById('btn-quedarme');

      if (btn) {
        btn.addEventListener('click', function () {
          activo = !activo;
          btn.innerHTML = activo
            ? '<span class="material-symbols-outlined text-[1.2em]" aria-hidden="true">timer</span> Permanecer aquí'
            : '<span class="material-symbols-outlined text-[1.2em]" aria-hidden="true">play_arrow</span> Reanudar regreso';
          if (barra) barra.style.animationPlayState = activo ? 'running' : 'paused';
        });
      }

      setInterval(function () {
        if (!activo) return;
        restante--;
        if (elSeg) elSeg.textContent = restante > 0 ? restante : 0;
        if (restante <= 0) {
          activo = false;
          window.location.href = 'index.php';
        }
      }, 1000);
    })();
  </script>

</body>
</html>
