<?php
class Themes {
    private $id;
    private $libelleTheme;

    public function __construct($id = null, $libelleTheme = null) {
        $this->id = $id;
        $this->libelleTheme = $libelleTheme;
    }

    public function getId() { return $this->id; }
    public function getLibelleTheme() { return $this->libelleTheme; }

    public function setId($id) { $this->id = $id; }
    public function setLibelleTheme($libelleTheme) { $this->libelleTheme = $libelleTheme; }
}
