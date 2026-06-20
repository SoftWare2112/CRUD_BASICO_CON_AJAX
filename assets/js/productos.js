
//Funcion encargada de refrescar solo la tabla
function refrescarTabla() {
    fetch('backend/productos/getTabla.php')
    .then(res => res.text())
    .then(html => {
        // Reemplaza solo el contenido de la tabla
        document.getElementById('tablaProductos').innerHTML = html;

        // Re-enlaza los eventos a los botones nuevos de la tabla
        enlazarBotonesTabla();
    })
    .catch(err => console.error('Error al refrescar tabla:', err));
}


function enlazarBotonesTabla() {

    // Botones ACTUALIZAR
    document.querySelectorAll('.btnActualizar').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('actualizarClave').value       = this.dataset.clave;
            document.getElementById('actualizarNombre').value      = this.dataset.nombre;
            document.getElementById('actualizarPrecio').value      = this.dataset.precio;
            document.getElementById('actualizarDescripcion').value = this.dataset.descripcion;

            new bootstrap.Modal(document.getElementById('modalActualizar')).show();
        });
    });

    // Botones ELIMINAR
    document.querySelectorAll('.btnEliminar').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('eliminarClave').value        = this.dataset.clave;
            document.getElementById('nombreEliminar').textContent = this.dataset.nombre;

            new bootstrap.Modal(document.getElementById('modalEliminar')).show();
        });
    });
}




//Creamos la funcion insertar datos desde el formulario
document.getElementById('insertarDatos').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const mensajeDiv = document.getElementById('mensajeRespuesta');
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalRegistro'));


    fetch('backend/productos/insert.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            mensajeDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            this.reset();
            setTimeout(() => {
                modal.hide();                          // 👈 Cierra el modal
                mensajeDiv.innerHTML = '';             // 👈 Limpia el mensaje
                refrescarTabla();                      // 👈 Solo recarga la tabla
            }, 1500);
        } else {
            mensajeDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    })
    .catch(err => {
        mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión: ${err}</div>`;
    });
}); //Final Funcion Insertar




// Enviamos el FORMULARIO ACTUALIZAR
document.getElementById('actualizarDatos').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const mensajeDiv = document.getElementById('mensajeActualizar');
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalActualizar'));


    fetch('backend/productos/update.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
             mensajeDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            this.reset();
            setTimeout(() => {
                modal.hide();                          // Cierra el modal
                mensajeDiv.innerHTML = '';             // Limpia el mensaje
                refrescarTabla();                      // Solo recarga la tabla
            }, 1500);
        } else {
            mensajeDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    })
    .catch(err => {
        mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión: ${err}</div>`;
    });
});  //Final actualizar datos




// CONFIRMAR ELIMINAR
document.getElementById('btnConfirmarEliminar').addEventListener('click', function() {
    const clave = document.getElementById('eliminarClave').value;
    const mensajeDiv = document.getElementById('mensajeEliminar');
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalEliminar'));

    const formData = new FormData();
    formData.append('claveproducto', clave);

    fetch('backend/productos/delete.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            modal.hide();
            mensajeDiv.innerHTML = '';
            refrescarTabla();
        } else {
            mensajeDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    })
    .catch(err => {
        mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión: ${err}</div>`;
    });
});


enlazarBotonesTabla();