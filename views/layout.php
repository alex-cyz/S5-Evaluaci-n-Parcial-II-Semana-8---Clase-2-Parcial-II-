<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ventas - Tienda de Ropa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light-bg: #ecf0f1;
            --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, var(--light-bg) 0%, #ffffff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, #34495e 100%) !important;
            box-shadow: var(--card-shadow);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
        }
        
        .nav-link {
            color: #ecf0f1 !important;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--secondary) !important;
            transform: translateY(-2px);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--secondary);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .container-main {
            flex: 1;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        
        .card-box {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            border-top: 4px solid var(--secondary);
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        h1, h2, h3 {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f39c12 0%, #d68910 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
            color: white;
        }
        
        .table {
            border-collapse: collapse;
        }
        
        .table thead {
            background: linear-gradient(135deg, var(--primary) 0%, #34495e 100%);
            color: white;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .table tbody tr:hover {
            background: rgba(52, 152, 219, 0.05);
            transform: scale(1.01);
        }
        
        .form-control, .form-select {
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            transition: all 0.3s ease;
            padding: 0.75rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.15);
        }
        
        .form-label {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        footer {
            margin-top: auto;
            padding: 2rem;
            text-align: center;
            color: #7f8c8d;
            border-top: 1px solid #ecf0f1;
            font-size: 0.95rem;
        }
        
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .badge-primary {
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-shop me-2"></i>Tienda de Ropa
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto">
                <a class="nav-link d-inline-block me-3" href="index.php?controller=clientes&action=index">
                    <i class="bi bi-people me-1"></i>Clientes
                </a>
                <a class="nav-link d-inline-block me-3" href="index.php?controller=empleados&action=index">
                    <i class="bi bi-person-badge me-1"></i>Empleados
                </a>
                <a class="nav-link d-inline-block me-3" href="index.php?controller=productos&action=index">
                    <i class="bi bi-box me-1"></i>Productos
                </a>
                <a class="nav-link d-inline-block me-3" href="index.php?controller=ventas&action=index">
                    <i class="bi bi-cart me-1"></i>Ventas
                </a>
                <a class="nav-link d-inline-block" href="index.php?controller=reportes&action=ventasMes">
                    <i class="bi bi-graph-up me-1"></i>Reportes
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid container-main">
    <div class="container">
        <div class="card-box">
            <?php echo $vista; ?>
        </div>
    </div>
</div>

<footer>
    <i class="bi bi-code-slash"></i> Sistema MVC – Tienda de Ropa © <?= date("Y") ?> | Todos los derechos reservados
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>