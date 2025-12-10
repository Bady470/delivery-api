<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Delivery API - Documentación</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f4f4;
        }
        h1, h2, h3 {
            color: #333;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 7px;
            margin-bottom: 20px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        code, pre {
            background: #2d2d2d;
            color: #00ff9d;
            padding: 10px;
            display: block;
            border-radius: 5px;
            white-space: pre-wrap;
        }
        .endpoint {
            background: #222;
            color: #76ff03;
            padding: 6px 10px;
            border-radius: 5px;
            display: inline-block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .get    { background: #0288d1; }
        .post   { background: #2e7d32; }
        .put    { background: #f9a825; }
        .delete { background: #c62828; }
    </style>
</head>
<body>

<h1>🚚 Delivery API – Documentación Completa</h1>
<p>API desarrollada en <b>Laravel 11</b> con autenticación via <b>Sanctum</b>.</p>

<hr>

<div class="card">
    <h2>1. Requisitos Previos</h2>
    <ul>
        <li>PHP 8.2+</li>
        <li>Composer</li>
        <li>MySQL / MariaDB</li>
        <li>Extensiones PHP necesarias</li>
    </ul>
</div>

<div class="card">
    <h2>2. Clonar el Repositorio</h2>
    <pre>git clone https://tu-repo.git
cd tu-proyecto</pre>
</div>

<div class="card">
    <h2>3. Instalar Dependencias</h2>
    <pre>composer install</pre>
</div>

<div class="card">
    <h2>4. Configurar Archivo .env</h2>
    <pre>cp .env.example .env
php artisan key:generate</pre>

    <p>Configurar base de datos:</p>

<pre>
DB_DATABASE=delivery
DB_USERNAME=root
DB_PASSWORD=
</pre>
</div>

<div class="card">
    <h2>5. Migraciones y Seeders</h2>
    <pre>php artisan migrate --seed</pre>
</div>

<div class="card">
    <h2>6. Iniciar Servidor</h2>
    <pre>php artisan serve</pre>
</div>

<hr>

<h1>📘 Endpoints de la API</h1>

<!-- AUTH -->
<div class="card">
    <h2>🔐 Autenticación</h2>

    <span class="endpoint post">POST /api/login</span>
    <p>Iniciar sesión y recibir token.</p>
    <pre>{
  "email": "admin@gmail.com",
  "password": "12345678"
}</pre>

    <span class="endpoint post">POST /api/logout</span>
    <p>Cerrar sesión (requiere token).</p>

    <span class="endpoint get">GET /api/me</span>
    <p>Datos del usuario autenticado.</p>
</div>

<!-- USERS -->
<div class="card">
    <h2>👤 Usuarios</h2>

    <span class="endpoint get">GET /api/users</span><br>
    <span class="endpoint get">GET /api/users/{id}</span><br>
    <span class="endpoint post">POST /api/users</span><br>
    <span class="endpoint put">PUT /api/users/{id}</span><br>
    <span class="endpoint delete">DELETE /api/users/{id}</span><br>

    <br>
    <span class="endpoint get">GET /api/users/camionero</span>
    <p>Listar usuarios que son camioneros.</p>
</div>

<!-- CAMIONES -->
<div class="card">
    <h2>🚛 Camiones</h2>

    <span class="endpoint get">GET /api/camiones</span><br>
    <span class="endpoint post">POST /api/camiones</span><br>
    <span class="endpoint get">GET /api/camiones/{id}</span><br>
    <span class="endpoint put">PUT /api/camiones/{id}</span><br>
    <span class="endpoint delete">DELETE /api/camiones/{id}</span><br>
</div>

<!-- PAQUETES -->
<div class="card">
    <h2>📦 Paquetes</h2>

    <span class="endpoint get">GET /api/paquetes</span><br>
    <span class="endpoint post">POST /api/paquetes</span><br>
    <span class="endpoint get">GET /api/paquetes/{id}</span><br>
    <span class="endpoint put">PUT /api/paquetes/{id}</span><br>
    <span class="endpoint delete">DELETE /api/paquetes/{id}</span><br>
</div>

<!-- TIPOS MERCANCIA -->
<div class="card">
    <h2>📗 Tipo de Mercancía</h2>

    <span class="endpoint get">GET /api/tipo-mercancia</span><br>
    <span class="endpoint post">POST /api/tipo-mercancia</span><br>
    <span class="endpoint get">GET /api/tipo-mercancia/{id}</span><br>
    <span class="endpoint put">PUT /api/tipo-mercancia/{id}</span><br>
    <span class="endpoint delete">DELETE /api/tipo-mercancia/{id}</span><br>
</div>

<hr>

<div class="card">
    <h2>📄 Documentación Swagger</h2>
    <p>Generar documentación:</p>
    <pre>php artisan l5-swagger:generate</pre>

    <p>Ver documentación:</p>
    <pre>http://127.0.0.1:8000/api/documentation</pre>
</div>

</body>
</html>
