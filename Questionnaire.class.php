<?php
class Patients {
    private $id;
    private $nomPat;
    private $prenomPat;
    private $dateNaisPat;
    private $sexe;
    private $numDossierClinique;
    private $mailPat;
    private $mdpPat;

    public function __construct(
        $id = null,
        $nomPat = null,
        $prenomPat = null,
        $dateNaisPat = null,
        $sexe = null,
        $numDossierClinique = null,
        $mailPat = null,
        $mdpPat = null
    ) {
        $this->id = $id;
        $this->nomPat = $nomPat;
        $this->prenomPat = $prenomPat;
        $this->dateNaisPat = $dateNaisPat;
        $this->sexe = $sexe;
        $this->numDossierClinique = $numDossierClinique;
        $this->mailPat = $mailPat;
        $this->mdpPat = $mdpPat;
    }

    public function getId() { return $this->id; }
    public function getNomPat() { return $this->nomPat; }
    public function getPrenomPat() { return $this->prenomPat; }
    public function getDateNaisPat() { return $this->dateNaisPat; }
    public function getSexe() { return $this->sexe; }
    public function getNumDossierClinique() { return $this->numDossierClinique; }
    public function getMailPat() { return $this->mailPat; }
    public function getMdpPat() { return $this->mdpPat; }

    public function setId($id) { $this->id = $id; }
    public function setNomPat($nomPat) { $this->nomPat = $nomPat; }
    public function setPrenomPat($prenomPat) { $this->prenomPat = $prenomPat; }
    public function setDateNaisPat($dateNaisPat) { $this->dateNaisPat = $dateNaisPat; }
    public function setSexe($sexe) { $this->sexe = $sexe; }
    public function setNumDossierClinique($numDossierClinique) { $this->numDossierClinique = $numDossierClinique; }
    public function setMailPat($mailPat) { $this->mailPat = $mailPat; }
    public function setMdpPat($mdpPat) { $this->mdpPat = $mdpPat; }
}
