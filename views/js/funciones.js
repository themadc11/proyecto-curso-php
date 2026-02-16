//Constante url
const base_url = "http://localhost/proyectoseguridad/";


function eliminarUsuario(id) {
    const base_url = "http://localhost/proyectoseguridad/";
    Swal.fire({
        title: "¿Deseas Eliminar el Usuario?",
        text: "¡Vas a eliminar este usuario! No lo podrás recuperar.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#af2e81ff",
        cancelButtonColor: "rgba(144, 12, 62, 1)",
        confirmButtonText: "Confirmar Eliminación",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            // ✅ Ahora la URL coincide con tu .htaccess
            window.location.href = base_url + 'usuarios/usuario/' + id;
        }
    });
}


function eliminarAmbiente(idambiente) {
    Swal.fire({
        title: "¿Vas a eliminar el ambiente?",
        text: "Eliminara este ambiente . ¿Esta Seguro?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#15f959ae",
        cancelButtonColor: "#d33",
        confirmButtonText: "Confirmar Eliminacion",
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'index.php?action=ambiente&idambiente=' + idambiente + '&op=del';
        }
    });
}
