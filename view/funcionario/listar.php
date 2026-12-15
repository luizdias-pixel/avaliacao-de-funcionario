<?php include __DIR__.'/../includes/cabecalho.php'; ?>

<h2>Funcionários</h2>

<?php if (!empty($mensagem)) { ?>
    <p><?php echo htmlspecialchars($mensagem); ?></p>
<?php } ?>

<p><a href="funcionario.php?acao=novo">+ Novo funcionário</a></p>

<table border="1" cellpadding="5">
    <tr>
        <th>Nome</th>
        <th>Setor</th>
        <th>Email</th>
        <th>Ações</th>
    </tr>
    <?php foreach (($funcionarios ?? []) as $funcionario) { ?>
        <tr>
            <td><?php echo htmlspecialchars($funcionario->nome); ?></td>
            <td><?php echo htmlspecialchars($funcionario->setor); ?></td>
            <td><?php echo htmlspecialchars($funcionario->email); ?></td>
            <td>
                <a href="funcionario.php?acao=editar&id=<?php echo $funcionario->id; ?>">Editar</a>

                <form method="POST" action="funcionario.php?acao=excluir" style="display:inline"
                      onsubmit="return confirm('Excluir este funcionário?');">
                    <input type="hidden" name="id" value="<?php echo $funcionario->id; ?>">
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include __DIR__.'/../includes/rodape.php'; ?>