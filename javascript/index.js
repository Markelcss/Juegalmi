$(document).ready(function() {

    $('.iconoagrandar').click(function() {
        var targetId = $(this).data('target');
        var $target = $('#' + targetId);

        if ($target.is(':visible')) {
            $target.fadeOut();
            $(this).attr('src', 'images/mas.png');
        } else {
            $target.fadeIn();
            $(this).attr('src', 'images/menos.png');
    }
    });


    //idear cuando al aparecer una animacion cuando metamos raton en foto raton se haga grande y cuando quito el raton vuelva etsad original y cuando aparevzca categoria iconos parpadeen


    $('#logo2').mouseenter(function() {
        $(this).animate({
            width: '165px',
            height: '165px'
        }, 300);
    });
    
    $('#logo2').mouseleave(function() {
        $(this).animate({
            width: '150px',
            height: '150px'
        }, 300);
    });
    

    $(".iconoagrandar").click(function(){
        
        $(".imagen")
            .fadeOut(100)
            .fadeIn(100)
            .fadeOut(100)
            .fadeIn(100);
    });


    //usar funcion keypress para hacer un easter egg al pulsar una serie de teclas
    
    var codigo = "almi";
    var input = "";

       $(document).keypress(function(tecla) {
        var Contraseña = String.fromCharCode(tecla.which);
        input += Contraseña;
        if (input.includes(codigo)) {
            $('#logo3').fadeIn();
            setTimeout(function() {
                $('#logo3').fadeOut();

            }, 3000);
            input ="";
        }

    });

});




