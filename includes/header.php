<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Sistema de Participación'; ?></title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <i class="bi bi-clipboard2-check"></i>
                <span>SisParticipación</span>
            </div>
            <button class="sidebar-toggle d-md-none" onclick="toggleSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <ul class="sidebar-nav">
            <li class="sidebar-item <?php echo ($currentPage ?? '') === 'dashboard' ? 'active' : ''; ?>">
                <a href="index.php" class="sidebar-link">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-item <?php echo ($currentPage ?? '') === 'usuarios' ? 'active' : ''; ?>">
                <a href="usuarios.php" class="sidebar-link">
                    <i class="bi bi-people"></i>
                    <span>Usuarios</span>
                </a>
            </li>
            <li class="sidebar-item <?php echo ($currentPage ?? '') === 'asistencia' ? 'active' : ''; ?>">
                <a href="asistencia.php" class="sidebar-link">
                    <i class="bi bi-calendar-check"></i>
                    <span>Asistencia</span>
                </a>
            </li>
            <li class="sidebar-item <?php echo ($currentPage ?? '') === 'busqueda' ? 'active' : ''; ?>">
                <a href="busqueda.php" class="sidebar-link">
                    <i class="bi bi-search"></i>
                    <span>Búsqueda</span>
                </a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <i class="bi bi-person-circle"></i>
                <span>Administrador</span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div id="main-content" class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="sidebar-toggle-btn" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="page-title mb-0"><?php echo $pageTitle ?? 'Dashboard'; ?></h5>
            </div>
            <div class="navbar-actions">
                <span class="navbar-date">
                    <i class="bi bi-calendar3"></i>
                    <span id="currentDate"></span>
                </span>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="page-content">
