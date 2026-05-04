<?php
// Inclusion du fichier contenant la classe QuestionnaireModel pour interagir avec la base de données
require_once __DIR__ . '/../models/QuestionnaireModel.php';

class QuestionnaireController {

    // Propriété privée pour stocker l'instance du modèle
    private QuestionnaireModel $model;

    /**
     * Constructeur : initialise le modèle à chaque création d'une instance du contrôleur
     */
    public function __construct() {
        $this->model = new QuestionnaireModel();
    }

    /**
     * Affiche la liste des questionnaires disponibles pour le patient
     */
    public function index(): void {
        // Vérifie si l'utilisateur est connecté et est un patient
        $this->checkAuth();
        // Récupère tous les questionnaires avec leur statut (rempli ou non) pour l'utilisateur actuel
        $questionnaires = $this->model->findAllAvecStatut($_SESSION['user_id']);
        // Charge la vue qui affiche la liste des questionnaires
        require_once __DIR__ . '/../views/questionnaire/liste.php';
    }

    /**
     * Affiche le formulaire pour remplir un nouveau questionnaire
     */
    public function show(): void {
        // Vérifie l'authentification
        $this->checkAuth();
        // Récupère et valide l'ID du questionnaire passé en paramètre GET
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        // Si l'ID est invalide ou si le questionnaire n'existe pas, redirection
        if (!$id || !($questionnaire = $this->model->findById($id))) {
            header('Location: index.php?page=questionnaires');
            exit;
        }
        // Si le patient a déjà répondu à ce questionnaire (et qu'on n'est pas en mode modif), redirection
        if ($this->model->aDejaRepondu($_SESSION['user_id'], $id)) {
            header('Location: index.php?page=questionnaires&dejaRepondu=1');
            exit;
        }
        // Récupère la structure du questionnaire (thèmes et questions)
        $themes            = $this->model->findThemesAvecQuestions($id);
        // Initialise un tableau vide car il n'y a pas encore de réponses
        $valeursExistantes = [];
        // Définit le mode de la vue sur "création"
        $modeModif         = false;
        // Charge le formulaire de saisie
        require_once __DIR__ . '/../views/questionnaire/remplir.php';
    }

    /**
     * Prépare le formulaire avec les données existantes pour modification
     */
    public function edit(): void {
        // Vérifie l'authentification
        $this->checkAuth();
        // Récupère et valide l'ID du questionnaire
        $idQuestionnaire = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$idQuestionnaire || !($questionnaire = $this->model->findById($idQuestionnaire))) {
            header('Location: index.php?page=questionnaires');
            exit;
        }

        // Récupère automatiquement les informations de la dernière réponse enregistrée par ce patient
        $derniereReponse = $this->model->findDerniereReponse($_SESSION['user_id'], $idQuestionnaire);
        // Si aucune réponse n'est trouvée à modifier, retour à la liste
        if (!$derniereReponse) {
            header('Location: index.php?page=questionnaires');
            exit;
        }

        // Récupère la structure du questionnaire
        $themes            = $this->model->findThemesAvecQuestions($idQuestionnaire);
        // Récupère les valeurs précises (1-5) des questions déjà répondues
        $valeursExistantes = $this->model->findDetailReponse($_SESSION['user_id'], $derniereReponse['idEtude'], $derniereReponse['numRep']);
        // Active le mode modification pour la vue
        $modeModif         = true;
        // Transmet les identifiants techniques nécessaires à la mise à jour
        $numRep            = $derniereReponse['numRep'];
        $idEtude           = $derniereReponse['idEtude'];

        // Charge le même formulaire que 'show', mais pré-rempli
        require_once __DIR__ . '/../views/questionnaire/remplir.php';
    }

    /**
     * Traite l'envoi d'un nouveau questionnaire (POST)
     */
    public function submit(): void {
        $this->checkAuth();
        // Récupère l'ID du questionnaire envoyé par le formulaire
        $idQuestionnaire = filter_input(INPUT_POST, 'idQuestionnaire', FILTER_VALIDATE_INT);
        // Récupère le tableau des réponses
        $reponsesRaw     = $_POST['reponses'] ?? [];
        
        // Sécurité : si données manquantes, redirection avec erreur
        if (!$idQuestionnaire || empty($reponsesRaw)) {
            header('Location: index.php?page=questionnaires&erreur=1');
            exit;
        }
        // Transforme les clés du tableau (ex: "1_4") en structure exploitable par le modèle
        $reponses = $this->parseReponses($reponsesRaw);
        // Demande au modèle d'insérer les données en base
        $succes   = $this->model->sauvegarderReponses($_SESSION['user_id'], $idQuestionnaire, $reponses);
        // Redirection vers la liste avec un message de succès ou d'erreur
        header('Location: index.php?page=questionnaires&' . ($succes ? 'succes=1' : 'erreur=1'));
        exit;
    }

    /**
     * Traite la mise à jour d'un questionnaire déjà existant (POST)
     */
    public function update(): void {
        $this->checkAuth();
        // Récupère l'ID du questionnaire et les identifiants de la réponse précédente
        $idQuestionnaire = filter_input(INPUT_POST, 'idQuestionnaire', FILTER_VALIDATE_INT);
        $idEtude         = filter_input(INPUT_POST, 'idEtude',         FILTER_VALIDATE_INT);
        $numRep          = filter_input(INPUT_POST, 'numRep',          FILTER_VALIDATE_INT);
        $reponsesRaw     = $_POST['reponses'] ?? [];

        // Validation stricte des paramètres obligatoires
        if (!$idQuestionnaire || !$idEtude || !$numRep || empty($reponsesRaw)) {
            header('Location: index.php?page=questionnaires&erreur=1');
            exit;
        }
        // Nettoyage et structuration des données reçues
        $reponses = $this->parseReponses($reponsesRaw);
        // Demande au modèle de mettre à jour les lignes existantes
        $succes   = $this->model->modifierReponses($_SESSION['user_id'], $idEtude, $numRep, $idQuestionnaire, $reponses);
        // Redirection avec flag de modification réussie
        header('Location: index.php?page=questionnaires&' . ($succes ? 'modifie=1' : 'erreur=1'));
        exit;
    }

    /**
     * Méthode utilitaire : transforme le format du formulaire en tableau structuré
     * @param array $reponsesRaw Tableau venant du POST (Clé format "IDTHEME_NUMQUEST")
     */
    private function parseReponses(array $reponsesRaw): array {
        $reponses = [];
        foreach ($reponsesRaw as $key => $valeur) {
            // Découpe la clé pour extraire l'ID du thème et le numéro de question
            $parts    = explode('_', $key);
            if (count($parts) !== 2) continue;

            $idTheme  = filter_var($parts[0], FILTER_VALIDATE_INT);
            $numQuest = filter_var($parts[1], FILTER_VALIDATE_INT);
            $valeur   = filter_var($valeur,   FILTER_VALIDATE_INT);

            // Validation de la valeur de la réponse (doit être entre 1 et 5)
            if (!$idTheme || !$numQuest || !$valeur || $valeur < 1 || $valeur > 5) continue;

            // Ajoute au tableau final prêt pour l'insertion SQL
            $reponses[] = ['idTheme' => $idTheme, 'numQuest' => $numQuest, 'valRep' => $valeur];
        }
        return $reponses;
    }

    /**
     * Méthode de sécurité : vérifie la session utilisateur
     */
    private function checkAuth(): void {
        // Si pas de session ou si l'utilisateur n'est pas un patient, retour à l'accueil
        if (empty($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'patient') {
            header('Location: index.php');
            exit;
        }
    }
}