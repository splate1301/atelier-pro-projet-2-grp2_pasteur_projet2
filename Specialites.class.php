<?php
class Questions {
    private $idTheme;
    private $numQuest;
    private $libelleQuestion;

    public function __construct(
        $idTheme = null,
        $numQuest = null,
        $libelleQuestion = null
    ) {
        $this->idTheme = $idTheme;
        $this->numQuest = $numQuest;
        $this->libelleQuestion = $libelleQuestion;
    }

    public function getIdTheme() { return $this->idTheme; }
    public function getNumQuest() { return $this->numQuest; }
    public function getLibelleQuestion() { return $this->libelleQuestion; }

    public function setIdTheme($idTheme) { $this->idTheme = $idTheme; }
    public function setNumQuest($numQuest) { $this->numQuest = $numQuest; }
    public function setLibelleQuestion($libelleQuestion) { $this->libelleQuestion = $libelleQuestion; }
}
