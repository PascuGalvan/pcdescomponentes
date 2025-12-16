<?php
// Articulo.php

class Articulo
{
    public $codigo;       
    public $nombre;
    public $descripcion;
    public $categoria;    
    public $precio;
    public $descuento;
    public $imagen;      
    public $activo;

    public function __construct(
        $codigo,
        $nombre,
        $descripcion,
        $categoria,
        $precio,
        $descuento = 0,
        $imagen = null,
        $activo = 1
    ) {
        $this->codigo      = $codigo;
        $this->nombre      = $nombre;
        $this->descripcion = $descripcion;
        $this->categoria   = $categoria;
        $this->precio      = $precio;
        $this->descuento   = $descuento;
        $this->imagen      = $imagen;
        $this->activo      = $activo;
    }

 
    public function insertar(PDO $pdo)
    {
        try {
            $stmt = $pdo->prepare('
                INSERT INTO articulos
                (codigo, nombre, descripcion, categoria, precio, descuento, imagen, activo)
                VALUES
                (:c, :n, :d, :cat, :p, :desc, :img, :act)
            ');
            $stmt->execute([
                'c'    => $this->codigo,
                'n'    => $this->nombre,
                'd'    => $this->descripcion,
                'cat'  => $this->categoria,
                'p'    => $this->precio,
                'desc' => $this->descuento,
                'img'  => $this->imagen,
                'act'  => $this->activo
            ]);
            return true;
        } catch (PDOException $e) {
            throw new Exception("Error al insertar artículo: " . $e->getMessage());
        }
    }

    
    public static function getNextCodigo(PDO $pdo)
    {
        
        $stmt = $pdo->query("
            SELECT codigo
            FROM articulos
            WHERE codigo REGEXP '^ART[0-9]{4}$'
            ORDER BY codigo DESC
            LIMIT 1
        ");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            
            $cod  = $row['codigo'];
           
            $numStr = substr($cod, 3); 
          
            $numInt = (int)$numStr;
            $nuevo = $numInt + 1;
        } else {
            
            $nuevo = 1;
        }

        
        $codigo = "ART" . str_pad($nuevo, 4, '0', STR_PAD_LEFT);
        return $codigo;
    }
}
