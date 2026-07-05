<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../src/controllers/ClientController.php';
require_once __DIR__ . '/../src/controllers/PaiementController.php';
require_once __DIR__ . '/../src/controllers/GerantController.php';

$route = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$methode = $_SERVER['REQUEST_METHOD'];

// Routes Client
if ($route === '/menu' && $methode === 'GET') {
    afficherMenu();
} elseif ($route === '/commande' && $methode === 'POST') {
    traiterPasserCommande();
} elseif ($route === '/commande/historique' && $methode === 'GET') {
    afficherHistorique();

// Routes Paiement
} elseif ($route === '/commande/paiement' && $methode === 'GET') {
    afficherPagePaiement();
} elseif ($route === '/paiement' && $methode === 'POST') {
    traiterPaiement();

// Routes Gérant
} elseif ($route === '/gerant/dashboard' && $methode === 'GET') {
    afficherDashboard();
} elseif ($route === '/gerant/plat' && $methode === 'POST') {
    traiterAjoutPlat();
} elseif ($route === '/gerant/commande/valider' && $methode === 'POST') {
    traiterValidationCommande();
} elseif ($route === '/gerant/livreur' && $methode === 'GET') {
    afficherAssignationLivreur();
} elseif ($route === '/gerant/livreur/assigner' && $methode === 'POST') {
    traiterAssignationLivreur();

} else {
    http_response_code(404);
    echo "Page non trouvée.";
}