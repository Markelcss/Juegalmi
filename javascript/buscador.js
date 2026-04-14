function rellenarSelectJuegos(JuegosJSON) 
{
    $("#SelectorJuego").html("");

    if (!Array.isArray(JuegosJSON) || JuegosJSON.length === 0) {
        $("#SelectorJuego").append("<option value=''>No hay juegos</option>");
        return;
    }

    for(var i = 0; i < JuegosJSON.length; i++) 
    {
        var StringOption = "<option value='" + JuegosJSON[i].idJuego + "'>" + JuegosJSON[i].titulo + "</option>";
        $("#SelectorJuego").append(StringOption);

    }
}

function cargarJuego(JuegosJSON) {
     $("#DetallesJuego").html(
                "<img src='" + JuegosJSON.imagen + "' alt='" + JuegosJSON.titulo + 
                "'> <h2>" + JuegosJSON.titulo + "</h2><p>" + JuegosJSON.descripcion + 
                "</p><p>Precio: " + JuegosJSON.precio + "€</p>" +
                "<a href='" + JuegosJSON.enlace + "' target='_blank'>Informacion</a>"
            );
}

$(document).ready(function() {

    $("#SelectorCategoria").change(function() {
        
        var categoriaId = $(this).val();
        var parametros =  {function: 'juegosCategoria', IdCategoria: categoriaId};
        $.ajax({
            data: parametros,
            url: 'servicios.php',
            type: 'post',
            dataType: 'json',
            success: function(response) 
            {
                rellenarSelectJuegos(response);
            }, error: function(error) 
            {
                console.log(error);
            }
        });
    });




    //CUANDO EL USUARIO SELECCIONA UN JUEGO EN EL SELECT DE JUEGOS, SE HACE UNA PETICION AJAX PARA OBTENER LOS DETALLES DE ESE JUEGO Y MOSTRARLOS EN LA PAGINA

$("#SelectorJuego").change(function() {
    var juegoId = $(this).val();
    var parametros =  {function: 'detallesJuego', IdJuego: juegoId};
    $.ajax({
        data: parametros,
        url: 'servicios.php',
        type: 'post',
        dataType: 'json',
        success: function(response) 
        {
          cargarJuego(response);
          
        }, error: function(error) 
        {
            console.log(error);
        }
    });
});


});