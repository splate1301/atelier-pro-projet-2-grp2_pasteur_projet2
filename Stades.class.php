<?php
class Reponses {
    private $idPatient;
    private $idEtude;
    private $numRep;
    private $dateRep;

    public function __construct(
        $idPatient = null,
        $idEtude = null,
        $numRep = null,
        $dateRep = null
    ) {
        $this->idPatient = $idPatient;
        $this->idEtude = $idEtude;
        $this->numRep = $numRep;
        $this->dateRep = $dateRep;
    }

    public function getIdPatient() { return $this->idPatient; }
    public function getIdEtude() { return $this->idEtude; }
    public function getNumRep() { return $this->numRep; }
    public function getDateRep() { return $this->dateRep; }

    public function setIdPatient($idPatient) { $this->idPatient = $idPatient; }
    public function setIdEtude($idEtude) { $this->idEtude = $idEtude; }
    public function setNumRep($numRep) { $this->numRep = $numRep; }
    public function setDateRep($dateRep) { $this->dateRep = $dateRep; }
}
