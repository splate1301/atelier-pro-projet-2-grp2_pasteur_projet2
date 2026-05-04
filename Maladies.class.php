<?php
class DetailReponses {
    private $id;
    private $idPatient;
    private $idEtude;
    private $numRep;
    private $idTheme;
    private $numQuest;
    private $valRep;

    public function __construct(
        $id = null,
        $idPatient = null,
        $idEtude = null,
        $numRep = null,
        $idTheme = null,
        $numQuest = null,
        $valRep = null
    ) {
        $this->id = $id;
        $this->idPatient = $idPatient;
        $this->idEtude = $idEtude;
        $this->numRep = $numRep;
        $this->idTheme = $idTheme;
        $this->numQuest = $numQuest;
        $this->valRep = $valRep;
    }

    public function getId() { return $this->id; }
    public function getIdPatient() { return $this->idPatient; }
    public function getIdEtude() { return $this->idEtude; }
    public function getNumRep() { return $this->numRep; }
    public function getIdTheme() { return $this->idTheme; }
    public function getNumQuest() { return $this->numQuest; }
    public function getValRep() { return $this->valRep; }

    public function setId($id) { $this->id = $id; }
    public function setIdPatient($idPatient) { $this->idPatient = $idPatient; }
    public function setIdEtude($idEtude) { $this->idEtude = $idEtude; }
    public function setNumRep($numRep) { $this->numRep = $numRep; }
    public function setIdTheme($idTheme) { $this->idTheme = $idTheme; }
    public function setNumQuest($numQuest) { $this->numQuest = $numQuest; }
    public function setValRep($valRep) { $this->valRep = $valRep; }
}
