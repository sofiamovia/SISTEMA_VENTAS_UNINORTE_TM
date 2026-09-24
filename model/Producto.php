<?php
//La clase Producto hereda las funciones de la clase 
    class Producto extendes Conectar

        //Obtiene todos los productos de la base de datos 
         public funtion get_producto(){


        //Establece la conexión con la base de datos

        $conectar = paraent : :conexion ();

        //Codificación de caracteres
        parent : :set_names();

        //Consulta SQL para obtener todos los productos
        $sql = "SELECT * FROM tm_producto WHERE est = 1"

        //Preparar la consulta
        $sql = $conectar-> prepare ($sql); 

        //Ejecuta la consulta
        $resultado = $sql->fetchAll ();

        //
        $sql = execute();

        //Obtiene y retorna todos los registros encontrados
        return $resultado;
    }
}
?>