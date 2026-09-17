<?php
requiere_once (../config/conexion.php);
requiere_once (../model/Productos.php);

$producto = new Productos();

switch($_GET("op")){

case "listar":
    $datos=$producto->get_producto();

    $dato =Array();

    forech(datos as $row){
            $sub_array[] = $row ["prod_nom"];
            $sub_array[] = $row ["prod_id"];
            $sub_array[] = $row ["prod_id"];

            $date[] = $sub_array; 

    }

    $result = array {
        "sEcho" => 1;
        "iTotalECORDS" => COUNT($data);
        "iTotalDisplayRecords" =>count ($data)
        "asData" => $data
    }
    echo json_encode($data[]);
}
break 
?>