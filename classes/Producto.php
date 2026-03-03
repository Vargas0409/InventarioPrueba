<?php
class Producto {
    private $conn;

    public function __construct($conexion){
        $this->conn = $conexion;
    }

    public function listar(){
        $stmt = $this->conn->query("
            SELECT p.*, c.nombre AS categoria
            FROM Productos p
            JOIN Categorias c ON p.idCategoria = c.idCategoria
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar($nombre, $sku, $desc, $idCategoria, $precio, $unidad, $stockMin){
        $stmt = $this->conn->prepare("
            INSERT INTO Productos(nombre, sku, descripcion, idCategoria, precio, unidadMedida, stockMinimo)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$nombre, $sku, $desc, $idCategoria, $precio, $unidad, $stockMin]);
    }

    public function editar($id, $nombre, $sku, $desc, $idCategoria, $precio, $unidad, $stockMin){
        $stmt = $this->conn->prepare("
            UPDATE Productos SET nombre=?, sku=?, descripcion=?, idCategoria=?, precio=?, unidadMedida=?, stockMinimo=?
            WHERE idProducto=?
        ");
        return $stmt->execute([$nombre,$sku,$desc,$idCategoria,$precio,$unidad,$stockMin,$id]);
    }

    public function eliminar($id){
        $stmt = $this->conn->prepare("DELETE FROM Productos WHERE idProducto=?");
        return $stmt->execute([$id]);
    }

    public function skuExiste($sku, $id = null){
        if($id){
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM Productos WHERE sku=? AND idProducto<>?");
            $stmt->execute([$sku, $id]);
        } else {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM Productos WHERE sku=?");
            $stmt->execute([$sku]);
        }
        return $stmt->fetchColumn() > 0;
    }
}
?>