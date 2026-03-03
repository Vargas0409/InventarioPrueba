<?php
class Categoria {
    private $conn;

    public function __construct($conexion){
        $this->conn = $conexion;
    }

    public function listar(){
        $stmt = $this->conn->query("SELECT * FROM Categorias");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar($nombre){
        $stmt = $this->conn->prepare("INSERT INTO Categorias(nombre) VALUES (?)");
        return $stmt->execute([$nombre]);
    }

    public function editar($id, $nombre){
        $stmt = $this->conn->prepare("UPDATE Categorias SET nombre=? WHERE idCategoria=?");
        return $stmt->execute([$nombre,$id]);
    }

    public function eliminar($id){
        $stmt = $this->conn->prepare("DELETE FROM Categorias WHERE idCategoria=?");
        return $stmt->execute([$id]);
    }
}
?>