
<?php
class Rectangle{
    private $longeur;
    private $largeur;

    function __construct($lon, $lar)
    {
        $this->longueur = $lon;
        $this->largeur = $lar;
    }
    function calculPerimetre(){
        return ($this->longeur + $this->largeur) * 2;
    }

    function calculeSurface(){
        return $this->longueur * $this->largeur;
    }
    function affiche()
    {
        $msg = "Le perimetre est ".$this->calculPerimetre()." et la surface est ".$this->calculeSurface();
        return $msg;
    }
}
?>