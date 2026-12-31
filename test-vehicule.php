<?php 
    
    require_once __DIR__ . '/classes/Vehicule.php';

    try{

    $vehicule = new Vehicule(
        'Toyota',
        'Corolla',
        '12345-A-6',
        2022,
        'Essence',
        'Blanc',
        10000,
        20000
    );

    echo 'Véhicule créé';
    echo $vehicule->prixPour(3);

    } catch (InvalidArgumentException $e) {

    echo $e->getMessage();
    }
?>