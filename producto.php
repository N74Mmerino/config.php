<?php


class producto{

    //Atributos//

    private static $id;
    private static $nombre;
    private static $precio;
    private static $stock;

    //constructor//

    public function __construct($id,$nombre,$precio,$stock){
        self:: $id=$id;
        self:: $nombre=$nombre;
        self:: $precio=$precio;
        self:: $stock=$stock;
    }

    //Get para traer los datos//

    public function getId(){
        return self::$id;
    }
    public function getNombre(){
        return self::$nombre;
    }
    public function getPrecio(){
        return self::$precio;
    }
    public function getStock(){
        return self::$stock;
    }

    //Para setear//

    public function setNombre($nombre){
        self::$nombre =$nombre;
      
    }
    public function setPrecio($precio){
        self::$precio =$precio;
      
    }
    public function setStock($stock){
        self::$stock =$stock;
      
    }


}





?>