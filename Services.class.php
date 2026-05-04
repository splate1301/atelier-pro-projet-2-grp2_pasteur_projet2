<?php
require_once __DIR__ . '/Model.php';

class QuestionnaireModel extends Model {

    public function findAll(): array {
        $stmt = $this->pdo->prepare("SELECT id, libelleQuest, descQuest FROM Questionnaire");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT id, libelleQuest, descQuest FROM Questionnaire WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findThemesByQuestionnaire(int $idQuestionnaire): array {
        $stmt = $this->pdo->prepare("
            SELECT t.id, t.libelleTheme FROM Themes t
            INNER JOIN DetailTheme dt ON dt.idTheme = t.id
            WHERE dt.idQuestionnaire = :idQuestionnaire ORDER BY t.id
        ");
        $stmt->execute([':idQuestionnaire' => $idQuestionnaire]);
        return $stmt->fetchAll();
    }

    public function findQuestionsByTheme(int $idTheme): array {
        $stmt = $this->pdo->prepare("SELECT numQuest, libelleQuestion FROM Questions WHERE idTheme = :idTheme ORDER BY numQuest");
        $stmt->execute([':idTheme' => $idTheme]);
        return $stmt->fetchAll();
    }

    public function findThemesAvecQuestions(int $idQuestionnaire): array {
        $themes = $this->findThemesByQuestionnaire($idQuestionnaire);
        foreach ($themes as &$theme) {
            $theme['questions'] = $this->findQuestionsByTheme((int)$theme['id']);
        }
        return $themes;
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

    public function aDejaRepondu(int $idPatient, int $idQuestionnaire): bool {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as nb FROM Reponses
            WHERE idPatient = :idPatient AND idQuestionnaire = :idQuestionnaire
        ");
        $stmt->execute([':idPatient' => $idPatient, ':idQuestionnaire' => $idQuestionnaire]);
        return (int)$stmt->fetch()['nb'] > 0;
    }

    /** Pour le patient connecté */
    public function findAllAvecStatut(int $idPatient): array {
        $questionnaires = $this->findAll();
        foreach ($questionnaires as &$q) {
            $q['dejaRepondu'] = $this->aDejaRepondu($idPatient, (int)$q['id']);
        }
        return $questionnaires;
    }

    /** Pour le médecin qui consulte un patient spécifique */
    public function findAllAvecStatutPatient(int $idPatient): array {
        return $this->findAllAvecStatut($idPatient);
    }

    public function findDerniereReponse(int $idPatient, int $idQuestionnaire): ?array {
        $stmt = $this->pdo->prepare("
            SELECT r.numRep, r.idEtude, r.dateRep FROM Reponses r
            WHERE r.idPatient = :idPatient AND r.idQuestionnaire = :idQuestionnaire
            ORDER BY r.dateRep DESC, r.numRep DESC LIMIT 1
        ");
        $stmt->execute([':idPatient' => $idPatient, ':idQuestionnaire' => $idQuestionnaire]);
        return $stmt->fetch() ?: null;
    }

    public function findDetailReponse(int $idPatient, int $idEtude, int $numRep): array {
        $stmt = $this->pdo->prepare("
            SELECT idTheme, numQuest, valRep FROM DetailReponses
            WHERE idPatient = :idPatient AND idEtude = :idEtude AND numRep = :numRep
        ");
        $stmt->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude, ':numRep' => $numRep]);
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['idTheme'] . '_' . $row['numQuest']] = $row['valRep'];
        }
        return $result;
    }

    public function reponseAppartientPatient(int $idPatient, int $idEtude, int $numRep): bool {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as nb FROM Reponses WHERE idPatient = :idPatient AND idEtude = :idEtude AND numRep = :numRep");
        $stmt->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude, ':numRep' => $numRep]);
        return (int)$stmt->fetch()['nb'] > 0;
    }

    public function etudeAppartientPatient(int $idPatient, int $idEtude): bool {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as nb FROM DetailEtude WHERE idPatient = :idPatient AND idEtude = :idEtude");
        $stmt->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude]);
        return (int)$stmt->fetch()['nb'] > 0;
    }

    public function questionAppartientQuestionnaire(int $idQuestionnaire, int $idTheme, int $numQuest): bool {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as nb FROM Questions q
            INNER JOIN DetailTheme dt ON dt.idTheme = q.idTheme
            WHERE dt.idQuestionnaire = :idQuestionnaire AND q.idTheme = :idTheme AND q.numQuest = :numQuest
        ");
        $stmt->execute([':idQuestionnaire' => $idQuestionnaire, ':idTheme' => $idTheme, ':numQuest' => $numQuest]);
        return (int)$stmt->fetch()['nb'] > 0;
    }

    private function getIdEtudeDefaut(int $idPatient): int {
        $etudes = $this->findEtudesPatient($idPatient);
        return !empty($etudes) ? (int)$etudes[0]['id'] : 1;
    }

    private function getNextNumRep(int $idPatient, int $idEtude): int {
        $stmt = $this->pdo->prepare("SELECT COALESCE(MAX(numRep), 0) + 1 AS nextNum FROM Reponses WHERE idPatient = :idPatient AND idEtude = :idEtude");
        $stmt->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude]);
        return (int)$stmt->fetch()['nextNum'];
    }

    private function validerReponses(int $idQuestionnaire, array $reponses): bool {
        foreach ($reponses as $rep) {
            $v = (int)$rep['valRep'];
            if ($v < 1 || $v > 5) return false;
            if (!$this->questionAppartientQuestionnaire($idQuestionnaire, (int)$rep['idTheme'], (int)$rep['numQuest'])) return false;
        }
        return true;
    }

    public function sauvegarderReponses(int $idPatient, int $idQuestionnaire, array $reponses): bool {
        if ($this->aDejaRepondu($idPatient, $idQuestionnaire)) return false;
        if (!$this->validerReponses($idQuestionnaire, $reponses)) return false;
        $idEtude = $this->getIdEtudeDefaut($idPatient);
        try {
            $this->pdo->beginTransaction();
            $numRep = $this->getNextNumRep($idPatient, $idEtude);
            $stmt = $this->pdo->prepare("INSERT INTO Reponses (idPatient, idEtude, numRep, dateRep, idQuestionnaire) VALUES (:idPatient, :idEtude, :numRep, CURDATE(), :idQuestionnaire)");
            $stmt->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude, ':numRep' => $numRep, ':idQuestionnaire' => $idQuestionnaire]);
            $stmt2 = $this->pdo->prepare("INSERT INTO DetailReponses (idPatient, idEtude, numRep, idTheme, numQuest, valRep) VALUES (:idPatient, :idEtude, :numRep, :idTheme, :numQuest, :valRep)");
            foreach ($reponses as $rep) {
                $stmt2->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude, ':numRep' => $numRep, ':idTheme' => (int)$rep['idTheme'], ':numQuest' => (int)$rep['numQuest'], ':valRep' => (int)$rep['valRep']]);
            }
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function modifierReponses(int $idPatient, int $idEtude, int $numRep, int $idQuestionnaire, array $reponses): bool {
        if (!$this->reponseAppartientPatient($idPatient, $idEtude, $numRep)) return false;
        if (!$this->validerReponses($idQuestionnaire, $reponses)) return false;
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare("UPDATE Reponses SET dateRep = CURDATE() WHERE idPatient = :idPatient AND idEtude = :idEtude AND numRep = :numRep");
            $stmt->execute([':idPatient' => $idPatient, ':idEtude' => $idEtude, ':numRep' => $numRep]);
            $stmt2 = $this->pdo->prepare("UPDATE DetailReponses SET valRep = :valRep WHERE idPatient = :idPatient AND idEtude = :idEtude AND numRep = :numRep AND idTheme = :idTheme AND numQuest = :numQuest");
            foreach ($reponses as $rep) {
                $stmt2->execute([':valRep' => (int)$rep['valRep'], ':idPatient' => $idPatient, ':idEtude' => $idEtude, ':numRep' => $numRep, ':idTheme' => (int)$rep['idTheme'], ':numQuest' => (int)$rep['numQuest']]);
            }
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}