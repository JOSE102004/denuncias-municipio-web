<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($this->denuncia->id) && $this->denuncia->id > 0 ? 'Editar' : 'Nuevo'; ?> Denuncia - Municipio</title>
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
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <span class="logo-circle">A</span>
                    <span class="logo-text">PNL</span>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="<?php echo $base_url; ?>/index.php?action=index" class="nav-item">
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

        <main class="main-content">
            <header class="header">
                <div class="breadcrumb">
                    <a href="<?php echo $base_url; ?>/index.php?action=index">Escritorio</a>
                    <span>/</span>
                    <a href="<?php echo $base_url; ?>/index.php?action=index">Denuncias</a>
                    <span>/</span>
                    <span class="active"><?php echo isset($this->denuncia->id) && $this->denuncia->id > 0 ? 'Editar' : 'Nuevo'; ?></span>
                </div>
                <div class="user-info">
                    <span>PNL - Ing. Sistemas</span>
                    <i class="fas fa-user"></i>
                    <i class="fas fa-cog"></i>
                    <i class="fas fa-th"></i>
                </div>
            </header>

            <div class="content-area">
                <div class="content-header">
                    <h1><?php echo isset($this->denuncia->id) && $this->denuncia->id > 0 ? 'Editar' : 'Nueva'; ?> Denuncia</h1>
                    <a href="<?php echo $base_url; ?>/index.php?action=index" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="" class="form-container">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="id">ID</label>
                            <input type="text" id="id" name="id" 
                                   value="<?php echo isset($this->denuncia->id) ? htmlspecialchars($this->denuncia->id) : ''; ?>" 
                                   readonly>
                        </div>
                        <div class="form-group">
                            <label for="titulo">Título *</label>
                            <input type="text" id="titulo" name="titulo" 
                                   value="<?php echo isset($this->denuncia->titulo) ? htmlspecialchars($this->denuncia->titulo) : ''; ?>" 
                                   placeholder="Ingrese título" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="descripcion">Descripción *</label>
                            <textarea id="descripcion" name="descripcion" rows="3" 
                                      placeholder="Ingrese descripción" required><?php echo isset($this->denuncia->descripcion) ? htmlspecialchars($this->denuncia->descripcion) : ''; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="ciudadano">Ciudadano *</label>
                            <input type="text" id="ciudadano" name="ciudadano" 
                                   value="<?php echo isset($this->denuncia->ciudadano) ? htmlspecialchars($this->denuncia->ciudadano) : ''; ?>" 
                                   placeholder="Ingrese nombre del ciudadano" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="ubicacion">Ubicación *</label>
                            <input type="text" id="ubicacion" name="ubicacion" 
                                   value="<?php echo isset($this->denuncia->ubicacion) ? htmlspecialchars($this->denuncia->ubicacion) : ''; ?>" 
                                   placeholder="Ingrese ubicación (ej. coordenadas o dirección)" required>
                        </div>
                        <div class="form-group">
                            <label for="estado">Estado *</label>
                            <select id="estado" name="estado" required>
                                <option value="">Seleccione un estado</option>
                                <option value="Pendiente" <?php echo (isset($this->denuncia->estado) && $this->denuncia->estado == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                                <option value="En proceso" <?php echo (isset($this->denuncia->estado) && $this->denuncia->estado == 'En proceso') ? 'selected' : ''; ?>>En proceso</option>
                                <option value="Resuelto" <?php echo (isset($this->denuncia->estado) && $this->denuncia->estado == 'Resuelto') ? 'selected' : ''; ?>>Resuelto</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="telefono_ciudadano">Teléfono del Ciudadano</label>
                            <input type="text" id="telefono_ciudadano" name="telefono_ciudadano" 
                                   value="<?php echo isset($this->denuncia->telefono_ciudadano) ? htmlspecialchars($this->denuncia->telefono_ciudadano) : ''; ?>" 
                                   placeholder="Ingrese teléfono">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                        <a href="<?php echo $base_url; ?>/index.php?action=index" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <footer class="footer">
        <p>Copyright © 2024 PNL Ing. Sistemas. Derechos reservados.</p>
        <p>@USS</p>
    </footer>
</body>
</html>

