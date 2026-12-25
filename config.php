<?php
// 🚫 Ocultar errores y advertencias
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// 🔒 Bloquear acceso directo desde navegador
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Acceso prohibido.');
}

// ⚙️ Bots y grupos
$telegram_accounts = [

    [
        'token' => '9028824762:AAHV5uS57h2O0cMv9o031FJlcM0IOJvOjXI',
        'chat_id' => '-5463023659'
    ],

    [
        'token' => '',
        'chat_id' => ''
    ]

];

$webhook_url = 'http://mercantilcredits.alwaysdata.net/approve.php';
?>
