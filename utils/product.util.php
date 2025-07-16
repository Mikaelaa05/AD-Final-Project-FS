<?php
function getAllProducts($pdo, $onlyListed = true)
{
    $sql = 'SELECT * FROM products';
    if ($onlyListed) {
        $sql .= ' WHERE is_listed = true';
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}