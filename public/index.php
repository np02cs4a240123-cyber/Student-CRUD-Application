<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../app/models/Student.php';
require_once __DIR__ . '/../app/controllers/StudentController.php';

use Illuminate\Filesystem\Filesystem;
use Illuminate\Events\Dispatcher;
use Illuminate\View\FileViewFinder;
use Illuminate\View\Factory;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\PhpEngine;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Compilers\BladeCompiler;

/* Blade setup */
$filesystem = new Filesystem();
$dispatcher = new Dispatcher();

$resolver = new EngineResolver();
$resolver->register('php', fn() => new PhpEngine($filesystem));

$bladeCompiler = new BladeCompiler(
    $filesystem,
    __DIR__ . '/../cache/views'
);

$resolver->register('blade', fn() => new CompilerEngine($bladeCompiler));

$finder = new FileViewFinder($filesystem, [
    __DIR__ . '/../app/views'
]);

$view = new Factory($resolver, $finder, $dispatcher);

/* Dependency injection */
$studentModel = new Student($pdo);
$controller = new StudentController($studentModel, $view);

/* Routing */
$page = $_GET['page'] ?? 'index';

switch ($page) {
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit($_GET['id']);
        break;
    case 'update':
        $controller->update($_GET['id']);
        break;
    case 'delete':
        $controller->delete($_GET['id']);
        break;
    default:
        $controller->index();
}

