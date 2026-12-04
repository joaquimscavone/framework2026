<main class="container py-4 py-lg-5">
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span
                class="d-inline-flex align-items-center justify-content-center rounded-3 bg-danger-subtle text-danger p-3">
                <i class="bi bi-shop fs-3" aria-hidden="true"></i>
            </span>
            <div>
                <p class="text-body-secondary small mb-1">Seja bem-vindo ao</p>
                <h1 class="h3 mb-0"><?= config('app.application_name') ?></h1>
            </div>
        </div>
    </header>

    <section class="card border-0 bg-danger text-white mb-4" aria-label="Informações de entrega">
        <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div>
                <h2 class="h5 mb-1">Peça agora, a gente entrega!</h2>
                <p class="mb-0 opacity-75">Confira o cardápio e monte seu pedido.</p>
            </div>
            <div class="d-flex flex-wrap gap-3 small">
                <span><i class="bi bi-clock me-1" aria-hidden="true "></i>30–45 min</span>
                <span><i class="bi bi-truck me-1" aria-hidden="true"></i>Entrega R$
                    <?= number_format(constant('taxa_entrega'), 2, ',', '.') ?></span>
            </div>
        </div>
    </section>

    <div class="row g-4">
        <section class="col-lg-8" aria-labelledby="cardapio-titulo">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-3">
                <div>
                    <h2 class="h4 mb-1" id="cardapio-titulo">Cardápio</h2>
                    <p class="text-body-secondary mb-0">Escolha seus favoritos.</p>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-body">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </span>
                    <label class="visually-hidden" for="buscar-produto">Buscar no cardápio</label>
                    <input class="form-control" id="buscar-produto" type="search" placeholder="Buscar produto">
                </div>
            </div>

            <nav class="mb-4" aria-label="Categorias do cardápio">
                <div class="nav nav-pills flex-nowrap overflow-auto gap-2">
                    <a class="nav-link active" href="#lanches" aria-current="page">Todos</a>
                    <a class="nav-link text-nowrap" href="#lanches">Lanches</a>
                    <a class="nav-link text-nowrap" href="#acompanhamentos">Acompanhamentos</a>
                    <a class="nav-link text-nowrap" href="#bebidas">Bebidas</a>
                </div>
            </nav>

            <div id="lanches" class="mb-4">
                <h3 class="h5 mb-3">Lanches</h3>
                <div class="row g-3 mb-3">
                    <?php foreach ($lanches as $produto): ?>
                        <div class="col-md-6">
                            <?= component('item-pedido', ['produto' => $produto]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="acompanhamentos" class="mb-4">
                <h3 class="h5 mb-3">Acompanhamentos</h3>
                <div class="row g-3 mb-3">
                    <?php foreach ($acompanhamentos as $produto): ?>

                        <div class="col-md-6">
                            <?= component('item-pedido', ['produto' => $produto]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="bebidas">
                <h3 class="h5 mb-3">Bebidas</h3>
                <div class="row g-3 mb-3">
                    <?php foreach ($bebidas as $produto): ?>
                        <div class="col-md-6">
                            <?= component('item-pedido', ['produto' => $produto]) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <aside class="col-lg-4" aria-labelledby="carrinho-titulo">
            <div class="card sticky-lg-top">
                <div class="card-header bg-body d-flex justify-content-between align-items-center">
                    <h2 class="h5 mb-0" id="carrinho-titulo">
                        <i class="bi bi-bag me-2" aria-hidden="true"></i>Seu pedido
                    </h2>
                    <span class="badge text-bg-danger" id="quantidade-itens">0 itens</span>
                </div>
                <div class="card-body">
                    <div id="pedido-aviso" class="alert alert-warning d-none" role="alert"></div>
                    <div id="itens-carrinho">
                        <p class="text-body-secondary text-center py-3 mb-0">Seu carrinho está vazio.</p>
                    </div>
                    <form action="<?= route('delivery.pedido') ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label" for="observacoes">Observações do pedido</label>
                            <textarea class="form-control" id="observacoes" rows="2"
                                placeholder="Ex.: tirar cebola"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="nome-entrega">Nome</label>
                            <input class="form-control" id="nome-entrega" type="text" placeholder="Nome completo"
                                name="nome" required>
                        </div>
                        <div class="mb-3">
                            <fieldset>
                                <legend class="form-label">Tipo de pedido</legend>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo-pedido" id="tipo-entrega"
                                        value="delivery" required>
                                    <label class="form-check-label" for="tipo-entrega">Entrega</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo-pedido" id="tipo-retirada"
                                        value="retirada" required>
                                    <label class="form-check-label" for="tipo-retirada">Retirada</label>
                                </div>
                            </fieldset>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-body-secondary">Subtotal</span>
                            <span id="subtotal">R$ 0,00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-body-secondary">Entrega</span>
                            <span id="taxa-entrega"
                                data-valor="<?= number_format(constant('taxa_entrega'), 2, '.', '') ?>">R$ 0,00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <strong>Total</strong>
                            <strong class="fs-5" id="total">R$ 0,00</strong>
                        </div>
                        <button class="btn btn-danger btn-lg w-100" type="submit">
                            Finalizar pedido <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
                        </button>
                        <p class="small text-body-secondary text-center mt-3 mb-0">
                            <i class="bi bi-shield-check me-1" aria-hidden="true"></i>Confira os itens antes de
                            finalizar.
                        </p>
                    </form>
                </div>
            </div>
        </aside>
    </div>
</main>
<?php script('jquery', 'delivery') ?>