<?php
class Specialites {
    private $id;
    private $libelleSpec;

    public function __construct($id = null, $libelleSpec = null) {
        $this->id = $id;
        $this->libelleSpec = $libelleSpec;
    }

    public function getId() { return $this->id; }
    public function getLibelleSpec() { return $this->libelleSpec; }

    public function setId($id) { $this->id = $id; }
    public function setLibelleSpec($libelleSpec) { $this->libelleSpec = $libelleSpec; }
}
