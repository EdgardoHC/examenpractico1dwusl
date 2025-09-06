function cargarTabla() {
    $.ajax({
        url: 'controller/CategoriesController.php',
        type: 'post',
        data: { key: 'getTabla' }
    }).done(function (resp) {
        $("#contenido").empty();
        $("#contenido").append(resp);
    }).fail(function (resp) {
        console.log("Error al conecar con controlador...s")
    });
}


$(document).ready(function () {
    //cargando tabla 
    cargarTabla();
}); 
