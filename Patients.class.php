<?php
class Maladies {
    private $id;
    private $nomMaladie;

    public function __construct($id = null, $nomMaladie = null) {
        $this->id = $id;
        $this->nomMaladie = $nomMaladie;
    }

    public function getId() { return $this->id; }
    public function getNomMaladie() { return $this->nomMaladie; }

    public function setId($id) { $this->id = $id; }
    public function setNomMaladie($nomMaladie) { $this->nomMaladie = $nomMaladie; }
}
