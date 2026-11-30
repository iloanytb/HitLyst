<?php 
class ClassementController
{
    public function index()
    {
       echo "Bienvenue sur la page de classement !";
    }
    public function getAllClassements()
    {
        // Instanciation de la classe Classement
        $classementModel = new Classement();
        // Récupération de tous les classements
        $classements = $classementModel->getAllClassements();
        // Affichage des classements
       // echo "<pre>";
       // var_dump($classements);
       // echo "</pre>";
       require_once 'views/classements/index.php';
    }
    public function getClassementById($id)
    {
        // Instanciation de la classe Classement
        $classementModel = new Classement();
        // Récupération du classement par son ID
        $classement = $classementModel->getClassementById($id);
        // Affichage du classement
       // echo "<pre>";
       // var_dump($classement);
       // echo "</pre>";
        require_once 'views/classements/detail.php';
    }
}