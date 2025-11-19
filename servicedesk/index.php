<?php
use \Psr\Http\Message\ServerRequestInterface as Request;
use \Psr\Http\Message\ResponseInterface as Response;

require 'vendor/autoload.php';

$app = new \Slim\App;
error_reporting(E_ERROR | E_PARSE);
mysqli_report(MYSQLI_REPORT_STRICT);

$dbhost     = "localhost";
$banco      = "bd_servicedesk";
$user       = "root";
$password   = "";
$porta      = "3312";


$app->get('/login/{login}/{senha}', function (Request $request, Response $response, array $param) {
    $login = $param['login'];
    $senha = $param['senha'];

    //Dados globais de acesso ao banco de dados
    global $dbhost;
    global $user;
    global $password;
    global $banco;
    global $porta;

    try{
        $conexaoDB = new \MySQLi($dbhost, $user, $password, $banco, $porta);
    }catch(\Exception $e){
        $retorno['mensagem'] = "Falha ao conectar no banco de dados: (" . mysqli_error($conexaoDB) . ") ";
        $response->getBody()->write(json_encode($retorno));    
        return $response->withStatus(500);
    }

    $sqlSelect = $conexaoDB->prepare("select nome, cod_usuario from usuarios where email = ? and senha = ?");
    
    $sqlSelect->bind_param("ss", $login, $senha);
    $sqlSelect->execute();
    
    $resultado = $sqlSelect->get_result();

    if($resultado->num_rows === 0){
        $dadosLogin = array(
            "id_usuario" => null,
            "email" => null,
            "nome" => null,
            "autenticado" => false,
            "links" => null
        );
        $status = 400;
     }else{
        While($linha = $resultado->fetch_assoc()){
            $dadosLogin = array(
                "cod_usuario" => $linha['cod_usuario'],
                "email" => $login,
                "nome" => mb_convert_encoding($linha['nome'], 'UTF-8', 'auto'),
                "autenticado" => true,
                "links" => array("linkRecurso" => "usuarios/".$linha['cod_usuario'])
            );
            $status = 200;
        }
        
     }
    
    
    $jsonRetorno = json_encode($dadosLogin);
    $response->getBody()->write($jsonRetorno);

    return $response->withStatus($status);

    $app->stop();
});

//Rota para incluir incidentes
$app->post('/incidente', function (Request $request, Response $response){
    $jsonRecebido = $request->getParsedBody();

    $usuario = ($jsonRecebido['cod_usuario'] == "") ? null : $jsonRecebido['cod_usuario'];
    $assunto = ($jsonRecebido['assunto'] == "") ? null : $jsonRecebido['assunto'];
    $descricao = ($jsonRecebido['descricao'] == "") ? null : $jsonRecebido['descricao'];
    $dataAbertura = ($jsonRecebido['dataAbertura'] == "") ? null : $jsonRecebido['dataAbertura'];
    $dataPrevisao = ($jsonRecebido['dataPrevisao'] == "") ? null : $jsonRecebido['dataPrevisao'];
    $urgencia = ($jsonRecebido['urgencia'] == "") ? null : $jsonRecebido['urgencia'];
    $status = "Aberto";

    // Variáveis globais de conexão
    global $dbhost;
    global $user;
    global $password;
    global $banco;
    global $porta;

    try{
        $conexaoDB = new \MySQLi($dbhost, $user, $password, $banco, $porta);
    }catch(\Exception $e){
        $retorno['mensagem'] = "Falha ao conectar no banco de dados: (" . mysqli_error($conexaoDB) . ") ";
        $response->getBody()->write(json_encode($retorno));    
        return $response->withStatus(500);
    }

   $sqlInsert = $conexaoDB->prepare("INSERT INTO incidentes
                (usuario, assunto, descricao, data_abertura, data_previsao, urgencia, status)
                VALUES
                (?, ?, ?, ?, ?, ?, ?)");
    $sqlInsert->bind_param("issssss", $usuario, $assunto, $descricao, $dataAbertura, $dataPrevisao, $urgencia, $status);
    $sqlInsert->execute();

    if($sqlInsert->error){
        $msg['mensagem'] = "Falha ao inserir os dados: (" .$e->getMessage() . ")";
        $response->getBody()->write(json_encode($msg));
        return $response->withStatus(500);
    }

    $sql = $conexaoDB->prepare("select cod_incidente from incidentes where assunto = ?");

    $sql->bind_param("s", $assunto);
    $sql->execute();

    $resultado = $sql->get_result();

    while($linha = $resultado->fetch_assoc()){
        $retorno['cod_incidente'] = "incidente/".$linha['cod_incidente'];
        $retorno['mensagem'] = "Incidente ".$linha['cod_incidente']." criado com sucesso";
    }
    $sqlInsert->close();
    $sql->close();
    $conexaoDB->close();

    $jsonResposta = json_encode($retorno);
    $response->getBody()->write($jsonResposta);
    return $response->withStatus(201);

    //$app->stop();
});

$app->put('/incidente/{id}', function (Request $request, Response $response, array $param){
    $jsonRecebido = $request->getParsedBody();

    $id = $param['id'];
    $usuario = ($jsonRecebido['cod_usuario'] == "") ? null : $jsonRecebido['cod_usuario'];
    $assunto = ($jsonRecebido['assunto'] == "") ? null : $jsonRecebido['assunto'];
    $descricao = ($jsonRecebido['descricao'] == "") ? null : $jsonRecebido['descricao'];
    $dataAbertura = ($jsonRecebido['dataAbertura'] == "") ? null : $jsonRecebido['dataAbertura'];
    $dataPrevisao = ($jsonRecebido['dataPrevisao'] == "") ? null : $jsonRecebido['dataPrevisao'];
    $dataResolucao =($jsonRecebido['dataResolucao'] == "") ? null : $jsonRecebido['dataResolucao'];
    $status = ($jsonRecebido['status'] == "") ? null : $jsonRecebido['status'];

    // Variáveis globais de conexão
    global $dbhost;
    global $user;
    global $password;
    global $banco;
    global $porta;

    try{
        $conexaoDB = new \MySQLi($dbhost, $user, $password, $banco, $porta);
    }catch(\Exception $e){
        $retorno['mensagem'] = "Falha ao conectar no banco de dados: (" . mysqli_error($conexaoDB) . ") ";
        $response->getBody()->write(json_encode($retorno));    
        return $response->withStatus(500);
    }

    $sqlUpdate = $conexaoDB->prepare("UPDATE incidentes SET
                                    usuario = ?, 
                                     assunto = ?, 
                                     descricao = ?, 
                                     data_abertura = ?, 
                                     data_previsao = ?, 
                                     data_resolucao = ?, 
                                     status = ?
                                     WHERE
                                     cod_incidente = ?");

    $sqlUpdate->bind_param("isssssii", $usuario, $assunto, $descricao, $dataAbertura, $dataPrevisao, $dataResolucao, $status, $id);
    $sqlUpdate->execute();

    if($sqlUpdate->error){
        $msg['mensagem'] = "Falha ao inserir os dados: (" .$e->getMessage() . ")";
        $response->getBody()->write(json_encode($msg));
        return $response->withStatus(500);
    }

    $retorno['cod_incidente'] = "incidente/".$id;
    $retorno['mensagem'] = "Incidente ".$id." alterado com sucesso";
    
    $sqlUpdate->close();
    $conexaoDB->close();

    $jsonResposta = json_encode($retorno);
    $response->getBody()->write($jsonResposta);
    return $response->withStatus(200);

    //$app->stop();
});

$app->delete('/incidente/{id}', function (Request $request, Response $response, array $param){
    $id = $param['id'];
  
    // Variáveis globais de conexão
    global $dbhost;
    global $user;
    global $password;
    global $banco;
    global $porta;

    try{
        $conexaoDB = new \MySQLi($dbhost, $user, $password, $banco, $porta);
    }catch(\Exception $e){
        $retorno['mensagem'] = "Falha ao conectar no banco de dados: (" . mysqli_error($conexaoDB) . ") ";
        $response->getBody()->write(json_encode($retorno));    
        return $response->withStatus(500);
    }

    $sqlDelete = $conexaoDB->prepare("DELETE FROM incidentes
                                      WHERE
                                      cod_incidente = ?");

    $sqlDelete->bind_param("i", $id);
    $sqlDelete->execute();

    if($sqlDelete->error){
        $msg['mensagem'] = "Falha ao deletar: (" .$e->getMessage() . ")";
        $response->getBody()->write(json_encode($msg));
        return $response->withStatus(500);
    }

    $retorno['cod_incidente'] = "incidente/".$id;
    $retorno['mensagem'] = "Incidente ".$id." deletado com sucesso";
    
    $sqlDelete->close();
    $conexaoDB->close();

    $jsonResposta = json_encode($retorno);
    $response->getBody()->write($jsonResposta);
    return $response->withStatus(200);

    //$app->stop();
});

$app->get('/incidentes', function (Request $request, Response $response) {
    $queryParams = $request->getQueryParams();

    global $dbhost, $user, $password, $banco, $porta;

    try {
        $conexaoDB = new \MySQLi($dbhost, $user, $password, $banco, $porta);
        if ($conexaoDB->connect_error) {
            throw new \Exception("Erro de conexão: " . $conexaoDB->connect_error);
        }
    } catch (\Exception $e) {
        $retorno['mensagem'] = "Falha ao conectar no banco de dados: " . $e->getMessage();
        $response->getBody()->write(json_encode($retorno));
        return $response->withStatus(500);
    }

    $sql = 'SELECT cod_incidente, atendente, u1.nome AS "usuario", u2.nome AS "nomeatendente", assunto, descricao, data_abertura, data_previsao, data_resolucao, status
            FROM incidentes 
            JOIN usuarios u1 ON u1.cod_usuario = incidentes.usuario
            JOIN usuarios u2 ON u2.cod_usuario = incidentes.atendente';
   
    $stmt = $conexaoDB->prepare($sql);

    $stmt->execute();
    $resultado = $stmt->get_result();

    $incidentes = [];
    if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            array_walk($linha, function (&$value) {
                if (is_string($value)) {
                    $value = mb_convert_encoding($value, 'UTF-8', 'auto');
                }
            });
            $incidentes[] = $linha;
        }
        $statusHttp = 200;
    } else {
        $incidentes['mensagem'] = "Nenhum incidente encontrado com os critérios fornecidos.";
        $statusHttp = 404;
    }

    $stmt->close();
    $conexaoDB->close();

    $response->getBody()->write(json_encode($incidentes));
    return $response->withStatus($statusHttp);
});

$app->get('/incidentes/buscar', function (Request $request, Response $response) {
    $queryParams = $request->getQueryParams();

    $usuario = isset($queryParams['usuario']) ? $queryParams['usuario'] : null;
    $status = isset($queryParams['status']) ? $queryParams['status'] : null;

    global $dbhost, $user, $password, $banco, $porta;

    try {
        $conexaoDB = new \MySQLi($dbhost, $user, $password, $banco, $porta);
        if ($conexaoDB->connect_error) {
            throw new \Exception("Erro de conexão: " . $conexaoDB->connect_error);
        }
    } catch (\Exception $e) {
        $retorno['mensagem'] = "Falha ao conectar no banco de dados: " . $e->getMessage();
        $response->getBody()->write(json_encode($retorno));
        return $response->withStatus(500);
    }

    $sql = 'SELECT cod_incidente, atendente, u2.nome AS "nomeatendente", u1.nome AS "usuario", u1.cod_usuario,  assunto, descricao, data_abertura, data_previsao, data_resolucao, urgencia, status
            FROM incidentes 
            JOIN usuarios u1 ON u1.cod_usuario = incidentes.usuario
            LEFT JOIN usuarios u2 ON u2.cod_usuario = incidentes.atendente
            WHERE 1=1';
    $params = [];
    $types = "";

    if ($usuario !== null) {
        $sql .= " AND usuario = ?";
        $params[] = $usuario;
        $types .= "s";
    }

    if ($status !== null) {
        $sql .= " AND status = ?";
        $params[] = $status;
        $types .= "i";
    }
    


    $stmt = $conexaoDB->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    $incidentes = [];
    if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            array_walk($linha, function (&$value) {
                if (is_string($value)) {
                    $value = mb_convert_encoding($value, 'UTF-8', 'auto');
                }
            });
            $incidentes[] = $linha;
        }
        $statusHttp = 200;
    } else {
        $incidentes['mensagem'] = "Nenhum incidente encontrado com os critérios fornecidos.";
        $statusHttp = 404;
    }

    $stmt->close();
    $conexaoDB->close();

    $response->getBody()->write(json_encode($incidentes));
    return $response->withStatus($statusHttp);
});


$app->run();
?>