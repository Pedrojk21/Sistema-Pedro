<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificado</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Georgia', serif;
            background: #f5f5f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .certificado {
            width: 800px;
            background: #fff;
            border: 15px solid #c9a84c;
            padding: 50px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .certificado h1 {
            font-size: 14px;
            color: #888;
            letter-spacing: 4px;
            margin-bottom: 30px;
        }

        .certificado h2 {
            font-size: 36px;
            color: #222;
            margin: 20px 0;
        }

        .certificado p {
            font-size: 18px;
            color: #555;
            margin: 10px 0;
            line-height: 1.6;
        }

        .certificado .curso-nome {
            font-size: 24px;
            color: #c9a84c;
            font-weight: bold;
            margin: 15px 0;
        }

        .certificado .linha {
            width: 200px;
            height: 2px;
            background: #c9a84c;
            margin: 20px auto;
        }

        .certificado .info {
            font-size: 14px;
            color: #999;
            margin-top: 30px;
        }

        .certificado .assinatura {
            margin-top: 50px;
            font-size: 14px;
        }

        .certificado .assinatura .linha-ass {
            width: 250px;
            height: 1px;
            background: #333;
            margin: 0 auto 5px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .certificado { border: 15px solid #c9a84c; box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="certificado">
        <h1>SISTEMA DE GESTÃO DE CURSOS</h1>
        <h2>CERTIFICADO</h2>
        <p>Certificamos que</p>
        <h2><?php echo $_GET["aluno"]; ?></h2>
        <div class="linha"></div>
        <p>concluiu com êxito o curso de</p>
        <p class="curso-nome"><?php echo $_GET["curso"]; ?></p>
        <p>com carga horária de <?php echo $_GET["carga"]; ?> horas</p>
        <p>Professor(a): <?php echo $_GET["prof"]; ?></p>
        <div class="info">Matrícula: <?php echo $_GET["mat"]; ?> | Emitido em <?php echo date("d/m/Y"); ?></div>
        <div class="assinatura">
            <div class="linha-ass"></div>
            <p>Professor(a) Responsável</p>
        </div>
    </div>
</body>
</html>
