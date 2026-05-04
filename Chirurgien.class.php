<?php
require_once __DIR__ . '/../models/ConsultationModel.php';
require_once __DIR__ . '/../models/QuestionnaireModel.php';

class ConsultationController {

    private ConsultationModel $model;

    public function __construct() {
        $this->model = new ConsultationModel();
    }

    // ══════════════════════════════════════════
    // MÉDECIN
    // ══════════════════════════════════════════

    /**
     * US04/US06 — RDV à venir avec questionnaires (remplis ou vides)
     */
    public function mesRdv(): void {
        $this->checkAuth('personnel');
        $rdvs = $this->model->findRdvAVenir($_SESSION['user_id']);

        // Pour chaque RDV, charge le détail ou les questions vides
        foreach ($rdvs as &$rdv) {
            if (empty($rdv['idQuestionnaire'])) continue;

            if ($rdv['questionnaireRempli']) {
                // Charge les réponses du patient
                $reponse = $this->model->findReponsePatientQuestionnaire(
                    $rdv['idPatient'],
                    $rdv['idQuestionnaire']
                );
                if ($reponse) {
                    $rdv['detail']      = $this->model->findDetailReponses($rdv['idPatient'], $reponse['idEtude'], $reponse['numRep']);
                    $rdv['dateReponse'] = $reponse['dateRep'];
                }
            } else {
                // Charge les questions vides
                $rdv['questionsVides'] = $this->model->findQuestionsQuestionnaire($rdv['idQuestionnaire']);
            }
        }

        require_once __DIR__ . '/../views/consultation/rdv_medecin.php';
    }

    public function medecinPatients(): void {
        $this->checkAuth('personnel');
        $patients = $this->model->findPatientsByMedecin($_SESSION['user_id']);
        require_once __DIR__ . '/../views/medecin/patients.php';
    }

    public function medecinPatientDetail(): void {
        $this->checkAuth('personnel');
        $idPatient = filter_input(INPUT_GET, 'idPatient', FILTER_VALIDATE_INT);
        if (!$idPatient) { header('Location: index.php?page=medecin_patients'); exit; }
        $consultations      = $this->model->findByPatientAndMedecin($idPatient, $_SESSION['user_id']);
        $questionnaireModel = new QuestionnaireModel();
        $questionnaires     = $questionnaireModel->findAllAvecStatutPatient($idPatient);
        require_once __DIR__ . '/../views/medecin/patient_detail.php';
    }

    public function medecinVoirReponses(): void {
        $this->checkAuth('personnel');
        $idPatient       = filter_input(INPUT_GET, 'idPatient',       FILTER_VALIDATE_INT);
        $idQuestionnaire = filter_input(INPUT_GET, 'idQuestionnaire', FILTER_VALIDATE_INT);
        if (!$idPatient || !$idQuestionnaire) { header('Location: index.php?page=medecin_patients'); exit; }
        $questionnaireModel = new QuestionnaireModel();
        $questionnaire      = $questionnaireModel->findById($idQuestionnaire);
        $derniereReponse    = $questionnaireModel->findDerniereReponse($idPatient, $idQuestionnaire);
        if (!$derniereReponse) { header('Location: index.php?page=medecin_patient_detail&idPatient=' . $idPatient); exit; }
        $themes            = $questionnaireModel->findThemesAvecQuestions($idQuestionnaire);
        $valeursExistantes = $questionnaireModel->findDetailReponse($idPatient, $derniereReponse['idEtude'], $derniereReponse['numRep']);
        $dateReponse       = $derniereReponse['dateRep'];
        require_once __DIR__ . '/../views/medecin/voir_reponses.php';
    }

    public function voirQuestionnaires(): void {
        $this->checkAuth('personnel');
        $idPatient = filter_input(INPUT_GET, 'idPatient', FILTER_VALIDATE_INT);
        if (!$idPatient) { header('Location: index.php?page=mes_rdv'); exit; }
        $patient  = $this->model->findPatientById($idPatient);
        $reponses = $this->model->findReponsesPatient($idPatient);
        require_once __DIR__ . '/../views/consultation/questionnaires_patient.php';
    }

    public function voirDetail(): void {
        $this->checkAuth('personnel');
        $idPatient = filter_input(INPUT_GET, 'idPatient', FILTER_VALIDATE_INT);
        $idEtude   = filter_input(INPUT_GET, 'idEtude',   FILTER_VALIDATE_INT);
        $numRep    = filter_input(INPUT_GET, 'numRep',    FILTER_VALIDATE_INT);
        if (!$idPatient || !$idEtude || !$numRep) { header('Location: index.php?page=mes_rdv'); exit; }
        $patient = $this->model->findPatientById($idPatient);
        $detail  = $this->model->findDetailReponses($idPatient, $idEtude, $numRep);
        require_once __DIR__ . '/../views/consultation/detail_reponses.php';
    }

    // ══════════════════════════════════════════
    // ASSISTANTE
    // ══════════════════════════════════════════

    public function creer(): void {
        $this->checkAuth('personnel');
        $patients       = $this->model->findAllPatients();
        $medecins       = $this->model->findAllMedecins();
        $questionnaires = $this->model->findAllQuestionnaires();
        require_once __DIR__ . '/../views/consultation/creer.php';
    }

    public function assistanteCreerRdv(): void {
        $this->creer();
    }

    public function submit(): void {
        $this->checkAuth('personnel');
        $idPatient       = filter_input(INPUT_POST, 'idPatient',       FILTER_VALIDATE_INT);
        $idEtude         = filter_input(INPUT_POST, 'idEtude',         FILTER_VALIDATE_INT);
        $idChirurgien    = filter_input(INPUT_POST, 'idChirurgien',    FILTER_VALIDATE_INT);
        $idQuestionnaire = filter_input(INPUT_POST, 'idQuestionnaire', FILTER_VALIDATE_INT) ?: null;
        $date            = trim($_POST['dateConsultation'] ?? '');
        if (!$idPatient || !$idEtude || !$idChirurgien || empty($date)) {
            header('Location: index.php?page=consultation_creer&erreur=1'); exit;
        }
        $succes = $this->model->creerConsultation($idPatient, $idEtude, $idChirurgien, $date, $idQuestionnaire);
        header('Location: index.php?page=consultation_creer&' . ($succes ? 'succes=1' : 'erreur=1'));
        exit;
    }

    public function assistanteSauvegarderRdv(): void {
        $this->submit();
    }

    public function getEtudes(): void {
        $this->checkAuth('personnel');
        $idPatient = filter_input(INPUT_GET, 'idPatient', FILTER_VALIDATE_INT);
        if (!$idPatient) { echo json_encode([]); exit; }
        header('Content-Type: application/json');
        echo json_encode($this->model->findEtudesPatient($idPatient));
        exit;
    }

    public function assistanteListe(): void {
        $this->checkAuth('personnel');
        $medecins  = $this->model->findAllMedecins();
        $idMedecin = filter_input(INPUT_GET, 'idMedecin', FILTER_VALIDATE_INT);
        $rdvs      = $idMedecin ? $this->model->findConsultationsMedecin($idMedecin) : [];
        require_once __DIR__ . '/../views/assistante/liste_rdv.php';
    }

    private function checkAuth(string $type): void {
        if (empty($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== $type) {
            header('Location: index.php');
            exit;
        }
    }
}