<?php
class FavoriController
{
    public function index()
    {
        echo "Bienvenue sur votre page de favoris !";
    }
    public function getAllFavoris()
    {
        // Instanciation de la classe Favori
        $favoriModel = new Favori();
        // Récupération de tous les favoris
        $favoris = $favoriModel->getAllFavoris();
        // Affichage des favoris
       // echo "<pre>";
       // var_dump($favoris);
       // echo "</pre>";
       require_once 'views/favoris/index.php';
    }
    public function getFavoriById($id)
    {
        // Instanciation de la classe Favori
        $favoriModel = new Favori();
        // Récupération du favori par son ID
        $favori = $favoriModel->getFavoriById($id);
        // Affichage du favori
       // echo "<pre>";
       // var_dump($favori);
       // echo "</pre>";
        require_once 'views/favoris/detail.php';
    }
}