<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once (__DIR__ . "/init/imports.php");
require_once (__DIR__ . "/core/database.php");

$mysqliDatabase = new mysqli('localhost', 'FitStyle', '123456', 'FitStyle');

$controllerName = $_GET['page'] ?? 'pages';
$actionName = $_GET['view'] ?? 'index';
$controllerPath = __DIR__ . '/controllers/' . ucfirst($controllerName) . 'Controller.php';
$modelPath = __DIR__ . '/models/' . ucfirst($controllerName) . 'PDOModel.php';

if (file_exists($controllerPath)) {
    require_once $controllerPath;

    $controllerClassName = '\\app\\controllers\\' . ucfirst($controllerName) . 'Controller';

    if (class_exists($controllerClassName)) {
        $controller = new $controllerClassName($mysqliDatabase);

        $actionMethodName = 'action' . ucfirst($actionName);

        if (method_exists($controller, $actionMethodName)) {
            $controller->$actionMethodName();
        } else {
            header('Location: http://localhost/FitStyle_Dynamisch/index.php?page=Index&view=show');
        }
    } else {
        header('Location: http://localhost/FitStyle_Dynamisch/index.php?page=pages&view=error&error=404');
    }
} else {
    header('Location: http://localhost/FitStyle_Dynamisch/index.php?page=pages&view=error&error=404');
}