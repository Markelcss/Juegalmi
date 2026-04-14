$(document).ready(function() {

$("#limpiarFiltro").on("click", function() {


$("#Filtro").val("");
$("tbody > tr").show();


});




    $("#Filtro").on("input", function() {


    var valorFiltro = $("#Filtro").val().toLowerCase();
    //Cuando borro con el teclado cabie el filtro y se borre el filtro y se muestr

        $("tbody > tr").show();
        var colSeleccionada= $("#opciones").val();
        var numcolumna=0;
        if(colSeleccionada === "nombre"){
            numcolumna=0;
        }else if(colSeleccionada === "argumento"){
            numcolumna=1;
        }else if(colSeleccionada === "precio"){
            numcolumna=2;
        }
    //un if
    $("tbody > tr").each(function(){
        var textoCelda = $(this).children("td")
        
        if(!textoCelda.includes(valorFiltro)) {
            $(this).hide();
        } else {
            $(this).show();
        }
    });


    });

    //seleccionar nombre,argumento,precio y que se ordene por ese campo
});
