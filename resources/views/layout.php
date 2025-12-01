<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>

    <!-- ✅ CSS correcto -->
    <link rel="stylesheet" href="/AdminLTE/css/adminlte.min.css">
    <link rel="stylesheet" href="/AdminLTE/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/AdminLTE/plugins/bootstrap/css/bootstrap.min.css">

</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-dark bg-primary">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item"><a href="/" class="nav-link">Inicio</a></li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="/" class="brand-link bg-primary">
            <img src="AdminLTE/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.9">
            <span class="brand-text font-weight-bold">ADMIN</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="/dashboard" class="nav-link text-white">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Home</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/products" class="nav-link active bg-primary">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Productos</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/clients" class="nav-link text-white">
                            <i class="nav-icon far fa-address-book"></i>
                            <p>Clientes</p>
                        </a>
                    </li>
                        <li class="nav-item">
                            <a href="/employees" class="nav-link text-white">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Empleados</p>
                        </a>
                    </li>


                   <!-- <li class="nav-header text-secondary">OTROS</li>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-white">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Usuarios</p>
                        </a>
                    </li>
                -->
                </ul>
            </nav>
        </div>
    </aside>

    <!-- ✅ CONTENEDOR NECESARIO PARA QUE SE VEA BIEN -->
    <div class="content-wrapper">
        <section class="content pt-3 px-3">
            <?= isset($content) ? $content : '' ?>
        </section>
    </div>

    <footer class="main-footer text-center">
        <strong>Panel administrativo hecho con AdminLTE</strong>
    </footer>
</div>

<!-- ✅ Scripts correctos -->
<script src="/AdminLTE/plugins/jquery/jquery.min.js"></script>
<script src="/AdminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/AdminLTE/js/adminlte.min.js"></script>

</body>
</html>
