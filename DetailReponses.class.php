<?php
require_once __DIR__ . '/Model.php';

class ConsultationModel extends Model {

    public function findAllPatients(): array {
        $stmt = $this->pdo->prepare("
            SELECT id, nomPat, prenomPat, dateNaisPat, numDossierClinique
            FROM Patients ORDER BY nomPat, prenomPat
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAllMedecins(): array {
        $stmt = $this->pdo->prepare("
            SELECT p.id, p.nomPersonnel, p.prenomPersonnel, r.libelleRole, s.libelleSpec
            FROM Personnels p
            LEFT JOIN Roles r ON r.id = p.idRole
            LEFT JOIN Specialites s ON s.id = p.idSpecialite
            WHERE LOWER(r.libelleRole) IN ('médecin', 'medecin', 'chirurgien')
            ORDER BY p.nomPersonnel
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAllQuestionnaires(): array {
        $stmt = $this->pdo->prepare("SELECT id, libelleQuest FROM Questionnaire ORDER BY libelleQuest");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findEtudesPatient(int $idPatient): array {
        $stmt = $this->pdo->prepare("
            SELECT e.id, e.nomEtu FROM Etudes e
            INNER JOIN DetailEtude de ON de.idEtude = e.id
            WHERE de.idPatient = :idPatient
        ");
        $stmt->execute([':idPatient' => $idPatient]);
        return $stmt->fetchAll();
    }

    public function findPatientById(int $id): ?array {
        $stmt = $this->pdo->prepare("
            SELECT id, nomPat, prenomPat, dateNaisPat, numDossierClinique
            FROM Patients WHERE id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * RDV À VENIR du médecin (dateConsultation >= aujourd'hui)
     * avec statut questionnaire rempli ou non par le patient
     */
    public function findRdvAVenir(int $idMedecin): array {
        $stmt = $this->pdo->prepare("
            SELECT 
                c.idPatient, c.idEtude, c.numVisite, c.dateConsultation,
                c.idQuestionnaire,
                p.nomPat, p.prenomPat, p.numDossierClinique,
                e.nomEtu,
                q.libelleQuest
            FROM Consultations c
            INNER JOIN Patients p      ON p.id = c.idPatient
            INNER JOIN Etudes e        ON e.id = c.idEtude
            LEFT  JOIN Questionnaire q ON q.id = c.idQuestionnaire
            WHERE c.idChirurgien = :idMedecin
            AND c.dateConsultation >= CURDATE()
            ORDER BY c.dateConsultation ASC
        ");
        $stmt->execute([':idMedecin' => $idMedecin]);
        $rdvs = $stmt->fetchAll();

        // Pour chaque RDV, vérifie si le patient a rempli le questionnaire lié
        foreach ($rdvs as &$rdv) {
            $rdv['questionnaireRempli'] = false;
            if ($rdv['idQuestionnaire']) {
                $stmt2 = $this->pdo->prepare("
                    SELECT COUNT(*) as nb FROM Reponses
                    WHERE idPatient = :idPatient
                    AND idQuestionnaire = :idQuestionnaire
                ");
                $stmt2->execute([
                    ':idPatient'       => $rdv['idPatient'],
                    ':idQuestionnaire' => $rdv['idQuestionnaire'],
                ]);
                $rdv['questionnaireRempli'] = (int)$stmt2->fetch()['nb'] > 0;
            }
        }
        return $rdvs;
    }

    /**
     * Tous les RDV du médecin (passés + à venir)
     */
    public function findConsultationsMedecin(int $idMedecin): array {
        $stmt = $this->pdo->prepare("
            SELECT c.idPatient, c.idEtude, c.numVisite, c.dateConsultation,
                   c.idQuestionnaire,
                   p.nomPat, p.prenomPat, p.numDossierClinique,
                   e.nomEtu, q.libelleQuest
            FROM Consultations c
            INNER JOIN Patients p      ON p.id = c.idPatient
            INNER JOIN Etudes e        ON e.id = c.idEtude
            LEFT  JOIN Questionnaire q ON q.id = c.idQuestionnaire
            WHERE c.idChirurgien = :idMedecin
            ORDER BY c.dateConsultation DESC
        ");
        $stmt->execute([':idMedecin' => $idMedecin]);
        return $stmt->fetchAll();
    }

    /**
     * Réponses d'un patient pour un questionnaire spécifique
     * Retourne null si pas encore rempli
     */
    public function findReponsePatientQuestionnaire(int $idPatient, int $idQuestionnaire): ?array {
        $stmt = $this->pdo->prepare("
            SELECT r.numRep, r.idEtude, r.dateRep
            FROM Reponses r
            WHERE r.idPatient = :idPatient AND r.idQuestionnaire = :idQuestionnaire
            ORDER BY r.dateRep DESC LIMIT 1
        ");
        $stmt->execute([':idPatient' => $idPatient, ':idQuestionnaire' => $idQuestionnaire]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Détail des réponses pour affichage médecin
     */
    public function findDetailReponses(int $idPatient, int $idEtude, int $numRep): array {
        $stmt = $this->pdo->prepare("
            SELECT t.libelleTheme, q.libelleQuestion, dr.valRep, dr.numQuest, dr.idTheme
            FROM DetailReponses dr
            INNER JOIN Questions q ON q.idTheme = dr.idTheme AND q.numQuest = dr.numQuest
            INNER JOIN Themes t    ON t.id = dr.idTheme
            WHERE dr.idPatient = :idPatient AND dr.idEtude = :idEtude AND dr.numRep = :numRep
            ORDER BY t.id, dr.numQuest
        ");
        $stmt->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude, ':numRep' => $numRep]);
        return $stmt->fetchAll();
    }

    /**
     * Toutes les questions d'un questionnaire (pour affichage vide si non rempli)
     */
    public function findQuestionsQuestionnaire(int $idQuestionnaire): array {
        $stmt = $this->pdo->prepare("
            SELECT t.id as idTheme, t.libelleTheme, q.numQuest, q.libelleQuestion
            FROM Questions q
            INNER JOIN Themes t ON t.id = q.idTheme
            INNER JOIN DetailTheme dt ON dt.idTheme = t.id
            WHERE dt.idQuestionnaire = :idQuestionnaire
            ORDER BY t.id, q.numQuest
        ");
        $stmt->execute([':idQuestionnaire' => $idQuestionnaire]);
        return $stmt->fetchAll();
    }

    /**
     * Questionnaires remplis d'un patient
     */
    public function findReponsesPatient(int $idPatient): array {
        $stmt = $this->pdo->prepare("
            SELECT r.numRep, r.dateRep, r.idEtude, r.idQuestionnaire,
                   e.nomEtu, q.libelleQuest
            FROM Reponses r
            INNER JOIN Etudes e        ON e.id = r.idEtude
            INNER JOIN Questionnaire q ON q.id = r.idQuestionnaire
            WHERE r.idPatient = :idPatient
            ORDER BY r.dateRep DESC
        ");
        $stmt->execute([':idPatient' => $idPatient]);
        return $stmt->fetchAll();
    }

    public function creerConsultation(int $idPatient, int $idEtude, int $idChirurgien, string $date, ?int $idQuestionnaire): bool {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COALESCE(MAX(numVisite), 0) + 1 AS nextNum
                FROM Consultations WHERE idPatient = :idPatient AND idEtude = :idEtude
            ");
            $stmt->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude]);
            $numVisite = (int)$stmt->fetch()['nextNum'];

            $stmt2 = $this->pdo->prepare("
                INSERT INTO Consultations (idPatient, idEtude, numVisite, dateConsultation, idChirurgien, idQuestionnaire)
                VALUES (:idPatient, :idEtude, :numVisite, :date, :idChirurgien, :idQuestionnaire)
            ");
            $stmt2->execute([
                ':idPatient'       => $idPatient,
                ':idEtude'         => $idEtude,
                ':numVisite'       => $numVisite,
                ':date'            => $date,
                ':idChirurgien'    => $idChirurgien,
                ':idQuestionnaire' => $idQuestionnaire,
            ]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function findPatientsByMedecin(int $idMedecin): array {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT p.id, p.nomPat, p.prenomPat, p.numDossierClinique
            FROM Patients p
            INNER JOIN Consultations c ON c.idPatient = p.id
            WHERE c.idChirurgien = :idMedecin
            ORDER BY p.nomPat
        ");
        $stmt->execute([':idMedecin' => $idMedecin]);
        return $stmt->fetchAll();
    }

    public function findByPatientAndMedecin(int $idPatient, int $idMedecin): array {
        $stmt = $this->pdo->prepare("
            SELECT c.*, e.nomEtu, q.libelleQuest
            FROM Consultations c
            INNER JOIN Etudes e        ON e.id = c.idEtude
            LEFT  JOIN Questionnaire q ON q.id = c.idQuestionnaire
            WHERE c.idPatient = :idPatient AND c.idChirurgien = :idMedecin
            ORDER BY c.dateConsultation DESC
        ");
        $stmt->execute([':idPatient' => $idPatient, ':idMedecin' => $idMedecin]);
        return $stmt->fetchAll();
    }
}