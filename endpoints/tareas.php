<?php
    header('Content-Type: application/json');
    INCLUDE( __DIR__ . '/../conexion.php'); 

    $con = conexion();

    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        $id = $_GET['id'] ?? null; 

        if($id != null){
            $sql = "SELECT * FROM tasks WHERE id='$id'";
            $query = mysqli_query($con, $sql);
            $datos = mysqli_fetch_assoc($query); 
        }
        else{
            $sql = "SELECT * FROM tasks ORDER BY id DESC";
            $query = mysqli_query($con, $sql);
            $datos = [];
            while ($fila = mysqli_fetch_assoc($query)){
                $datos[] = $fila;
            }
        }
        echo json_encode($datos);
    }

    
    elseif($_SERVER['REQUEST_METHOD']==='POST'){
        $entrada = json_decode(file_get_contents('php://input'), true);
        
        if ($entrada === null || empty($entrada['title'])) {
            http_response_code(400); 
            echo json_encode(['error' => 'El título de la tarea es obligatorio y el cuerpo de la petición debe ser válido.']);
            exit; 
        }

        $titulo = $entrada['title'];
        $descripcion = $entrada['description'] ?? '';
        $fecha_vencimiento = $entrada['due_date'] ?? null;

        $sql = "INSERT INTO tasks (title, description, due_date) VALUES ('$titulo', '$descripcion', '$fecha_vencimiento')";
        $query = mysqli_query($con, $sql);

        if($query){
            $entrada['id'] = mysqli_insert_id($con);
            http_response_code(201);
            echo json_encode(['mensaje' => 'Tarea creada correctamente', 'tarea' => $entrada]);
        }
        else{
            http_response_code(500);
            echo json_encode(['error' => 'Error al crear la tarea: ' . mysqli_error($con)]);
        }
     }

     
     elseif($_SERVER['REQUEST_METHOD'] === 'PUT'){
        $entrada = json_decode(file_get_contents('php://input'), true);
        $id = $_GET['id'] ?? null;

        if($id === null){
            http_response_code(400); 
            echo json_encode(['error' => 'No se proporcionó ID para actualizar']);
            exit;
        }

        if ($entrada === null || empty($entrada['title']) || !isset($entrada['description']) || !isset($entrada['status']) || !isset($entrada['due_date'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Faltan datos obligatorios para la actualización (title, description, status, due_date)']);
            exit;
        }
        
        $titulo = $entrada['title'];
        $descripcion = $entrada['description'];
        $estado = $entrada['status']; 
        $fecha_vencimiento = $entrada['due_date'];

        $sql = "UPDATE tasks SET title='$titulo', description='$descripcion', status='$estado', due_date='$fecha_vencimiento' WHERE id=$id";
        $query = mysqli_query($con, $sql);

        if($query){
            http_response_code(200); 
            echo json_encode(['mensaje' => 'Tarea actualizada correctamente', 'tarea' => $entrada]);
        }
        else{
            http_response_code(500); 
            echo json_encode(['error' => 'Error al actualizar la tarea: ' . mysqli_error($con)]);
        }
     }

     
     elseif($_SERVER['REQUEST_METHOD'] === 'DELETE'){
        $id = $_GET['id'] ?? null;

        if($id === null){
            http_response_code(400); 
            echo json_encode(['error' => 'No se proporcionó ID para eliminar']);
            exit;
        }
        
        $sql = "DELETE FROM tasks WHERE id = $id";
        $query = mysqli_query($con,$sql);

        if($query){
            http_response_code(200); 
            echo json_encode(['mensaje' => 'Tarea eliminada correctamente']);
        }
        else{
            http_response_code(500); 
            echo json_encode(['error' => 'Error al eliminar la tarea: ' . mysqli_error($con)]);
        }
    }
?>