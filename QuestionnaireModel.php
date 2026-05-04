<?php
class Personnels {
    private $id;
    private $nomPersonnel;
    private $prenomPersonnel;
    private $idService;
    private $idSpecialite;
    private $idRole;

    public function __construct(
        $id = null,
        $nomPersonnel = null,
        $prenomPersonnel = null,
        $idService = null,
        $idSpecialite = null,
        $idRole = null
    ) {
        $this->id = $id;
        $this->nomPersonnel = $nomPersonnel;
        $this->prenomPersonnel = $prenomPersonnel;
        $this->idService = $idService;
        $this->idSpecialite = $idSpecialite;
        $this->idRole = $idRole;
    }

    public function getId() { return $this->id; }
    public function getNomPersonnel() { return $this->nomPersonnel; }
    public function getPrenomPersonnel() { return $this->prenomPersonnel; }
    public function getIdService() { return $this->idService; }
    public function getIdSpecialite() { return $this->idSpecialite; }
    public function getIdRole() { return $this->idRole; }

    public function setId($id) { $this->id = $id; }
    public function setNomPersonnel($nomPersonnel) { $this->nomPersonnel = $nomPersonnel; }
    public function setPrenomPersonnel($prenomPersonnel) { $this->prenomPersonnel = $prenomPersonnel; }
    public function setIdService($idService) { $this->idService = $idService; }
    public function setIdSpecialite($idSpecialite) { $this->idSpecialite = $idSpecialite; }
    public function setIdRole($idRole) { $this->idRole = $idRole; }
}
