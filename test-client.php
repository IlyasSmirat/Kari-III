<?php
    require_once __DIR__ . '/classes/Client.php';

    $client1 = new Client();

    $client1->nom = 'Amrani';

    $client1->prenom = 'Sara';

    $client1->telephone = '0600000001';

    echo $client1->nomComplet();

    echo '<br>';

    $client2 = new Client();

    $client2->nom = 'Bennani';

    $client2->prenom = 'Karim';

    $client2->telephone = '0600000002';

    echo $client2->nomComplet();

    echo '<br>';
?>