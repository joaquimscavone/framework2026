$(function () {
    const chavePedido = "delivery-pedido";
    const $aviso = $("#pedido-aviso");
    const $itensCarrinho = $("#itens-carrinho");
    const taxaEntrega = Number($("#taxa-entrega").attr("data-valor")) || 0;
    const moeda = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" });
    const pedido = { itens: [], nome: "", observacoes: "", tipo: "" };

    function avisar(mensagem, erro) {
        $aviso.text(mensagem).removeClass("d-none");
        if (erro) console.error(erro);
    }

    try {
        const salvo = localStorage.getItem(chavePedido);
        if (salvo) {
            const dados = JSON.parse(salvo);
            const itemValido = item => item && typeof item.id === "string" &&
                typeof item.nome === "string" && Number.isFinite(item.preco) &&
                Number.isInteger(item.quantidade) && item.quantidade > 0;

            if (!dados || !Array.isArray(dados.itens) || !dados.itens.every(itemValido)) {
                throw new Error("O pedido salvo possui um formato inválido.");
            }

            pedido.itens = dados.itens;
            pedido.nome = typeof dados.nome === "string" ? dados.nome : "";
            pedido.observacoes = typeof dados.observacoes === "string" ? dados.observacoes : "";
            pedido.tipo = ["delivery", "retirada"].includes(dados.tipo) ? dados.tipo : "";
        }
    } catch (erro) {
        avisar("Não foi possível carregar o pedido salvo neste navegador.", erro);
    }

    $("#nome-entrega").val(pedido.nome);
    $("#observacoes").val(pedido.observacoes);
    $('input[name="tipo-pedido"]').filter(function () {
        return this.value === pedido.tipo;
    }).prop("checked", true);

    function salvarPedido() {
        pedido.nome = $("#nome-entrega").val();
        pedido.observacoes = $("#observacoes").val();
        pedido.tipo = $('input[name="tipo-pedido"]:checked').val() || "";

        try {
            localStorage.setItem(chavePedido, JSON.stringify(pedido));
            $aviso.addClass("d-none").text("");
        } catch (erro) {
            avisar("Não foi possível salvar o pedido neste navegador.", erro);
        }
    }

    function renderizarCarrinho() {
        $itensCarrinho.empty();

        if (!pedido.itens.length) {
            $itensCarrinho.append(
                $("<p>", { class: "text-body-secondary text-center py-3 mb-0", text: "Seu carrinho está vazio." })
            );
        }

        let quantidadeTotal = 0;
        const subtotal = pedido.itens.reduce((soma, item) => {
            quantidadeTotal += item.quantidade;

            const $linha = $("<div>", { class: "d-flex justify-content-between gap-3 border-bottom pb-3 mb-3" });
            const $detalhes = $("<div>", { class: "flex-grow-1" });
            const $controles = $("<div>", { class: "input-group input-group-sm mt-2 w-auto" });
            const $valores = $("<div>", { class: "text-end" });
            const $diminuir = $("<button>", {
                class: "cart-action btn btn-outline-secondary",
                type: "button",
                "aria-label": `Diminuir quantidade de ${item.nome}`,
                disabled: item.quantidade === 1
            }).data({ acao: "diminuir", id: item.id }).text("−");
            const $aumentar = $("<button>", {
                class: "cart-action btn btn-outline-secondary",
                type: "button",
                "aria-label": `Aumentar quantidade de ${item.nome}`
            }).data({ acao: "aumentar", id: item.id }).text("+");
            const $remover = $("<button>", {
                class: "cart-action btn btn-sm btn-link text-danger p-0 d-block ms-auto mt-2",
                type: "button",
                "aria-label": `Remover ${item.nome}`
            }).data({ acao: "remover", id: item.id }).text("Remover");

            $("<h3>", { class: "h6 mb-1" }).text(item.nome).appendTo($detalhes);
            $("<span>", { class: "small text-body-secondary" })
                .text(`${moeda.format(item.preco)} cada`).appendTo($detalhes);
            $("<span>", { class: "input-group-text", text: item.quantidade }).appendTo($controles);
            $controles.prepend($diminuir).append($aumentar);
            $detalhes.append($controles);
            $("<strong>").text(moeda.format(item.preco * item.quantidade)).appendTo($valores);
            $valores.append($remover);
            $linha.append($detalhes, $valores).appendTo($itensCarrinho);

            return soma + item.preco * item.quantidade;
        }, 0);

        const entrega = pedido.tipo === "delivery" ? taxaEntrega : 0;
        $("#quantidade-itens").text(`${quantidadeTotal} ${quantidadeTotal === 1 ? "item" : "itens"}`);
        $("#subtotal").text(moeda.format(subtotal));
        $("#taxa-entrega").text(moeda.format(entrega));
        $("#total").text(moeda.format(subtotal + entrega));
    }

    $("#buscar-produto").on("input", function () {
        const termo = $(this).val().toLowerCase();

        $("#lanches, #acompanhamentos, #bebidas").each(function () {
            const produtos = $(this).find(".row > div");
            const encontrados = produtos.filter(function () {
                const corresponde = $(this).find("h4, p").text().toLowerCase().includes(termo);
                $(this).toggle(corresponde);
                return corresponde;
            });
            $(this).toggle(encontrados.length > 0);
        });
    });

    $("#lanches, #acompanhamentos, #bebidas").on("click", "button[aria-label^='Adicionar ']", function () {
        const $produto = $(this).closest("article.card");
        const nome = $produto.find("h4").first().text().trim();
        const preco = Number($produto.find("strong").first().text().replace(/[^\d,]/g, "").replace(",", "."));

        if (!nome || !Number.isFinite(preco)) {
            avisar("Não foi possível adicionar este produto ao carrinho.");
            return;
        }

        const item = pedido.itens.find(produto => produto.id === nome);
        if (item) {
            item.quantidade++;
        } else {
            pedido.itens.push({ id: nome, nome, preco, quantidade: 1 });
        }
        salvarPedido();
        renderizarCarrinho();
    });

    $itensCarrinho.on("click", "button.cart-action", function () {
        const id = $(this).data("id");
        const acao = $(this).data("acao");
        const item = pedido.itens.find(produto => produto.id === id);

        if (!item) return;
        if (acao === "aumentar") item.quantidade++;
        if (acao === "diminuir" && item.quantidade > 1) item.quantidade--;
        if (acao === "remover") {
            pedido.itens = pedido.itens.filter(produto => produto.id !== id);
        }

        salvarPedido();
        renderizarCarrinho();
    });

    $("#nome-entrega, #observacoes").on("input", salvarPedido);
    $('input[name="tipo-pedido"]').on("change", function () {
        salvarPedido();
        renderizarCarrinho();
    });

    renderizarCarrinho();
});