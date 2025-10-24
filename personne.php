<?php
class Personne {
    private $nom ;
    private $prenom;
    private $age;

    
    public function getPrenom() {
        return $this->prenom;
    }
    public function getNom() {
        return $this->nom;
    }
    public function getAge() {
        return $this->age;
    }

    public function getPoids(){
        return $this->poids;
    }

    
    public function setPrenom($p) {
        $this->prenom = $p;
    }
    public function setNom($p) {
        $this->nom = $p;  
    }
    public function setAge($p) {
        $this->age = (int)$p;
    }
    public function setPoids($p){
        $this->poids = $p;
    }

    
    function affiche() {
        echo $this->prenom . " " . $this->nom . ", tu as " . $this->age . " ans" .",tu pese " .$this->poids . "kg";
    }
}

$p = new Personne();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    extract($_POST);

    $p->setPrenom($prenom);
    $p->setNom($nom);
    $p->setAge($age);
    $p->setpoids($poids);

    
    $p->affiche();
}
?>
