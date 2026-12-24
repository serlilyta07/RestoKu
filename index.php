
<?php

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/controllers/MenuController.php";

$controller = new MenuController($conn);

$action = $_GET["action"] ?? "index";

switch ($action) {

    case "create":
        $controller->create();
        break;

    case "edit":
        $controller->edit();
        break;

    case "delete":
        $controller->delete();
        break;

    case "stok":
        $controller->stok();
        break;

    default:
        $controller->index();
        break;
}

?>
