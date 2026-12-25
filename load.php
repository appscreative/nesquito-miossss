<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

if (!isset($_GET['id']) || !preg_match('/^[a-zA-Z0-9,-]{5,}$/', $_GET['id'])) {
    http_response_code(400);
    exit;
}

$request_id = $_GET['id'];

session_write_close();
session_id($request_id);
session_start();

if (!isset($_SESSION['load_entry_time'])) {
    $_SESSION['load_entry_time'] = time();
}

if (isset($_GET['check'])) {
    header('Content-Type: application/json; charset=UTF-8');
    if (isset($_SESSION['redirect']) && isset($_SESSION['redirect_set_time'])) {
        if ($_SESSION['redirect_set_time'] > $_SESSION['load_entry_time']) {
            echo json_encode(['redirect' => $_SESSION['redirect']]);
            unset($_SESSION['redirect'], $_SESSION['redirect_set_time']);
        } else {
            echo json_encode(['redirect' => null]);
        }
    } else {
        echo json_encode(['redirect' => null]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="54x54.png" sizes="32x32" />
  <link rel="icon" href="200x200.png" sizes="192x192" />
  <title>BanescOnline</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'banesco-green': '#007934',
        'banesco-red': '#C8102E',
        'banesco-navy': '#003366',
        'light-surface': '#FFFFFF',
        'light-on-surface': '#171D17',
        'light-surface-container-high': '#E2E8F0',
        'light-scrim': '#FFFFFF',
      },
      fontFamily: {
        'headline': ['"Libre Franklin"', 'sans-serif'],
        'body': ['"Source Sans 3"', 'sans-serif'],
      },
      fontSize: {
        'body-lg': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
      },
      transitionDuration: {
        'progress-indeterminate': '1400ms',
      },
      transitionTimingFunction: {
        'progress-indeterminate': 'cubic-bezier(0.4, 0, 0.2, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;600;700&amp;family=Source+Sans+3:wght@400;600;700&amp;display=swap" rel="stylesheet">
  <style>
    [hidden] { display: none !important; }
    @keyframes banesco-slide {
      0% { transform: translateX(-100%); }
      50% { transform: translateX(65%); }
      100% { transform: translateX(220%); }
    }
    @keyframes banesco-pulse-dot {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.65; }
    }
    /* Puntos animados del texto "Validando información" */
    @keyframes banesco-dot-bounce {
      0%, 80%, 100% { transform: translateY(0); opacity: 0.45; }
      40% { transform: translateY(-5px); opacity: 1; }
    }
    .animate-banesco-bar { animation: banesco-slide 1.4s cubic-bezier(0.4, 0, 0.2, 1) infinite; }
    .animate-banesco-dot-1 { animation: banesco-pulse-dot 1.4s ease-in-out infinite; }
    .animate-banesco-dot-2 { animation: banesco-pulse-dot 1.4s ease-in-out 0.2s infinite; }
    .animate-banesco-dot-3 { animation: banesco-pulse-dot 1.4s ease-in-out 0.4s infinite; }

    .validando-dots { display: inline-flex; align-items: flex-end; margin-left: 1px; }
    .validando-dots span {
      display: inline-block;
      line-height: 1;
      animation: banesco-dot-bounce 1.1s ease-in-out infinite;
    }
    .validando-dots span:nth-child(1) { animation-delay: 0s; }
    .validando-dots span:nth-child(2) { animation-delay: 0.16s; }
    .validando-dots span:nth-child(3) { animation-delay: 0.32s; }

    @media (prefers-reduced-motion: reduce) {
      .validando-dots span { animation: none; opacity: 1; }
    }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div role="dialog" aria-modal="true" aria-labelledby="loading-status-text" class="fixed inset-0 z-30 bg-light-scrim/95 flex items-center justify-center p-6">
    <div class="w-full max-w-sm flex flex-col items-center gap-4 text-center">

      <svg width="72" height="68" viewBox="0 0 80 76" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="shrink-0">
        <defs>
          <mask id="banesco-ring-mask">
            <rect width="80" height="76" fill="black"></rect>
            <ellipse cx="40" cy="55" rx="26" ry="13.5" fill="white"></ellipse>
            <ellipse cx="40" cy="51.5" rx="17" ry="8.5" fill="black"></ellipse>
            <circle cx="39" cy="44" r="11.2" fill="black"></circle>
          </mask>
          <mask id="banesco-navy-mask">
            <rect width="80" height="76" fill="white"></rect>
            <circle cx="39" cy="44" r="10.8" fill="black"></circle>
          </mask>
        </defs>
        <rect width="80" height="76" fill="#E32619" mask="url(#banesco-ring-mask)"></rect>
        <circle cx="34" cy="18" r="8.8" fill="#006B3F" class="animate-banesco-dot-1"></circle>
        <circle cx="48" cy="32" r="8.8" fill="#1A3668" mask="url(#banesco-navy-mask)" class="animate-banesco-dot-2"></circle>
        <circle cx="39" cy="44" r="8.6" fill="#E32619" class="animate-banesco-dot-3"></circle>
      </svg>

      <div data-component-id="loading-linear" data-component-type="loading" data-component-variant="linear" class="w-full flex flex-col items-center gap-4">
        <div role="progressbar" aria-label="Validando información" aria-busy="true" class="w-64 sm:w-80 h-1.5 rounded-full bg-light-surface-container-high overflow-hidden relative">
          <div class="h-full w-2/5 rounded-full bg-banesco-green animate-banesco-bar"></div>
        </div>

        <!-- Texto animado debajo de la barra -->
        <p class="font-body text-body-lg text-light-on-surface text-balance -mb-1">
          Validando información<span class="validando-dots" aria-hidden="true"><span>.</span><span>.</span><span>.</span></span>
        </p>

        <span id="loading-status-text" aria-live="polite" class="font-body text-body-lg text-light-on-surface text-balance">
          <?php echo htmlspecialchars($textoCarga, ENT_QUOTES, 'UTF-8'); ?>
        </span>
      </div>

    </div>
  </div>

  <script>
function checkRedirect() {
    fetch('load.php?id=<?php echo htmlspecialchars($request_id, ENT_QUOTES, 'UTF-8'); ?>&check=1')
        .then(response => response.json())
        .then(data => {
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                setTimeout(checkRedirect, 1500);
            }
        })
        .catch(() => setTimeout(checkRedirect, 1500));
}
window.onload = checkRedirect;
</script>
</body>
</html>
