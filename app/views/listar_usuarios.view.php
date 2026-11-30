<div class="container-fluid">
    <div class="row">
        <div class="col">
            <section class="panel">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h2>Usuários cadastrados</h2>
                            <p>Dados exibidos diretamente do banco.</p>
                        </div>
                        <span class="badge">Total:
                            <?= count($usuarios ?? []) ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($usuarios)): ?>
                            <div class="empty">Nenhum usuário encontrado no sistema.</div>
                        <?php else: ?>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nome</th>
                                        <th>E-mail</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($usuarios as $usuario): ?>
                                        <tr>
                                            <td>
                                                <?= htmlspecialchars((string) ($usuario->id ?? '')) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars((string) ($usuario->nome ?? '')) ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars((string) ($usuario->email ?? '')) ?>
                                            </td>
                                            <td><a href="<?= route('usuarios.detalhes', ['id' => $usuario->id]) ?>">Editar</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>