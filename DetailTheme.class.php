<?php
class Consultations {
    private $idPatient;
    private $idEtude;
    private $numVisite;
    private $dateConsultation;
    private $idChirurgien;

    public function __construct(
        $idPatient = null,
        $idEtude = null,
        $numVisite = null,
        $dateConsultation = null,
        $idChirurgien = null
    ) {
        $this->idPatient = $idPatient;
        $this->idEtude = $idEtude;
        $this->numVisite = $numVisite;
        $this->dateConsultation = $dateConsultation;
        $this->idChirurgien = $idChirurgien;
    }

    public function getIdPatient() { return $this->idPatient; }
    public function getIdEtude() { return $this->idEtude; }
    public function getNumVisite() { return $this->numVisite; }
    public function getDateConsultation() { return $this->dateConsultation; }
    public function getIdChirurgien() { return $this->idChirurgien; }

    public function setIdPatient($idPatient) { $this->idPatient = $idPatient; }
    public function setIdEtude($idEtude) { $this->idEtude = $idEtude; }
    public function setNumVisite($numVisite) { $this->numVisite = $numVisite; }
    public function setDateConsultation($dateConsultation) { $this->dateConsultation = $dateConsultation; }
    public function setIdChirurgien($idChirurgien) { $this->idChirurgien = $idChirurgien; }
}
