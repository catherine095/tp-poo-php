<?php

require_once "Client.php";
require_once "Employe.php";
require_once "Administrateur.php";


$client = new Client(1, "Cathy", "cathy@mail.com", "cathy123", "1234", "premium");
$employe = new Employe(2, "Ali", "ali@mail.com", "ali123", "1234", 200000);
$admin = new Administrateur(3, "Boss", "boss@mail.com", "admin", "admin");


echo "<h3>CLIENT</h3>";
$client->afficher();
echo "Réduction: " . $client->calculerReduction(10000) . "<br>";

echo "<h3>EMPLOYE</h3>";
$employe->afficher();
echo "Salaire annuel: " . $employe->calculerSalaireAnnuel() . "<br>";

echo "<h3>ADMIN</h3>";
$admin->afficher();
$admin->supprimerUtilisateur();


function afficherUtilisateur(Affichable $u) {
    $u->afficher();
}

echo "<h3>POLYMORPHISME</h3>";
afficherUtilisateur($client);
afficherUtilisateur($employe);
afficherUtilisateur($admin);


Utilisateur::afficherNombre();

?>