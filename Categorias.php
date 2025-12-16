<?php


class Categorias
{
   
    public static function getAll(PDO $pdo)
    {
        $sql = 'SELECT * FROM categorias WHERE activo = 1';
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
