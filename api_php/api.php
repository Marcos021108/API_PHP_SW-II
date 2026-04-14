<?php
    header("Content-Type: application/jso; charset=UTF-8");
    
    $metodo = $_SERVER['REQUEST_METHOD'];

    //echo "Método da requizição: " .$metodo;
    // $usuarios = [
    //     ["id" => 1, "nome" => "Maria Souza", "email" => "maria@gmail.com"],
    //     ["id" => 2, "nome" => "Cleber Ianus", "email" => "Cleber@gmail.com"]
    // ];
    $arquivo = 'usuarios.json';

    if (!file_exists($arquivo)) {
        file_put_contents($arquivo, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    $usuarios = json_decode(file_get_contents($arquivo), true);

    switch($metodo){
        case 'GET':
            //echo "AQUI AÇÕES DO MÉTODO GET";
            echo json_encode($usuarios);
            break;
        case 'POST':
            //echo "AQUI AÇÕES DO MÉTODO POST";
            $dados = json_decode(file_get_contents('php://input'), true);
            //print_r($dados);
            $novoUsuario = [
                "id" =>$dados["id"],
                "nome" =>$dados["nome"],
               "email" =>$dados["email"]
            ];

            array_push($usuarios, $novoUsuario);
            echo json_encode('Usuário inserido com sucesso');
            print_r($usuarios);
            break;
        case 'DELETE':
            echo "AQUI AÇÕES DO MÉTODO DELETE";
            break;
        case 'PUT':
            echo "AQUI AÇÕES DO MÉTODO PUT";
            break;
        default:
            echo "MÉTODO NÃO ENCONTRADO";
            break;
    }

    //echo json_encode($usuarios);
?>