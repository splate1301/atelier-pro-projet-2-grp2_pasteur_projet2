<?php
require_once __DIR__ . '/Model.php';

class AuthModel extends Model {

    /**
     * Cherche un patient par email
     */
    public function findPatientByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare("
            SELECT id, nomPat, prenomPat, mailPat, mdpPat, 'patient' AS userType
            FROM Patients
            WHERE mailPat = :email
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Cherche un personnel par email avec son rôle et service
     */
    public function findPersonnelByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare("
            SELECT p.id, p.nomPersonnel, p.prenomPersonnel, p.mdpPersonnel,
                   r.libelleRole, s.libelleServ, sp.libelleSpec,
                   'personnel' AS userType
            FROM Personnels p
            LEFT JOIN Roles r      ON r.id  = p.idRole
            LEFT JOIN Services s   ON s.id  = p.idService
            LEFT JOIN Specialites sp ON sp.id = p.idSpecialite
            WHERE p.mailPersonnel = :email
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }
}