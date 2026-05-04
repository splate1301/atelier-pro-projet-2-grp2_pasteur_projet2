<?php
class Organes {
    private $id;
    private $nomOrgane;

    public function __construct($id = null, $nomOrgane = null) {
        $this->id = $id;
        $this->nomOrgane = $nomOrgane;
    }

    public function getId() { return $this->id; }
    public function getNomOrgane() { return $this->nomOrgane; }

    public function setId($id) { $this->id = $id; }
    public function setNomOrgane($nomOrgane) { $this->nomOrgane = $nomOrgane; }
}
