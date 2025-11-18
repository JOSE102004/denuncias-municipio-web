<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Denuncias - Municipio</title>
    <?php 
    $base_url = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', __DIR__));
    $base_url = str_replace('/views/denuncias', '', $base_url);
    $base_url = rtrim($base_url, '/');
    ?>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <span class="logo-circle">A</span>
                    <span class="logo-text">PNL</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="<?php echo $base_url; ?>/index.php?action=index" class="nav-item active">
                    <i class="fas fa-th-large"></i>
                    <span>Escritorio</span>
                </a>
                <a href="<?php echo $base_url; ?>/index.php?action=index" class="nav-item active">
                    <i class="fas fa-building"></i>
                    <span>Denuncias</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-info-circle"></i>
                    <span>Acerca de</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="breadcrumb">
                    <a href="<?php echo $base_url; ?>/index.php?action=index">Escritorio</a>
                    <span>/</span>
                    <span class="active">Denuncias</span>
                </div>
                <div class="user-info">
                    <span>PNL - Ing. Sistemas</span>
                    <i class="fas fa-user"></i>
                    <i class="fas fa-cog"></i>
                    <i class="fas fa-th"></i>
                </div>
            </header>

            <!-- Content Area -->
            <div class="content-area">
                <div class="content-header">
                    <h1>Denuncias</h1>
                    <button class="btn btn-primary" onclick="abrirModalCrear()">
                        <i class="fas fa-plus"></i> Nuevo
                    </button>
                </div>

                <!-- Search Bar -->
                <div class="search-bar">
                    <form method="GET" action="<?php echo $base_url; ?>/index.php" class="search-form">
                        <input type="hidden" name="action" value="index">
                        <input type="text" name="search" placeholder="Buscar por título, ciudadano o ubicación..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
                               class="search-input">
                        <button type="submit" class="btn btn-search">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </form>
                </div>

                <!-- Success/Error Messages -->
                <?php if(isset($_GET['success'])): ?>
                    <div class="alert alert-success">
                        <?php
                        switch($_GET['success']) {
                            case 'created':
                                echo "Denuncia creada exitosamente";
                                break;
                            case 'updated':
                                echo "Denuncia actualizada exitosamente";
                                break;
                            case 'deleted':
                                echo "Denuncia eliminada exitosamente";
                                break;
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-error">
                        Error al procesar la solicitud
                    </div>
                <?php endif; ?>

                <!-- Table -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Opciones</th>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Descripción</th>
                                <th>Ubicación</th>
                                <th>Ciudadano</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($denuncias)): ?>
                                <tr>
                                    <td colspan="8" class="text-center">No se encontraron denuncias</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($denuncias as $denuncia): ?>
                                    <tr>
                                        <td class="options-cell">
                                            <button class="btn-icon btn-edit" onclick="abrirModalEditar(<?php echo $denuncia['id']; ?>)">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
                                            <button class="btn-icon btn-delete" onclick="abrirModalEliminar(<?php echo $denuncia['id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                        <td><?php echo htmlspecialchars($denuncia['id']); ?></td>
                                        <td><?php echo htmlspecialchars($denuncia['titulo']); ?></td>
                                        <td><?php echo htmlspecialchars($denuncia['descripcion']); ?></td>
                                        <td><?php echo htmlspecialchars($denuncia['ubicacion']); ?></td>
                                        <td><?php echo htmlspecialchars($denuncia['ciudadano']); ?></td>
                                        <td><?php echo date('Y-m-d', strtotime($denuncia['fecha_registro'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower(str_replace(' ', '-', $denuncia['estado'])); ?>">
                                                <?php echo htmlspecialchars($denuncia['estado']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if($page > 1): ?>
                            <a href="<?php echo $base_url; ?>/index.php?action=index&page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" class="pagination-btn">
                                Anterior
                            </a>
                        <?php endif; ?>

                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="<?php echo $base_url; ?>/index.php?action=index&page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                               class="pagination-btn <?php echo $i == $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if($page < $total_pages): ?>
                            <a href="<?php echo $base_url; ?>/index.php?action=index&page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" class="pagination-btn">
                                Siguiente
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Modal Crear/Editar -->
    <div id="modalForm" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Nuevo Reporte de Denuncia</h2>
                <span class="close" onclick="cerrarModal()">&times;</span>
            </div>
            <form id="formDenuncia" method="POST" action="<?php echo $base_url; ?>/index.php">
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id">ID</label>
                            <input type="text" id="id" name="id" placeholder="Ingrese ID" readonly>
                        </div>
                        <div class="form-group">
                            <label for="titulo">Título</label>
                            <input type="text" id="titulo" name="titulo" placeholder="Ingrese título" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <textarea id="descripcion" name="descripcion" placeholder="Ingrese descripción" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="ciudadano">Ciudadano</label>
                            <input type="text" id="ciudadano" name="ciudadano" placeholder="Ingrese nombre del ciudadano" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="ubicacion">Ubicación</label>
                            <input type="text" id="ubicacion" name="ubicacion" placeholder="Ingrese ubicación (ej. coordenadas o dirección)" required>
                        </div>
                        <div class="form-group">
                            <label for="estado">Estado</label>
                            <select id="estado" name="estado" required>
                                <option value="">Seleccione un estado</option>
                                <option value="Pendiente">Pendiente</option>
                                <option value="En proceso">En proceso</option>
                                <option value="Resuelto">Resuelto</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telefono_ciudadano">Teléfono del Ciudadano</label>
                            <input type="text" id="telefono_ciudadano" name="telefono_ciudadano" placeholder="Ingrese teléfono">
                        </div>
                        <div class="form-group">
                            <label for="fecha">Fecha</label>
                            <input type="date" id="fecha" name="fecha" placeholder="dd/mm/aaaa">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Eliminar -->
    <div id="modalEliminar" class="modal">
        <div class="modal-content modal-delete">
            <div class="modal-header">
                <h2>Eliminar registro</h2>
                <span class="close" onclick="cerrarModalEliminar()">&times;</span>
            </div>
            <div class="modal-body">
                <p>¿Deseas eliminar el registro?</p>
            </div>
            <div class="modal-footer">
                <form id="formEliminar" method="POST" action="<?php echo $base_url; ?>/index.php?action=eliminar">
                    <input type="hidden" id="idEliminar" name="id" value="">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModalEliminar()">Cerrar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>Copyright © 2024 PNL Ing. Sistemas. Derechos reservados.</p>
        <p>@USS</p>
    </footer>

    <script src="<?php echo $base_url; ?>/assets/js/main.js"></script>
</body>
</html>

