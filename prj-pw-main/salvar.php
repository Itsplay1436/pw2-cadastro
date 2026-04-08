<?php
date_default_timezone_set('America/Sao_Paulo');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $erros = [];
    
    //vqalidar
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $data_nascimento = $_POST['data_nascimento'];
    
    if (empty($nome)) {
        $erros[] = "Nome é obrigatório";
    } elseif (strlen($nome) < 3) {
        $erros[] = "Nome deve ter pelo menos 3 letras";
    }
    
    if (empty($email)) {
        $erros[] = "Email é obrigatório";
    } elseif (strpos($email, '@') === false || strpos($email, '.') === false) {
        $erros[] = "Email inválido";
    }

    if (empty($data_nascimento)) {
        $erros[] = "Data de nascimento é obrigatória";
    } else {
        //validação dp formatp da data
        $partes_data = explode('-', $data_nascimento);
        if (count($partes_data) == 3) {
            $ano = $partes_data[0];
            $mes = $partes_data[1];
            $dia = $partes_data[2];
            
            //4 dpigitos no ano
            if (strlen($ano) != 4) {
                $erros[] = "O ano deve ter exatamente 4 dígitos";
            }
            //data válida
            elseif (!checkdate($mes, $dia, $ano)) {
                $erros[] = "Data de nascimento inválida";
            } else {
                //idadeCalc
                $data_nasc = new DateTime($data_nascimento);
                $data_atual = new DateTime();
                $idade = $data_atual->diff($data_nasc)->y;
                
                if ($idade < 18) {
                    $erros[] = "Você deve ter pelo menos 18 anos";
                }
            }
        } else {
            $erros[] = "Formato de data inválido";
        }
    }

    $foto_nome = '';
    $foto_caminho = '';
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $pasta = 'uploads/';
        
        //cria pasta se nao existir
        if (!file_exists($pasta)) {
            mkdir($pasta, 0777, true);
        }
        
        $arquivo = $_FILES['foto'];
        $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        
        if ($extensao == 'jpg' || $extensao == 'jpeg' || $extensao == 'png' || $extensao == 'gif') {

            if ($arquivo['size'] <= 5242880) {
                
                //nome único - melhorado pra não ter espaços e caracteres estranhos
                $nome_sem_extensao = preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($arquivo['name'], PATHINFO_FILENAME));
                $nome_unico = time() . '_' . $nome_sem_extensao . '.' . $extensao;
                $destino = $pasta . $nome_unico;

                if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
                    $foto_nome = $arquivo['name'];
                    $foto_caminho = $destino;
                } else {
                    $erros[] = "Erro ao salvar a foto";
                }
                
            } else {
                $erros[] = "Foto muito grande. Máximo 5MB";
            }
            
        } else {
            $erros[] = "Apenas JPG, PNG e GIF são permitidos";
        }
    }
    
    //se tiver show show show de bola, sem erros, salva
    if (empty($erros)) {
        
        $arquivo_json = 'dados.json';
        $todos_dados = [];
        
        if (file_exists($arquivo_json)) {
            $conteudo = file_get_contents($arquivo_json);
            $todos_dados = json_decode($conteudo, true);
            if (!is_array($todos_dados)) {
                $todos_dados = [];
            }
        }
        
        //calculo dnv, pq o código já tá todo pirambeiro aí pra garantir calcula dnv a idade calcula calcula a idade dnv a idade ahahahahhahahHahhaHAHHAHAHAHAHAHHAHAHAHAHAHHAHHAH 
        $data_nasc = new DateTime($data_nascimento);
        $data_atual = new DateTime();
        $idade = $data_atual->diff($data_nasc)->y;
        
        //cria registro
        $novo_registro = [
            'id' => time(),
            'nome' => $nome,
            'email' => $email,
            'data_nascimento' => $data_nascimento,
            'idade' => $idade,
            'foto_nome' => $foto_nome,
            'foto_caminho' => $foto_caminho,
            'data_cadastro' => date('d/m/Y H:i:s')
        ];
        
        array_unshift($todos_dados, $novo_registro);
        
        file_put_contents($arquivo_json, json_encode($todos_dados, JSON_PRETTY_PRINT));

        header('Location: dados.php?ok=1');
        exit;
        
    } else {
        //se der ruim, fvolta pro form
        $_SESSION['erros'] = $erros;
        header('Location: index.php');
        exit;
    }
    
} else {
    header('Location: index.php');
    exit;
}
?>