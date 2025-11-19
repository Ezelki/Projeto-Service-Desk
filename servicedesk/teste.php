<?php
$dbhost     = "localhost";
$banco      = "bd_servicedesk";
$user       = "root";
$password   = "";

$login = 'paulo@eu.com.br';
$senha = '123';

try{
    $conexaoDB = new \MySQLi($dbhost, $user, $password, $banco);
}catch(\Exception $e){
    $retorno['mensagem'] = "Falha ao conectar no banco de dados: (" . mysqli_error($conexaoDB) . ") ";
    $response->getBody()->write(json_encode($retorno));    
    return $response->withStatus(500);
}

$usuario = 1;
$assunto = "teste";
$descricao = "fjkadsçlfjadskfladsçjfç";
$dataAbertura = "2022-01-02";
$dataPrevisao = "2022-01-02";
$dataResolucao = "2022-01-02";
$status = 1;

$sqlInsert = $conexaoDB->prepare("INSERT INTO incidentes
                (usuario, assunto, descricao, data_abertura, data_previsao, data_resolucao, STATUS)
                VALUES
                (?, ?, ?, ?, ?, ?, ?)");
    $sqlInsert->bind_param("isssssi", $usuario, $assunto, $descricao, $dataAbertura, $dataPrevisao, $dataResolucao, $status);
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
    

    
    print_r("teste");
?>