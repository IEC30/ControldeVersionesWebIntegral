<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Producto | KeyboardWorld</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --success: #10b981;
            --nav-height: 64px;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-body); 
            color: var(--text-main);
            margin: 0;
            padding-top: calc(var(--nav-height) + 30px);
            padding-bottom: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --- NAVBAR --- */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--nav-height);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            z-index: 1000;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .nav-logo {
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-item {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-item:hover, .nav-item.active {
            color: var(--primary);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 20px;
            border-left: 1px solid var(--border);
        }

        .avatar {
            width: 32px;
            height: 32px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
        }

        /* --- CONTENEDOR PRINCIPAL --- */
        .container {
            width: 100%;
            max-width: 800px;
            padding: 0 20px;
        }

        .card {
            background: var(--bg-card);
            padding: 32px;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0 0 24px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* --- FORMULARIO --- */
        .product-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full-width {
            grid-column: span 2;
        }

        label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        input, textarea {
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
            background-color: #fcfcfd;
            transition: all 0.2s ease;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        @media (max-width: 650px) {
            .navbar { padding: 0 20px; }
            .nav-links { display: none; }
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

<!-- Barra Superior -->
<nav class="navbar">
    <a href="/" class="nav-logo">
        <span>⚡</span> KeyboardWorld
    </a>
    
    <div class="nav-links">
        <a href="#" class="nav-item">Ventas</a>
        <a href="#" class="nav-item active">Inventario</a>
        <a href="/create-products" class="nav-item">Products</a>
        <a href="#" class="nav-item">Reportes</a>
        <a href="#" class="nav-item">Configuración</a>
        
        <div class="user-profile">
            <span style="font-size: 0.85rem; font-weight: 600;">Edgar SM</span>
            <div class="avatar">ES</div>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 4v16m8-8H4"></path>
            </svg>
            Registrar Nuevo Producto
        </h2>

        <form action="{{ route('create-product') }}" method="POST" class="product-form">
           @csrf
            <div class="form-grid">
                <!-- Nombre del Producto -->
                <div class="form-group">
                    <label for="nombre">Nombre del Producto</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Ej. Teclado Mecánico RGB" required>
                </div>

                <!-- Precio -->
                <div class="form-group">
                    <label for="precio">Precio Unitario ($)</label>
                    <input type="number" id="precio" name="precio" step="0.01" placeholder="0.00" required>
                </div>

                <!-- Descripción -->
                <div class="form-group full-width">
                    <label for="descripcion">Descripción del Producto</label>
                    <textarea id="descripcion" name="descripcion" rows="4" placeholder="Escribe las especificaciones técnicas..."></textarea>
                </div>
            </div>

            <div style="margin-top: 10px; display: flex; flex-direction: column;">
                <button type="submit" class="btn-primary">
                     Guardar Producto en Inventario
                </button>
                <p style="text-align: center; font-size: 0.8rem; color: var(--text-muted); margin-top: 15px;">
                    Al crear el producto, este aparecerá automáticamente en el buscador del sistema de ventas.
                </p>
            </div>
        </form>
    </div>
</div>

</body>
</html>