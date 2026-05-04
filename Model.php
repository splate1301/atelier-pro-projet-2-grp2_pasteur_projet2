<?php
class DetailTheme {
    private $idQuestionnaire;
    private $idTheme;

    public function __construct($idQuestionnaire = null, $idTheme = null) {
        $this->idQuestionnaire = $idQuestionnaire;
        $this->idTheme = $idTheme;
    }

    public function getIdQuestionnaire() { return $this->idQuestionnaire; }
    public function getIdTheme() { return $this->idTheme; }

    public function setIdQuestionnaire($idQuestionnaire) { $this->idQuestionnaire = $idQuestionnaire; }
    public function setIdTheme($idTheme) { $this->idTheme = $idTheme; }
}
