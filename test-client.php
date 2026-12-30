<?php
    require_once __DIR__ . '/classes/Client.php';

    try{

        $client1 = new Client('Amrani', 'Sara', '0600000001');

        echo $client1->nomComplet();

        echo '<br>';

        $client2 = new Client('Bennani', 'Karim', '0600000002');

        echo $client2->nomComplet();

        echo '<br>';

        echo $client1->getNom();
    
        echo $client1->getPrenom();

        echo $client1->getTelephone();

    } catch(InvalidArgumentException $e){

        echo $e->getMessage();

    }
?>