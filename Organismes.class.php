<?php
class Etudes {
    private $id;
    private $nomEtu;
    private $descEtude;
    private $dateDebEtu;
    private $dateFinEtu;
    private $idOrganisme;
    private $idProtocole;
    private $idQuestionnaire;
    private $idChirurgien;

    public function __construct(
        $id = null,
        $nomEtu = null,
        $descEtude = null,
        $dateDebEtu = null,
        $dateFinEtu = null,
        $idOrganisme = null,
        $idProtocole = null,
        $idQuestionnaire = null,
        $idChirurgien = null
    ) {
        $this->id = $id;
        $this->nomEtu = $nomEtu;
        $this->descEtude = $descEtude;
        $this->dateDebEtu = $dateDebEtu;
        $this->dateFinEtu = $dateFinEtu;
        $this->idOrganisme = $idOrganisme;
        $this->idProtocole = $idProtocole;
        $this->idQuestionnaire = $idQuestionnaire;
        $this->idChirurgien = $idChirurgien;
    }

    public function getId() { return $this->id; }
    public function getNomEtu() { return $this->nomEtu; }
    public function getDescEtude() { return $this->descEtude; }
    public function getDateDebEtu() { return $this->dateDebEtu; }
    public function getDateFinEtu() { return $this->dateFinEtu; }
    public function getIdOrganisme() { return $this->idOrganisme; }
    public function getIdProtocole() { return $this->idProtocole; }
    public function getIdQuestionnaire() { return $this->idQuestionnaire; }
    public function getIdChirurgien() { return $this->idChirurgien; }

    public function setId($id) { $this->id = $id; }
    public function setNomEtu($nomEtu) { $this->nomEtu = $nomEtu; }
    public function setDescEtude($descEtude) { $this->descEtude = $descEtude; }
    public function setDateDebEtu($dateDebEtu) { $this->dateDebEtu = $dateDebEtu; }
    public function setDateFinEtu($dateFinEtu) { $this->dateFinEtu = $dateFinEtu; }
    public function setIdOrganisme($idOrganisme) { $this->idOrganisme = $idOrganisme; }
    public function setIdProtocole($idProtocole) { $this->idProtocole = $idProtocole; }
    public function setIdQuestionnaire($idQuestionnaire) { $this->idQuestionnaire = $idQuestionnaire; }
    public function setIdChirurgien($idChirurgien) { $this->idChirurgien = $idChirurgien; }
}
