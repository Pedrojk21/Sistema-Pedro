<?php
require_once "classes/Curso.php";

$erro = $sucesso = "";
$curso = null;

$cursosDisponiveis = [
    "Python para Iniciantes" => 40,
    "PHP com MySQL" => 60,
    "HTML e CSS" => 30,
    "JavaScript" => 50,
    "Banco de Dados SQL" => 45
];

if ($_POST) {
    $nomeCurso  = isset($_POST["nomeCurso"]) ? $_POST["nomeCurso"] : "";
    $carga      = isset($cursosDisponiveis[$nomeCurso]) ? $cursosDisponiveis[$nomeCurso] : 0;
    $profNome   = isset($_POST["professor"]) ? trim($_POST["professor"]) : "";
    $profEspec  = isset($_POST["especialidade"]) ? trim($_POST["especialidade"]) : "";
    $alunoNome  = isset($_POST["aluno"]) ? trim($_POST["aluno"]) : "";
    $matricula  = isset($_POST["matricula"]) ? trim($_POST["matricula"]) : "";

    if ($carga == 0 || $profNome == "" || $alunoNome == "" || $matricula == "") {
        $erro = "Preencha todos os campos.";
    } else {
        $professor = new Professor($profNome, $profEspec);
        $curso = new Curso($nomeCurso, $carga, $professor);
        $aluno = new Aluno($alunoNome, $matricula);
        $curso->adicionarAluno($aluno);
        $sucesso = "Matrícula realizada!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="topo">
        <h1>Sistema de Cursos</h1>
        <p>Matricule-se em um curso</p>
    </div>

    <div class="card">
        <?php if ($erro): ?>
            <div class="erro"><?php echo $erro; ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="ok"><?php echo $sucesso; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Curso</label>
            <select name="nomeCurso" required>
                <option value="">Selecione</option>
                <?php foreach ($cursosDisponiveis as $nome => $carga): ?>
                    <option value="<?php echo $nome; ?>"><?php echo $nome; ?> (<?php echo $carga; ?>h)</option>
                <?php endforeach; ?>
            </select>

            <div class="lado">
                <div>
                    <label>Professor</label>
                    <input type="text" name="professor" required>
                </div>
                <div>
                    <label>Especialidade</label>
                    <input type="text" name="especialidade">
                </div>
            </div>

            <div class="lado">
                <div>
                    <label>Aluno</label>
                    <input type="text" name="aluno" required>
                </div>
                <div>
                    <label>Matrícula</label>
                    <input type="text" name="matricula" required>
                </div>
            </div>

            <button type="submit">Matricular</button>
        </form>
    </div>

    <?php if ($curso): ?>
        <div class="card">
            <h2>Resumo</h2>
            <p><strong>Curso:</strong> <?php echo $curso->getNome(); ?> (<?php echo $curso->getCargaHoraria(); ?>h)</p>
            <p><strong>Professor:</strong> <?php echo $curso->getProfessor()->getNome(); ?> - <?php echo $curso->getProfessor()->getEspecialidade(); ?></p>

            <h3>Alunos</h3>
            <?php foreach ($curso->getAlunos() as $a): ?>
                <div class="aluno">
                    <?php echo $a->getNome(); ?> - Matrícula: <?php echo $a->getMatricula(); ?>
                </div>
            <?php endforeach; ?>

            <div class="centro">
                <a href="certificado.php?curso=<?php echo urlencode($curso->getNome()); ?>&carga=<?php echo $curso->getCargaHoraria(); ?>&prof=<?php echo urlencode($curso->getProfessor()->getNome()); ?>&aluno=<?php echo urlencode($curso->getAlunos()[0]->getNome()); ?>&mat=<?php echo urlencode($curso->getAlunos()[0]->getMatricula()); ?>" class="btn" target="_blank">Ver Certificado</a>
            </div>
        </div>
    <?php endif; ?>

</body>
</html>
