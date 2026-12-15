<?php include __DIR__.'/../includes/cabecalho.php'; ?> 
<?php $editando = !empty($funcionario->id); ?> 

<h2><?php $editando ? 'Editar' : 'Novo'; ?> Funcionario</h2>

<?php if (!empty($erro)) { ?>
    <p style="color: red;"><?php echo htmlspecialchars($erro); ?></p>
<?php } ?>

<form method="POST" action="funcionario.php?acao=<?php echo $editando ? 'atualizar' : 'salvar'; ?>">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($funcionario->id ?? ''); ?>">

    <p>Nome:
        <input type="text" name="nome" value="<?php echo htmlspecialchars($funcionario->nome ?? ''); ?>" required>
    </p>

    <p>Setor:
        <input type="text" name="setor" value="<?php echo htmlspecialchars($funcionario->setor ?? ''); ?>" required>
    </p>

    <p>Email:
        <input type="email" name="email" value="<?php echo htmlspecialchars($funcionario->email ?? ''); ?>" required>
    </p>

    <button type="submit"><?php echo $editando ? 'Atualizar' : 'Cadastrar'; ?></button>
    <a href="funcionario.php?acao=listar">Cancelar</a>
</form>

<?php include __DIR__.'/../includes/rodape.php'; ?>