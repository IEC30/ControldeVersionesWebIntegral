<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ventas | JeDev</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Estilo para la busqueda de productos a elegir -->
    <style>
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            width: 90%;
            max-width: 500px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        #input-filtro {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        #lista-productos-db {
            list-style: none;
            padding: 0;
            max-height: 300px;
            overflow-y: auto;
        }

        .prod-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #eee;
            align-items: center;
        }

        .btn-add {
            background: var(--primary);
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>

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
            /* Espacio para la navbar fija */
            padding-bottom: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* --- NUEVA BARRA SUPERIOR (NAVBAR) --- */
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
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .nav-logo {
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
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

        .nav-item:hover,
        .nav-item.active {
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

        /* --- CUERPO PRINCIPAL --- */
        .dashboard {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 24px;
            padding: 0 20px;
        }

        .card {
            background: var(--bg-card);
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-area {
            text-align: center;
            padding: 60px 20px;
            border: 2px dashed var(--border);
            border-radius: 12px;
            background: #fcfcfd;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        /* Carrito */
        #lista-carrito {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .item-carrito {
            display: flex;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
        }

        .item-nombre {
            font-weight: 500;
            font-size: 0.95rem;
        }

        .item-precio {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .vacio {
            text-align: center;
            color: var(--text-muted);
            padding: 30px 0;
        }

        .footer-carrito {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid var(--border);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            font-weight: 800;
        }

        @media (max-width: 850px) {
            .dashboard {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 0 20px;
            }

            .nav-links {
                display: none;
            }

            /* Ocultar links en móvil para simplificar */
        }
    </style>
</head>

<body>

    <!-- Barra Superior -->
    <nav class="navbar">
        <div class="nav-logo">
            <span>⚡</span> KeyboardWorld
        </div>

        <div class="nav-links">
            <a href="/login" class="nav-item active">Login</a>
            <a href="#" class="nav-item">Inventario</a>
            <a href="/create-products" class="nav-item">Products</a>
            <a href="/chat" class="nav-item">Chat IA</a>
            <a href="/carrito" class="nav-item">Carrito</a>

            <div class="user-profile">
                 @auth 

            <h3>{{ Auth::user()->name }}</h3>

             @endauth
                <div class="avatar">ES</div>
            </div>
        </div>
    </nav>

    <div class="dashboard">
        <!-- Area de Trabajo -->
        <main>
            <div class="card">
                <h2>Gestión de Orden</h2>
                <div class="search-area">
                    <!-- El botón ahora dispara la función que busca en la DB -->
                    <button class="btn-primary" onclick="abrirBuscador()">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Buscar Producto (F2)
                    </button>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 15px;">
                        Usa el buscador para añadir periféricos o componentes a la lista.
                    </p>
                </div>
            </div>
        </main>

        <!-- Resumen lateral -->
        <aside>
            <div class="card">
                <h2>🛒 Carrito de Compra</h2>
                <ul id="lista-carrito">
                    <li class="vacio">No hay productos en la orden</li>
                </ul>

                <div class="footer-carrito">
                    <div class="total-row">
                        <span>Total Neto</span>
                        <span style="color: var(--primary)">$<span id="total">0.00</span></span>
                    </div>

                    <form id="form-paypal" action="{{ route('pay') }}" method="POST">
                        @csrf
                        <input type="hidden" name="cart_data" id="cart_data">
                        <button type="submit" class="btn-primary"
                            style="width: 100%; margin-top: 20px; background-color: var(--success); justify-content: center; border:none; cursor:pointer;">
                            Confirmar y Pagar
                        </button>
                    </form>

                </div>
            </div>
        </aside>
    </div>

    <!-- MODAL DE BUSQUEDA (Añade esto al final de tu body) -->
    <div id="modal-buscador" class="modal-overlay" style="display: none;">
        <div class="modal-content card">
            <div class="modal-header">
                <h3>Seleccionar Producto</h3>
                <button onclick="cerrarModal()" class="btn-close">&times;</button>
            </div>
            <div class="modal-body">
                <input type="text" id="input-filtro" placeholder="Filtrar por nombre..." onkeyup="filtrarProductos()">
                <ul id="lista-productos-db">
                    <!-- Aquí se cargarán los productos de la base de datos -->
                </ul>
            </div>
        </div>
    </div>

    <script>
        let carrito = [];
        let total = 0;
        let productosCache = []; // Para filtrar sin volver a consultar la DB

        async function abrirBuscador() {
            document.getElementById('modal-buscador').style.display = 'flex';
            const lista = document.getElementById('lista-productos-db');

            if (productosCache.length === 0) {
                lista.innerHTML = '<li>Cargando productos...</li>';
                try {
                    // Cambia esta URL por tu ruta real de Laravel
                    const response = await fetch('/api/products');
                    productosCache = await response.json();
                    renderizarListaBusqueda(productosCache);
                } catch (e) {
                    lista.innerHTML = '<li>Error al conectar con la base de datos</li>';
                }
            }
        }

        function renderizarListaBusqueda(productos) {
            const lista = document.getElementById('lista-productos-db');
            lista.innerHTML = '';
            productos.forEach(p => {
                const li = document.createElement('li');
                li.className = 'prod-item';
                li.innerHTML = `
            <span><strong>${p.nombre}</strong> - $${p.precio}</span>
            <button class="btn-add" onclick="agregarAlCarrito('${p.nombre}', ${p.precio})">＋</button>
        `;
                lista.appendChild(li);
            });
        }

        function agregarAlCarrito(nombre, precio) {
            carrito.push({ nombre, precio });
            total += parseFloat(precio);
            renderizarCarrito();
            // Opcional: cerrarModal(); 
        }

        function renderizarCarrito() {
            const lista = document.getElementById('lista-carrito');
            const totalTxt = document.getElementById('total');
            lista.innerHTML = '';

            if (carrito.length === 0) {
                lista.innerHTML = '<li class="vacio">No hay productos en la orden</li>';
            } else {
                carrito.forEach((item) => {
                    const li = document.createElement('li');
                    li.className = 'item-carrito'; // Asegúrate de tener este estilo en tu CSS
                    li.innerHTML = `
                <span>${item.nombre}</span>
                <strong>$${item.precio.toFixed(2)}</strong>
            `;
                    lista.appendChild(li);
                });
            }
            totalTxt.innerText = total.toFixed(2);
        }

        function cerrarModal() {
            document.getElementById('modal-buscador').style.display = 'none';
        }

        // Extra: Filtrar mientras escribes
        function filtrarProductos() {
            const query = document.getElementById('input-filtro').value.toLowerCase();
            const filtrados = productosCache.filter(p => p.nombre.toLowerCase().includes(query));
            renderizarListaBusqueda(filtrados);
        }

    </script>

    <script>
        document.getElementById('form-paypal').addEventListener('submit', async function (e) {
            e.preventDefault();

            if (carrito.length === 0) {
                alert("El carrito está vacío");
                return;
            }

            //Envio del carrito de JS a PHP para procesar el pago con PayPal
            //Esto por que el controlador solo funciona con session ('cart')
            try {
                const response = await fetch('/carrito/guardar-en-sesion', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ carrito: carrito })
                });

                if (response.ok) {
                    // Una vez guardado en sesión, ahora sí enviamos el formulario a PayPal
                    this.submit();
                } else {
                    alert("Error al procesar el carrito");
                }
            } catch (error) {
                console.error("Error:", error);
            }
        });
    </script>

</body>

</html>