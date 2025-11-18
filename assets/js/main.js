// Obtener la ruta base del proyecto
function getBasePath() {
    const path = window.location.pathname;
    if (path === '/' || path === '') {
        return '';
    }
    const parts = path.split('/').filter(p => p);
    if (parts.length > 0 && parts[parts.length - 1] === 'index.php') {
        parts.pop();
    }
    return parts.length > 0 ? '/' + parts.join('/') : '';
}

// Función para abrir modal de crear
function abrirModalCrear() {
    const modal = document.getElementById('modalForm');
    const form = document.getElementById('formDenuncia');
    const modalTitle = document.getElementById('modalTitle');
    const basePath = getBasePath();
    
    modalTitle.textContent = 'Nuevo Reporte de Denuncia';
    form.action = `${basePath}/index.php?action=crear`;
    form.reset();
    document.getElementById('id').value = '';
    modal.style.display = 'block';
}

// Función para abrir modal de editar
function abrirModalEditar(id) {
    // Obtener datos de la denuncia mediante AJAX
    const basePath = getBasePath();
    fetch(`${basePath}/index.php?action=editar&id=${id}&ajax=1`)
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const modal = document.getElementById('modalForm');
                const form = document.getElementById('formDenuncia');
                const modalTitle = document.getElementById('modalTitle');
                
                modalTitle.textContent = 'Editar Reporte de Denuncia';
                form.action = `${basePath}/index.php?action=editar&id=${id}`;
                
                document.getElementById('id').value = data.denuncia.id || '';
                document.getElementById('titulo').value = data.denuncia.titulo || '';
                document.getElementById('descripcion').value = data.denuncia.descripcion || '';
                document.getElementById('ubicacion').value = data.denuncia.ubicacion || '';
                document.getElementById('ciudadano').value = data.denuncia.ciudadano || '';
                document.getElementById('telefono_ciudadano').value = data.denuncia.telefono_ciudadano || '';
                document.getElementById('estado').value = data.denuncia.estado || '';
                
                modal.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Fallback: redirigir a la página de edición
            const basePath = getBasePath();
            window.location.href = `${basePath}/index.php?action=editar&id=${id}`;
        });
}

// Función para abrir modal de eliminar
function abrirModalEliminar(id) {
    const modal = document.getElementById('modalEliminar');
    document.getElementById('idEliminar').value = id;
    modal.style.display = 'block';
}

// Función para cerrar modal
function cerrarModal() {
    const modal = document.getElementById('modalForm');
    modal.style.display = 'none';
}

// Función para cerrar modal de eliminar
function cerrarModalEliminar() {
    const modal = document.getElementById('modalEliminar');
    modal.style.display = 'none';
}

// Cerrar modal al hacer clic fuera de él
window.onclick = function(event) {
    const modalForm = document.getElementById('modalForm');
    const modalEliminar = document.getElementById('modalEliminar');
    
    if (event.target == modalForm) {
        modalForm.style.display = 'none';
    }
    if (event.target == modalEliminar) {
        modalEliminar.style.display = 'none';
    }
}

// Cerrar modal con tecla ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        cerrarModal();
        cerrarModalEliminar();
    }
});

// Auto-cerrar alertas después de 5 segundos
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 5000);
    });
});

