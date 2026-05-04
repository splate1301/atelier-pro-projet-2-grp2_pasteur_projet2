<?php
class EtatInclusion {
    private $id;
    private $libelleEtat;

    public function __construct($id = null, $libelleEtat = null) {
        $this->id = $id;
        $this->libelleEtat = $libelleEtat;
    }

    public function getId() { return $this->id; }
    public function getLibelleEtat() { return $this->libelleEtat; }

    public function setId($id) { $this->id = $id; }
    public function setLibelleEtat($libelleEtat) { $this->libelleEtat = $libelleEtat; }
}
