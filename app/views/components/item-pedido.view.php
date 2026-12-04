<article class="card h-100">
    <div class="card-body d-flex gap-3">
        <div
            class="d-flex align-items-center justify-content-center rounded-3 bg-warning-subtle text-warning flex-shrink-0 p-3" style="width: 200px;">
            <img src="<?=$imagem?>" alt="<?=$nome?>" class="img-fluid">
        </div>
        <div class="flex-grow-1">
            <h4 class="h6 mb-1"><?=$nome?></h4>
            <p class="small text-body-secondary mb-2"><?=$descricao?></p>
            <div class="d-flex justify-content-between align-items-center gap-2">
                <strong>R$ <?=number_format($valor_un, 2, ',', '.')?></strong>
                <button class="btn btn-sm btn-outline-danger" type="button"
                    aria-label="Adicionar <?=$nome?> ao pedido">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Adicionar
                </button>
            </div>
        </div>
    </div>
</article>