<?php
    class Client{
        private string $nom;
        private string $prenom;
        private string $telephone;
        private ?int $id;

        public function __construct($nom, $prenom, $telephone, ?int $id = null) {

            if(strlen($nom) < 2 || strlen($nom) > 40){

                throw new InvalidArgumentException(
                    'Le nom doit contenir entre 2 et 40 caractères.'
                );

            }

            if(!preg_match('/^06[0-9]{8}$/', $telephone)){
                throw new InvalidArgumentException(
                    'Le téléphone doit respecter le format 06XXXXXXXX.'
                );
            }

            $this->nom = $nom;
            $this->prenom = $prenom;
            $this->telephone = $telephone;
            $this->id = $id;

        }

        public function nomComplet(){
            return $this->prenom . ' ' . $this->nom;
        }

        public function getNom(): string {
            return $this->nom;    
        }

        public function getPrenom() : string {
            return $this->prenom;
        }

        public function getTelephone() : string {
            return $this->telephone;
        }

        public function getId(): ?int {
            return $this->id;
        }
    }

?>