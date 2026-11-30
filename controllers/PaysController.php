<?php
class PaysController
{
    public function index()
    {
        echo "Page des pays à sélectionner !";
    }
    public function getAllPays()
    {
        // Instanciation de la classe Pays
        $paysModel = new Pays();
        // Récupération de tous les pays
        $pays = $paysModel->getAllPays();
        // Affichage des pays
       // echo "<pre>";
       // var_dump($pays);
       // echo "</pre>";
       require_once 'views/pays/index.php';
    }
    public function getPaysById($id)
    {
        // Instanciation de la classe Pays
        $paysModel = new Pays();
        // Récupération du pays par son ID
        $pays = $paysModel->getPaysById($id);
        // Affichage du pays
       // echo "<pre>";
       // var_dump($pays);
       // echo "</pre>";
        require_once 'views/pays/detail.php';
    }
}