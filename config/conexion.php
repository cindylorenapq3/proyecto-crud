<?php
// Archivo para establecer la conexión con la base de datos MySQL

class Conexion {
    private $host = "localhost";
    private $usuario = "root";
    private $password = "";
    private $base_datos = "gestion_usuarios";
    private $conexion;

    // Método para conectar a la base de datos
    public function conectar() {
        $this->conexion = null;
        
        try {
            // Crear conexión usando mysqli
            $this->conexion = new mysqli(
                $this->host, 
                $this->usuario, 
                $this->password, 
                $this->base_datos
            );
            
            // Verificar si hay errores en la conexión
            if ($this->conexion->connect_error) {
                throw new Exception("Error de conexión: " . $this->conexion->connect_error);
            }
            
            // Establecer el conjunto de caracteres UTF-8
            $this->conexion->set_charset("utf8");
            
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
        
        return $this->conexion;
    }
    
    // Método para cerrar la conexión
    public function desconectar() {
        if ($this->conexion) {
            $this->conexion->close();
        }
    }
}
?>