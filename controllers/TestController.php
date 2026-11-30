<<<<<<< HEAD
<?php
class TestController
{
    public function index(){
        
        $database = Database::getInstance();
        $cnx = $database->getConnection();
        if($cnx){
            echo "Connexion à la base de données réussie !";
        } 
        else {
            echo "Erreur de connexion à la base de données.";
        }
    }
=======
<?php
class TestController
{
    public function index(){
        
        $database = Database::getInstance();
        $cnx = $database->getConnection();
        if($cnx){
            echo "Connexion à la base de données réussie !";
        } 
        else {
            echo "Erreur de connexion à la base de données.";
        }
    }
>>>>>>> cf63189d5f7a0dcd662c38341cba9f16b25400d0
}