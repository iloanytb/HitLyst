<?php
class AuthController
{
    
    public function index()
    {
        // Afficher la page de connexion
        include 'views/auth/login.php';
    }
    public function login()
    {
        // Vérifier si le formulaire a été soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupérer les données du formulaire
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Instancier le modèle Utilisateur
            $utilisateurModel = new Utilisateur();

            // Vérifier les informations d'identification
            $user = $utilisateurModel->getUserByEmail($email);

            if ($user && password_verify($password, $user['mot_de_passe'])) {
                // Authentification réussie, démarrer la session
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nom'];

                // Rediriger vers la page d'accueil ou une autre page protégée
                header('Location: index.php');
                exit();
            } else {
                // Authentification échouée, afficher un message d'erreur
                $error_message = "Email ou mot de passe incorrect.";
                include 'views/auth/login.php';
            }
        }
    }
    public function logout()
    {
        // Détruire la session et rediriger vers la page de connexion
        session_start();
        session_destroy();
        header('Location: index.php');
        exit();
    }
    public function register()
    {
        // Vérifier si le formulaire a été soumis
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupérer les données du formulaire
            $nom = $_POST['nom'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Hasher le mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Instancier le modèle Utilisateur
            $utilisateurModel = new Utilisateur();

            // Créer un nouvel utilisateur
            $utilisateurModel->createUser($nom, $email, $hashedPassword);

            // Rediriger vers la page de connexion après l'inscription
            header('Location: index.php?action=login');
            exit();
        } else {
            // Afficher la page d'inscription
            include 'views/auth/register.php';
        }
    }
}