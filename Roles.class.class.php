<?php
class Questionnaire {
    private $id;
    private $libelleQuest;
    private $descQuest;

    public function __construct($id = null, $libelleQuest = null, $descQuest = null) {
        $this->id = $id;
        $this->libelleQuest = $libelleQuest;
        $this->descQuest = $descQuest;
    }

    public function getId() { return $this->id; }
    public function getLibelleQuest() { return $this->libelleQuest; }
    public function getDescQuest() { return $this->descQuest; }

    public function setId($id) { $this->id = $id; }
    public function setLibelleQuest($libelleQuest) { $this->libelleQuest = $libelleQuest; }
    public function setDescQuest($descQuest) { $this->descQuest = $descQuest; }
}
