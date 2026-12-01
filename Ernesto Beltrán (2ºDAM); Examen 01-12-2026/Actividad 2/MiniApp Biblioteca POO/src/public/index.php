<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Includes/exceptions.php';
require_once __DIR__ . '/../app/Includes/auth.php';

use App\Repos\MaterialRepo;

requireLogin();

$repo = new MaterialRepo();
$materiales = $repo->findAll();

require __DIR__ . '/../app/Includes/header.php';
?>
<h1>Bienvenido a la biblioteca</h1>

<?php require __DIR__ . '/../app/Includes/footer.php'; ?>
