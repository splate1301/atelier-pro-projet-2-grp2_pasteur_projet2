<?php
class Protocole {
    private $id;
    private $libelleProtocole;

    public function __construct($id = null, $libelleProtocole = null) {
        $this->id = $id;
        $this->libelleProtocole = $libelleProtocole;
    }

    public function getId() { return $this->id; }
    public function getLibelleProtocole() { return $this->libelleProtocole; }

    public function setId($id) { $this->id = $id; }
    public function setLibelleProtocole($libelleProtocole) { $this->libelleProtocole = $libelleProtocole; }
}
