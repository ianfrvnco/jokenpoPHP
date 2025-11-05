<?php
// --- BLOCO DE PROCESSAMENTO (PHP) ---

$escolha = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {


    if (isset($_POST['tesoura'])) {
        $escolha = 'tesoura';
    } elseif (isset($_POST['pedra'])) {
        $escolha = 'pedra';
    } elseif (isset($_POST['papel'])) {
        $escolha = 'papel';
    }

    $oponenteEscolha = rand(1, 3);

    switch ($oponenteEscolha) {
        case 1:
            $oponente = 'TESOURA';
            break;
        case 2:
            $oponente = 'PEDRA';
            break;
        case 3:
            $oponente = 'PAPEL';
            break;
    }

    // Determinar resultado
    if ($escolha === $oponente) {
        $resultado = "Empate!";
    } elseif (
        ($escolha === 'pedra' && $oponente === 'tesoura') ||
        ($escolha === 'papel' && $oponente === 'pedra') ||
        ($escolha === 'tesoura' && $oponente === 'papel')
    ) {
        $resultado = "Você venceu!";
    } else {
        $resultado = "Você perdeu!";
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Ex. 1: Média Aritmética</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        div {
            margin-bottom: 10px;
        }

        label,
        h3 {
            display: flex;
            justify-content: center;
            margin: 8px 0;
            width: 100%;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 45%;
            height: 350px;
            background-color: #3e64cfff;
            border-radius: 15px;
            flex-direction: column;
            margin-bottom: 25px;
        }

        .container input {
            border-radius: 5px;
            border-color: black;
            margin: 15px 0;
        }

        .formulario {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .opcao {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 86px;
            margin: 0px 25px;
        }

        .opcoes {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 15px 25px;
            gap: 35px;
        }

        img.selecionada {
            scale: 1.25;
        }

        .jogo {
           display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column; 
        }
    </style>
</head>

<body>

    <section class="container">
        <div>
            <h2>JOKENPÔ</h2>
        </div>

        <div id="pagina">



            <div class="formulario">
                <form class="opcao" method="post">
                    <div class="opcoes">
                        <input type="radio" id="papel" name="papel" value="papel" style="display: none;" checked>
                        <label for="papel">
                            <img src="./images/papel.png" alt="Papel">
                        </label>

                        <input type="radio" id="pedra" name="pedra" value="pedra" style="display: none;">
                        <label for="pedra">
                            <img src="./images/pedra.png" alt="Pedra">
                        </label>

                        <input type="radio" id="tesoura" name="tesoura" value="tesoura" style="display: none;">
                        <label for="tesoura">
                            <img src="./images/tesoura.png" alt="Tesoura">
                        </label>
                    </div>
                    <br>
                    <button type="submit" class="botaoJogar">Jogar!</button>
                </form>
            </div>


        </div>
    </section>

    <div class="jogo">
        <?php if ($escolha && $oponente): ?>
            <div class="jogo">
                <h3>Sua escolha: <?= ucfirst($escolha) ?></h3>
                <img src="./images/<?= $escolha ?>.png" alt="<?= $escolha ?>" style="width:100px;">
            </div>

            <div class="jogo">
                <h3>Oponente escolheu: <?= ucfirst($oponente) ?></h3>
                <img src="./images/<?= $oponente ?>.png" alt="<?= $oponente ?>" style="width:100px;">
            </div>

            <div class="jogo">
                <h2><?= $resultado ?></h2>
            </div>
        <?php endif; ?>
    </div>
    </div>
</body>

</html>