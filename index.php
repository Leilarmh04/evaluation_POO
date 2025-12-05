<?php

class Vetement {
    private $id;
    private $nom;
    private $categorie;
    private $prix;

    public function __construct ($id,  $nom, $categorie,  $prix)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->categorie = $categorie;
        $this->prix =  $prix;
    }

    // total() peermet de faire le calcule total en fonction de la quantiter de l'article
    public function total( $quantiter )
    {
        return $this->prix * $quantiter;
    }

    // permet de typer toutes les proprieté et methodes de la classe 
    public function afficher()
    {
        echo "id : ($this->id)<br>";
        echo "nom : ($this->nom)<br>";
        echo "catégorie : ($this->categorie) <br>";
        echo "prix : ($this->prix) €<br>";
    }
}

// Permet de cree des paramettres dans la variable $robe
$robe = new Vetement(1, "Robe", "Femme", 30.00);

$robe->afficher();

// Permet d'afficher le total a payer en fonction des quantitees d'articles
echo "Prix total pour 3 articles : " . $robe->total(3) . " €";
