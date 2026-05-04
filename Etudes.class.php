<?php
class DetailMaladie {
    private $idPatient;
    private $idMaladie;
    private $dateDiag;
    private $idStade;
    private $idOrgane;

    public function __construct(
        $idPatient = null,
        $idMaladie = null,
        $dateDiag = null,
        $idStade = null,
        $idOrgane = null
    ) {
        $this->idPatient = $idPatient;
        $this->idMaladie = $idMaladie;
        $this->dateDiag = $dateDiag;
        $this->idStade = $idStade;
        $this->idOrgane = $idOrgane;
    }

    public function getIdPatient() { return $this->idPatient; }
    public function getIdMaladie() { return $this->idMaladie; }
    public function getDateDiag() { return $this->dateDiag; }
    public function getIdStade() { return $this->idStade; }
    public function getIdOrgane() { return $this->idOrgane; }

    public function setIdPatient($idPatient) { $this->idPatient = $idPatient; }
    public function setIdMaladie($idMaladie) { $this->idMaladie = $idMaladie; }
    public function setDateDiag($dateDiag) { $this->dateDiag = $dateDiag; }
    public function setIdStade($idStade) { $this->idStade = $idStade; }
    public function setIdOrgane($idOrgane) { $this->idOrgane = $idOrgane; }
}
