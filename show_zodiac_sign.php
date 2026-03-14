<?php include('./layouts/header.php'); ?>

<?php

$data_nascimento = $_POST['data_nascimento'];

$signos = simplexml_load_file("signos.xml");

$data = date("d/m", strtotime($data_nascimento));

$signo_encontrado = null;

foreach ($signos->signo as $signo) {

    $inicio = DateTime::createFromFormat('d/m', (string)$signo->dataInicio);
    $fim = DateTime::createFromFormat('d/m', (string)$signo->dataFim);
    $data_usuario = DateTime::createFromFormat('d/m', $data);

    if ($inicio <= $data_usuario && $data_usuario <= $fim) {
        $signo_encontrado = $signo;
        break;
    }
}

?>

<div class="container mt-5 text-center">

<?php if ($signo_encontrado): ?>

<h2>Seu signo é:</h2>

<h1 class="mt-3"><?php echo $signo_encontrado->signoNome; ?></h1>

<p class="mt-3"><?php echo $signo_encontrado->descricao; ?></p>

<?php else: ?>

<p>Signo não encontrado.</p>

<?php endif; ?>

<br>

<a href="index.php" class="btn btn-secondary">Voltar</a>

</div>

</body>
</html>