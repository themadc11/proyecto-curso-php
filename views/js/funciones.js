function eliminarUsuario(id) {
    Swal.fire({
        title: "¿Deseas Eliminar el Usuario?",
        text: "¡Vas a Eliminar este Usuario! No lo podra Recuperar",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#a8f73bff",
        cancelButtonColor: "#d33",
        confirmButtonText: "Confirmar Eliminacion",
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
                window.location.href = 'index.php?action=usuario&id=' + id + '&op=del';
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
