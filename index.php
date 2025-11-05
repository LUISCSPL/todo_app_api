<?php
    
    header('Content-Type: application/json');

    $requestUri = $_SERVER['REQUEST_URI'];
    $path = parse_url($requestUri, PHP_URL_PATH);
    $uri = explode( '/', trim($path,'/') );
    
   
    $endpoint = $uri[1] ?? null; 
    $id = $uri[2] ?? null;       

    switch($endpoint){
        case 'tareas': 
            $_GET['id'] = $id; 
            require __DIR__ . '/endpoints/tareas.php'; 
            break;

        /*default:
            http_response_code(404);
            echo json_encode(['error' => 'Endpoint no encontrado']);
            break;*/
    }
?>