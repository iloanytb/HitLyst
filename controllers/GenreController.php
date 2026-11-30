<?php
class GenreController
{
    public function index()
    {
        echo "Bienvenue sur la page des genres !";
    }
    public function getAllGenres()
    {
        // Instanciation de la classe Genre
        $genreModel = new Genre();
        // Récupération de tous les genres
        $genres = $genreModel->getAllGenres();
        // Affichage des genres
       // echo "<pre>";
       // var_dump($genres);
       // echo "</pre>";
       require_once 'views/genres/index.php';
    }
    public function getGenreById($id)
    {
        // Instanciation de la classe Genre
        $genreModel = new Genre();
        // Récupération du genre par son ID
        $genre = $genreModel->getGenreById($id);
        // Affichage du genre
       // echo "<pre>";
       // var_dump($genre);
       // echo "</pre>";
        require_once 'views/genres/detail.php';
    }
}