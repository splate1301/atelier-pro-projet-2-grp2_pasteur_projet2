<?php
class DetailEtude {
    private $idPatient;
    private $idEtude;
    private $dateInclusion;
    private $idEtatInclusion;

    public function __construct(
        $idPatient = null,
        $idEtude = null,
        $dateInclusion = null,
        $idEtatInclusion = null
    ) {
        $this->idPatient = $idPatient;
        $this->idEtude = $idEtude;
        $this->dateInclusion = $dateInclusion;
        $this->idEtatInclusion = $idEtatInclusion;
    }

    public function getIdPatient() { return $this->idPatient; }
    public function getIdEtude() { return $this->idEtude; }
    public function getDateInclusion() { return $this->dateInclusion; }
    public function getIdEtatInclusion() { return $this->idEtatInclusion; }

    public function setIdPatient($idPatient) { $this->idPatient = $idPatient; }
    public function setIdEtude($idEtude) { $this->idEtude = $idEtude; }
    public function setDateInclusion($dateInclusion) { $this->dateInclusion = $dateInclusion; }
    public function setIdEtatInclusion($idEtatInclusion) { $this->idEtatInclusion = $idEtatInclusion; }
}
