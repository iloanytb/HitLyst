<?php
//titre
$pageTitle = "Classement";
//contenu
//demarage temporisation
ob_start();
?>
<h2>Voici le classement :</h2>
<?php
//fin tempo et recup contenu
$contenu = ob_get_clean();
//Inclusion du template
include 'views/includes/template.php';