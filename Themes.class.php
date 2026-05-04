<?php
class Roles {
    private $id;
    private $libelleRole;

    public function __construct($id = null, $libelleRole = null) {
        $this->id = $id;
        $this->libelleRole = $libelleRole;
    }

    public function getId() { return $this->id; }
    public function getLibelleRole() { return $this->libelleRole; }

    public function setId($id) { $this->id = $id; }
    public function setLibelleRole($libelleRole) { $this->libelleRole = $libelleRole; }
}