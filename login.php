<?php
class Stades {
    private $id;
    private $nomStade;

    public function __construct($id = null, $nomStade = null) {
        $this->id = $id;
        $this->nomStade = $nomStade;
    }

    public function getId() { return $this->id; }
    public function getNomStade() { return $this->nomStade; }

    public function setId($id) { $this->id = $id; }
    public function setNomStade($nomStade) { $this->nomStade = $nomStade; }
}