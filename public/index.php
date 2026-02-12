<?php
    declare(strict_types=1);
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
    
    function addition(int $a, int $b) {
    return $a + $b;
}
    
    function division(int $a, int $b) {
        if ($b === 0) {
            throw new Exception("Division par zéro interdite");
        }
        return $a / $b;
    }
    
    require __DIR__ . '/../src/utils.php';
    spl_autoload_register(function ($class) {
    require __DIR__ . '/../src/' . $class . '.php';
    });
    
    echo bonjour("Étudiant");
    echo "<br></br>";
    $p = new Personne();
    echo $p->saluer();
    echo "<br></br>";
    echo addition(4, 6);
    echo "<br></br>";

    
    try {
        echo division(10, 0);
    } catch (Exception $e) {
        echo "Erreur : " . $e->getMessage();
}
?>

