<?php
// ==========================================
// CONFIGURACIÓN DE CORS (¡Antes de las rutas!)
// ==========================================

// Permitir que tu frontend (o cualquier origen) consulte la API
header("Access-Control-Allow-Origin: *");

// Permitir los métodos HTTP que usas en tu app.js
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Permitir que el frontend envíe JSON en el cuerpo de la petición
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Responder inmediatamente a la petición de verificación (Preflight OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ==========================================
// CARGA DE RUTAS Y LÓGICA DE LA API
// ==========================================
require "routes/users.php";