<?php
class QuestionSecrete {
    private $id;
    private $libelleQuestion;
    private $libelleReponse;
    private $idCompte;

    public function __construct(
        $id = null,
        $libelleQuestion = null,
        $libelleReponse = null,
        $idCompte = null
    ) {
        $this->id = $id;
        $this->libelleQuestion = $libelleQuestion;
        $this->libelleReponse = $libelleReponse;
        $this->idCompte = $idCompte;
    }

    public function getId() { return $this->id; }
    public function getLibelleQuestion() { return $this->libelleQuestion; }
    public function getLibelleReponse() { return $this->libelleReponse; }
    public function getIdCompte() { return $this->idCompte; }

    public function setId($id) { $this->id = $id; }
    public function setLibelleQuestion($libelleQuestion) { $this->libelleQuestion = $libelleQuestion; }
    public function setLibelleReponse($libelleReponse) { $this->libelleReponse = $libelleReponse; }
    public function setIdCompte($idCompte) { $this->idCompte = $idCompte; }
}
