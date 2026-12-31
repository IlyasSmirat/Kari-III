<?php
    class Vehicule{
        
        private string $marque;
        private string $modele;
        private string $immatriculation;
        private int $anne;
        private string $carburant;
        private string $couleur;
        private int $kilometrage;
        private int $prix_jour;
        private ?int $id;

        public function __construct($marque, $modele, $immatriculation, $annee, $carburant, $couleur, $kilometrage, $prix_jour, ?int $id = null)
        {
            if(strlen($marque) > 40){
                throw new InvalidArgumentException(
                    'La marque ne doit pas dépasser 40 caractères.'
                );
            }

            if(strlen($modele) > 40){
                throw new InvalidArgumentException(
                    'Le modèle ne doit pas dépasser 40 caractères.'
                );
            }

            if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {
                throw new InvalidArgumentException(
                    'L’immatriculation doit respecter le format 12345-A-6.'
                );
            }

            if(filter_var($annee, FILTER_VALIDATE_INT) === false
            || $annee < 1900
            || $annee > date('Y')){
                throw new InvalidArgumentException(
                    'L’année doit être un entier entre 1900 et ' . date('Y') . '.'
                );
            }

            if(filter_var($prix_jour, FILTER_VALIDATE_INT) === false
            || $prix_jour < 20000
            || $prix_jour > 80000){
                throw new InvalidArgumentException(
                    'Le prix doit être entre 20000 et 80000 centimes.'
                );
            }

            $carburantAutorises = ['Essence', 'Diesel', 'Hybride', 'Électrique'];

            if(!in_array($carburant, $carburantAutorises, true)){
                throw new InvalidArgumentException(
                    'Le carburant doit être Essence, Diesel, Hybride ou Électrique.'
                );
            }

            if(filter_var($kilometrage, FILTER_VALIDATE_INT) === false
            || $kilometrage < 0){
                throw new InvalidArgumentException(
                    'Le kilométrage doit être un entier positif ou égal à zéro.'
                );
            }

            $this->marque = $marque;
            $this->modele = $modele;
            $this->immatriculation = $immatriculation;
            $this->anne = $annee;
            $this->carburant = $carburant;
            $this->couleur = $couleur;
            $this->kilometrage = $kilometrage;
            $this->prix_jour = $prix_jour;
            $this->id = $id;

            
            }

            public function getMarque() : string{
                return $this->marque;
            }

            public function getModele() : string {
                return $this->modele;
            }

            public function getImmatriculation() : string {
                return $this->immatriculation;
            }

            public function getAnnee() : string {
                return $this->anne;
            }

            public function getCarburant() : string {
                return $this->carburant;
            }

            public function getCouleur() : string {
                return $this->couleur;
            }

            public function getKilometrage() : int {
                return $this->kilometrage;
            }

            public function getPrix_jour() : int {
                return $this->prix_jour;
            }

            public function getId() : ?int {
                return $this->id;
            }
            
            public function prixPour(int $jours) : int {
                return $this->prix_jour * $jours;
            }
    }
?>