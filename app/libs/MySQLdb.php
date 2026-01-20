<?php

class MySQLdb{

    private $host = "localhost";
    private $user = "root";
    private $clave = "";
    private $bd = "tir";
    private $conn;

    function __construct()
    {
        $this->conn = mysqli_connect($this->host ,$this->user,$this->clave, $this->bd);

        if (mysqli_connect_errno()) {
           printf("error en la conecion de %s",mysqli_connect_errno());
           exit();
        } else {
            print "conexion exitosa ";
        }
        if (!mysqli_set_charset($this->conn , "utf8")) {
           printf("error en la conversion de caractres %s",mysqli_connect_error());
           exit();
        } else {
            print"el conjunto de caracteres es : ".mysqli_character_set_name($this->conn)."<br>";
        }
        
    }

}

?>