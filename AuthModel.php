<?php
require_once __DIR__ . '/../models/AuthModel.php';

class AuthController {

    private AuthModel $authModel;

    public function __construct() {
        $this->authModel = new AuthModel();
    }

    public function showLogin(): void {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            $error = "Veuillez remplir tous les champs.";
            require_once __DIR__ . '/../views/auth/login.php';
            return;
        }

        // 1. Cherche dans Patients
        $user = $this->authModel->findPatientByEmail($email);
        $mdp  = $user['mdpPat'] ?? null;

        // 2. Si pas trouvé, cherche dans Personnels
        if (!$user) {
            $user = $this->authModel->findPersonnelByEmail($email);
            $mdp  = $user['mdpPersonnel'] ?? null;
        }

        // 3. Vérification mot de passe
        if (!$user || !password_verify($password, $mdp ?? '')) {
            $error = "Email ou mot de passe incorrect.";
            require_once __DIR__ . '/../views/auth/login.php';
            return;
        }

        // 4. Création session
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_type'] = $user['userType'];

        if ($user['userType'] === 'patient') {
            $_SESSION['user_name'] = $user['prenomPat'] . ' ' . $user['nomPat'];
        } else {
            $_SESSION['user_name'] = $user['prenomPersonnel'] . ' ' . $user['nomPersonnel'];
            $_SESSION['role']      = $user['libelleRole']   ?? 'Personnel';
            $_SESSION['service']   = $user['libelleServ']   ?? '';
            $_SESSION['specialite']= $user['libelleSpec']   ?? '';
        }

        // 5. Redirection selon profil
        $this->redirectAfterLogin($user);
    }

    private function redirectAfterLogin(array $user): void {
        if ($user['userType'] === 'patient') {
            header('Location: index.php?page=dashboard_patient');
            exit;
        }

        switch (strtolower($user['libelleRole'] ?? '')) {
            case 'admin':
            case 'administrateur':
                header('Location: index.php?page=dashboard_admin');
                break;
            case 'chirurgien':
                header('Location: index.php?page=dashboard_chirurgien');
                break;
            case 'médecin':
            case 'medecin':
                header('Location: index.php?page=dashboard_medecin');
                break;
            case 'assistante':
            case 'assistant':
            case 'secrétaire':
            case 'secretaire':
                header('Location: index.php?page=dashboard_assistante');
                break;
            default:
                header('Location: index.php?page=dashboard_personnel');
        }
        exit;
    }

    public function logout(): void {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}