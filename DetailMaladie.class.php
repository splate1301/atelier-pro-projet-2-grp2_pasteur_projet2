<?php
require_once 'Personnels.php';

class Chirurgien extends Personnels {

    public function __construct(
        $id = null,
        $nomPersonnel = null,
        $prenomPersonnel = null,
        $idService = null,
        $idSpecialite = null,
        $idRole = null
    ) {
        parent::__construct($id, $nomPersonnel, $prenomPersonnel, $idService, $idSpecialite, $idRole);
    }
}
