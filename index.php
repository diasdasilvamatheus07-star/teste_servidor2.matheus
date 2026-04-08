<?php
    //Logica do processamento
    $usuario = isset($_GET['nome']) ? htmlspecialchars($_GET['nome']) : "visitante";
    $horaAtual = date("H:i");
    $diaSemana = date("l");

    //Array de dados simulando um banco de dados
    $materiais = [
        "001" => "iphone é melhor que samsung",
        "002" => "Xaiomi é melhor que iphone ",
        "003" => "Huawey é de filhinho de papai"
    ];

    $temaSelecionado = isset($_GET['tema']) ? $_GET['tema'] : null;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Só verdades</title>
    <style>
        body { font-family: sans-serif; line-height 1.6; padding: 20px; background: #f4f0f4; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1)}
        .btn { display: inline-block; padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
        .destaque { color: #d9534f; font-weight: bold; }
    </style>
</head>
<body>
    <header>
        <h1>CELLPHONE</h1>
        <div class="card">
            <h1>Olá <?php echo $usuario; ?></h1>
            <p>Hoje é <span class="destaque"><?php echo $diaSemana; ?>, e agora são <?php echo $horaAtual; ?></p>

            <hr>

            <h3>Cellular: </h3>
            <nav>
                <a href="?tema=001&nome=<?php echo $usuario; ?>" class="btn">Iphone 19 pro plus</a>
                <a href="?tema=002&nome=<?php echo $usuario; ?>" class="btn">Xaiomi 20 ultra max</a>
                <a href="?tema=003&nome=<?php echo $usuario; ?>" class="btn">Huawey pura 60 max pro plus xs</a>
            </nav>

            <section style="margin-top: 20px">
                <?php if ($temaSelecionado && array_key_exists($temaSelecionado, $materiais)): ?>
                    <h2> Conteudo de <?php echo $temaSelecionado; ?>
                    <p><?php echo  $materiais[$temaSelecionado]; ?>
                <?php else: ?>
                    <p>Selecione um tema acima para carregar as informacoes</p>
                <?php endif; ?>        
            </section>
        </div>    
    </header>   
</body>
</html>
