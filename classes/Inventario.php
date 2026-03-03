<?php
class Inventario {
    private $conn;

    public function __construct($conexion){
        $this->conn = $conexion;
    }

    // Registrar entrada
    public function registrarEntrada($idProducto, $cantidad, $nota, $fecha){
        if($cantidad <= 0) return false;
        $stmt = $this->conn->prepare("INSERT INTO Entradas(idProducto, cantidad, nota, fecha) VALUES (?,?,?,?)");
        return $stmt->execute([$idProducto,$cantidad,$nota,$fecha]);
    }

    // Registrar salida
    public function registrarSalida($idProducto, $cantidad, $motivo, $fecha){
        if($cantidad <= 0) return false;
        $stmt = $this->conn->prepare("INSERT INTO Salidas(idProducto, cantidad, motivo, fecha) VALUES (?,?,?,?)");
        return $stmt->execute([$idProducto,$cantidad,$motivo,$fecha]);
    }

    // Stock actual de todos los productos
    public function stockActual(){
        $sql = "
        SELECT p.idProducto, p.nombre, p.sku, c.nombre AS categoria,
               COALESCE(e.totalEntradas,0) AS totalEntradas,
               COALESCE(s.totalSalidas,0) AS totalSalidas,
               (COALESCE(e.totalEntradas,0) - COALESCE(s.totalSalidas,0)) AS stockActual,
               p.stockMinimo
        FROM Productos p
        JOIN Categorias c ON p.idCategoria = c.idCategoria
        LEFT JOIN (
            SELECT idProducto, SUM(cantidad) AS totalEntradas
            FROM Entradas
            GROUP BY idProducto
        ) e ON p.idProducto = e.idProducto
        LEFT JOIN (
            SELECT idProducto, SUM(cantidad) AS totalSalidas
            FROM Salidas
            GROUP BY idProducto
        ) s ON p.idProducto = s.idProducto
        ";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>