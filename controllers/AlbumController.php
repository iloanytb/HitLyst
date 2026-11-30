<?php
class Album
{
    public function index()
    {
        echo "Voici la page Album !";
    }
    public function getAllAlbums()
    {
        // Instanciation de la classe Album
        $albumModel = new Album();
        // Récupération de tous les albums
        $albums = $albumModel->getAllAlbums();
        // Affichage des albums
       // echo "<pre>";
       // var_dump($albums);
       // echo "</pre>";
       require_once 'views/albums/index.php';
    }
    public function getAlbumById($id)
    {
        // Instanciation de la classe Album
        $albumModel = new Album();
        // Récupération de l'album par son ID
        $album = $albumModel->getAlbumById($id);
        // Affichage de l'album
       // echo "<pre>";
       // var_dump($album);
       // echo "</pre>";
        require_once 'views/albums/detail.php';
    }
    public function getAlbumByNom($nom)
    {
        // Instanciation de la classe Album
        $albumModel = new Album();
        // Récupération de l'album par son nom
        $album = $albumModel->getAlbumByNom($nom);
        // Affichage de l'album
       // echo "<pre>";
       // var_dump($album);
       // echo "</pre>";
        require_once 'views/albums/detail.php';
    }
    public function getAlbumByDateSortie($date_sortie)
    {
        // Instanciation de la classe Album
        $albumModel = new Album();
        // Récupération de l'album par sa date de sortie
        $album = $albumModel->getAlbumByDateSortie($date_sortie);
        // Affichage de l'album
       // echo "<pre>";
       // var_dump($album);
       // echo "</pre>";
        require_once 'views/albums/detail.php';
    }
    public function getAlbumByArtisteId($artiste_id)
    {
        // Instanciation de la classe Album
        $albumModel = new Album();
        // Récupération des albums par l'ID de l'artiste
        $albums = $albumModel->getAlbumByArtisteId($artiste_id);
        // Affichage des albums
       // echo "<pre>";
       // var_dump($albums);
       // echo "</pre>";
        require_once 'views/albums/index.php';
    }
}