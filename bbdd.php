<?php
    
    function get_categorias()
    {
    //CONEXION A LA BASE DE DATOS
    $mysqli = new mysqli("127.0.0.1", "admin", "Almi123" , "juegalmi");
    if ($mysqli->connect_errno)
        {
            echo "Fallo en la conexión: ".$mysqli->connect_errno;
        }

        $codigoSentencia = "SELECT * FROM Categoria";
        $sentencia = $mysqli->prepare($codigoSentencia);
        if(!$sentencia)
        {
            echo "Fallo en la preparación de la sentencia: ".$mysqli->errno;
        }

        $ejecucion = $sentencia->execute();
        if(!$ejecucion)
        {
            echo "Fallo en la ejecución de la sentencia: ".$mysqli->errno;
        }

        $id = -1;
        $nombre = "";

        $vincular = $sentencia->bind_result($id, $nombre);
        if(!$vincular)
        {
            echo "Fallo al asociar variables: ".$mysqli->errno;
        }
        
        $categorias = array();

        while($sentencia->fetch())
        {
            $categoria = array(
                'idCategoria' =>$id,
                'nombre' => $nombre
            );
            $categorias[] = $categoria;

        }

        return $categorias;
    }


    // Crea un nuevo usuario con contraseña hasheada y datos adicionales
    function crear_usuario($nombre, $email, $contraseña, $apellido1 = '', $apellido2 = '', $nacimiento = null, $sexo = '', $genero_fav = '')
    {
        $mysqli = new mysqli("127.0.0.1", "admin", "Almi123" , "juegalmi");
        if ($mysqli->connect_errno) {
            return array('ok' => false, 'error' => "Fallo en la conexión: " . $mysqli->connect_errno);
        }

        try {
            $sql = "INSERT INTO usuario (nombre, email, contraseña, apellido1, apellido2, fecha_nacimiento, sexo, genero_favorito) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $sentencia = $mysqli->prepare($sql);
            if (!$sentencia) {
                return array('ok' => false, 'error' => "Fallo en la preparación de la sentencia: " . $mysqli->errno);
            }

            $hash = password_hash($contraseña, PASSWORD_BCRYPT);
            $asignar = $sentencia->bind_param(
                "ssssssss",
                $nombre,
                $email,
                $hash,
                $apellido1,
                $apellido2,
                $nacimiento,
                $sexo,
                $genero_fav
            );
            if (!$asignar) {
                return array('ok' => false, 'error' => "Fallo al asignar parámetros: " . $mysqli->errno);
            }

            if (!$sentencia->execute()) {
                return array('ok' => false, 'error' => "Fallo en la ejecución de la sentencia: " . $sentencia->errno);
            }

            $nuevoId = $mysqli->insert_id; // guardar antes de cerrar
            $sentencia->close();
            $mysqli->close();
            return array('ok' => true, 'id' => $nuevoId);
        } catch (mysqli_sql_exception $e) {
            $mysqli->close();
            if ($e->getCode() === 1062) {
                return array('ok' => false, 'error' => 'El email ya está registrado');
            }
            return array('ok' => false, 'error' => $e->getMessage());
        }
    }

    // Verifica credenciales y devuelve datos básicos del usuario
    function login_($email, $contraseña)
    {
        $mysqli = new mysqli("127.0.0.1", "admin", "Almi123" , "juegalmi");
        if ($mysqli->connect_errno) {
            return array('ok' => false, 'error' => "Fallo en la conexión: " . $mysqli->connect_errno);
        }

        $sql = "SELECT id, nombre, email, contraseña FROM usuario WHERE email = ? LIMIT 1";
        $sentencia = $mysqli->prepare($sql);
        if (!$sentencia) {
            return array('ok' => false, 'error' => "Fallo en la preparación de la sentencia: " . $mysqli->errno);
        }

        if (!$sentencia->bind_param("s", $email)) {
            return array('ok' => false, 'error' => "Fallo al asignar parámetros: " . $mysqli->errno);
        }

        if (!$sentencia->execute()) {
            return array('ok' => false, 'error' => "Fallo en la ejecución de la sentencia: " . $sentencia->errno);
        }

        $sentencia->store_result();

        $id = null;
        $nombre = null;
        $correo = null;
        $hash = null;

        if (!$sentencia->bind_result($id, $nombre, $correo, $hash)) {
            return array('ok' => false, 'error' => "Fallo al asociar variables: " . $sentencia->errno);
        }

        if (!$sentencia->fetch()) {
            return array('ok' => false, 'error' => "Usuario o contraseña incorrectos");
        }

        if (!password_verify($contraseña, $hash)) {
            return array('ok' => false, 'error' => "Usuario o contraseña incorrectos");
        }

        $sentencia->close();
        $mysqli->close();

        return array('ok' => true, 'usuario' => array('id' => $id, 'nombre' => $nombre, 'email' => $correo));
    }


    function get_juegos_categoria($id_cat)
    {
        //CONEXION A LA BASE DE DATOS
        $mysqli = new mysqli("127.0.0.1", "admin", "Almi123" , "juegalmi");
        if ($mysqli->connect_errno)
        {
            echo "Fallo en la conexión: ".$mysqli->connect_errno;
        }

        $codigoSentencia = "SELECT id_juego, titulo, descripcion, imagen, precio, id_categoria, enlace FROM juego WHERE id_categoria = ?";
        $sentencia = $mysqli->prepare($codigoSentencia);
        if(!$sentencia)
        {
            echo "Fallo en la preparación de la sentencia: ".$mysqli->errno;
        }

        $asignar = $sentencia->bind_param("i", $id_cat);
        if(!$asignar)
        {
            echo "Fallo al asignar los parámetros: ".$mysqli->errno;
        }

        $ejecucion = $sentencia->execute();
        if(!$ejecucion)
        {
            echo "Fallo en la ejecución de la sentencia: ".$mysqli->errno;
        }

        $idJuego = -1;
        $titulo = "";
        $descripcion = "";
        $imagen = "";
        $precio = -1;
        $id_categoria = -1;
        $enlace = "";

        // El orden de bind_result debe coincidir con el SELECT anterior
        $vincular = $sentencia->bind_result($idJuego, $titulo, $descripcion, $imagen, $precio, $id_categoria, $enlace);
        if(!$vincular)
        {
            echo "Fallo al asociar variables: ".$mysqli->errno;
        }

        $juegos = array();

        while($sentencia->fetch())
        {
            
            $juego = array(
                'idJuego' => $idJuego,
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'imagen' => $imagen,
                'precio' => $precio,
                'enlace' => $enlace,
                'idcategoria' => $id_categoria
            );
            $juegos[] = $juego;
        }
        return $juegos;
    }

    // Crea un nuevo juego
    function crear_juego($titulo, $descripcion, $precio, $id_categoria, $imagen = '', $enlace = '', $id_usuario = null)
    {
        $mysqli = new mysqli("127.0.0.1", "admin", "Almi123", "juegalmi");
        if ($mysqli->connect_errno) {
            return array('ok' => false, 'error' => "Fallo en la conexión: " . $mysqli->connect_errno);
        }

        try {
            $sql = "INSERT INTO juego (titulo, descripcion, precio, id_categoria, imagen, enlace, id_usuario) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $sentencia = $mysqli->prepare($sql);
            if (!$sentencia) {
                return array('ok' => false, 'error' => "Fallo en la preparación de la sentencia: " . $mysqli->errno);
            }

            $asignar = $sentencia->bind_param(
                "ssidssi",
                $titulo,
                $descripcion,
                $precio,
                $id_categoria,
                $imagen,
                $enlace,
                $id_usuario
            );
            if (!$asignar) {
                return array('ok' => false, 'error' => "Fallo al asignar parámetros: " . $mysqli->errno);
            }

            if (!$sentencia->execute()) {
                return array('ok' => false, 'error' => "Fallo en la ejecución de la sentencia: " . $sentencia->errno);
            }

            $nuevoId = $mysqli->insert_id;
            $sentencia->close();
            $mysqli->close();
            return array('ok' => true, 'id' => $nuevoId);
        } catch (mysqli_sql_exception $e) {
            $mysqli->close();
            return array('ok' => false, 'error' => $e->getMessage());
        }
    }

    // Obtiene todos los juegos con sus categorías
    function insertarjuegos()
    {
        $mysqli = new mysqli("127.0.0.1", "admin", "Almi123", "juegalmi");
        if ($mysqli->connect_errno) {
            echo "Fallo en la conexión: " . $mysqli->connect_errno;
            return array();
        }

        $sql = "SELECT j.id_juego, j.titulo, j.descripcion, j.precio, j.imagen, j.enlace, c.nombre 
            FROM juego j 
            JOIN Categoria c ON j.id_categoria = c.id_categoria";
        
        $sentencia = $mysqli->prepare($sql);
        if (!$sentencia) {
            echo "Fallo en la preparación de la sentencia: " . $mysqli->errno;
            return array();
        }

        if (!$sentencia->execute()) {
            echo "Fallo en la ejecución de la sentencia: " . $mysqli->errno;
            return array();
        }

        $idJuego = null;
        $titulo = null;
        $descripcion = null;
        $precio = null;
        $imagen = null;
        $enlace = null;
        $nombreCategoria = null;

        $vincular = $sentencia->bind_result($idJuego, $titulo, $descripcion, $precio, $imagen, $enlace, $nombreCategoria);
        if (!$vincular) {
            echo "Fallo al asociar variables: " . $mysqli->errno;
            return array();
        }

        $juegos = array();

        while ($sentencia->fetch()) {
            $juego = array(
                'id_juego' => $idJuego,
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'precio' => $precio,
                'imagen' => $imagen,
                'enlace' => $enlace,
                'nombre' => $nombreCategoria
            );
            $juegos[] = $juego;
        }

        $sentencia->close();
        $mysqli->close();
        return $juegos;
    }

    // Obtiene todos los juegos incluyendo su id de categoría
    function get_all_juegos_y_categorias()
    {
        $mysqli = new mysqli("127.0.0.1", "admin", "Almi123", "juegalmi");
        if ($mysqli->connect_errno) {
            echo "Fallo en la conexión: " . $mysqli->connect_errno;
            return array();
        }

        $sql = "SELECT j.id_juego, j.titulo, j.descripcion, j.precio, j.imagen, j.enlace, j.id_categoria, c.nombre
                FROM juego j
                JOIN Categoria c ON j.id_categoria = c.id_categoria";

        $sentencia = $mysqli->prepare($sql);
        if (!$sentencia) {
            echo "Fallo en la preparación de la sentencia: " . $mysqli->errno;
            return array();
        }

        if (!$sentencia->execute()) {
            echo "Fallo en la ejecución de la sentencia: " . $mysqli->errno;
            return array();
        }

        $idJuego = null;
        $titulo = null;
        $descripcion = null;
        $precio = null;
        $imagen = null;
        $enlace = null;
        $idCategoria = null;
        $nombreCategoria = null;

        $vincular = $sentencia->bind_result($idJuego, $titulo, $descripcion, $precio, $imagen, $enlace, $idCategoria, $nombreCategoria);
        if (!$vincular) {
            echo "Fallo al asociar variables: " . $mysqli->errno;
            return array();
        }

        $juegos = array();

        while ($sentencia->fetch()) {
            $juego = array(
                'id_juego' => $idJuego,
                'titulo' => $titulo,
                'descripcion' => $descripcion,
                'precio' => $precio,
                'imagen' => $imagen,
                'enlace' => $enlace,
                'idCategoria' => $idCategoria,
                'nombre' => $nombreCategoria
            );
            $juegos[] = $juego;
        }

        $sentencia->close();
        $mysqli->close();
        return $juegos;
    }

    // Actualiza un juego existente
    function actualizar_juego($id_juego, $titulo, $descripcion, $precio, $id_categoria, $imagen = '', $enlace = '')
    {
        $mysqli = new mysqli("127.0.0.1", "admin", "Almi123", "juegalmi");
        if ($mysqli->connect_errno) {
            return array('ok' => false, 'error' => "Fallo en la conexión: " . $mysqli->connect_errno);
        }

        try {
            $sql = "UPDATE juego SET titulo = ?, descripcion = ?, precio = ?, id_categoria = ?, imagen = ?, enlace = ? WHERE id_juego = ?";
            $sentencia = $mysqli->prepare($sql);
            if (!$sentencia) {
                return array('ok' => false, 'error' => "Fallo en la preparación de la sentencia: " . $mysqli->errno);
            }

            $asignar = $sentencia->bind_param(
                "ssdissi",
                $titulo,
                $descripcion,
                $precio,
                $id_categoria,
                $imagen,
                $enlace,
                $id_juego
            );
            if (!$asignar) {
                return array('ok' => false, 'error' => "Fallo al asignar parámetros: " . $mysqli->errno);
            }

            if (!$sentencia->execute()) {
                return array('ok' => false, 'error' => "Fallo en la ejecución de la sentencia: " . $sentencia->errno);
            }

            $sentencia->close();
            $mysqli->close();
            return array('ok' => true);
        } catch (mysqli_sql_exception $e) {
            $mysqli->close();
            return array('ok' => false, 'error' => $e->getMessage());
        }

    }
    function eliminar_juego($id_juego, $titulo, $descripcion, $precio, $id_categoria, $imagen = '', $enlace = '')
    {
        $mysqli = new mysqli("127.0.0.1", "admin", "Almi123", "juegalmi");
        if ($mysqli->connect_errno) {
            return array('ok' => false, 'error' => "Fallo en la conexión: " . $mysqli->connect_errno);
        }
        try {
            $sql = "DELETE FROM juego WHERE id_juego = ?";
            $sentencia = $mysqli->prepare($sql);
            if (!$sentencia) {
                return array('ok' => false, 'error' => "Fallo en la preparación de la sentencia: " . $mysqli->errno);
            }
            $asignar = $sentencia->bind_param(
                $id_juego
            );
            if (!$asignar) {
                return array('ok' => false, 'error' => "Fallo al asignar parámetros: " . $mysqli->errno);
            }
            if (!$sentencia->execute()) {
                return array('ok' => false, 'error' => "Fallo en la ejecución de la sentencia: " . $sentencia->errno);
            }
            $sentencia->close();
            $mysqli->close();
            return array('ok' => true);
        } catch (mysqli_sql_exception $e) {
            $mysqli->close();
            return array('ok' => false, 'error' => $e->getMessage());
        }
    }





    
?>
