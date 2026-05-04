<?php
class Organismes {
    private $id;
    private $nomOrg;

    public function __construct($id = null, $nomOrg = null) {
        $this->id = $id;
        $this->nomOrg = $nomOrg;
    }

    public function getId() { return $this->id; }
    public function getNomOrg() { return $this->nomOrg; }

    public function setId($id) { $this->id = $id; }
    public function setNomOrg($nomOrg) { $this->nomOrg = $nomOrg; }
}
