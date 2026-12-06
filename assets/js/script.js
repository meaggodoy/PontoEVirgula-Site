//Livro
const modal = document.getElementById("modal_livro");
const fecharModal = document.getElementById("fechar_modal");
const conteudoLivro = document.getElementById("conteudo_livro");
const linksLivros = document.querySelectorAll(".abrir_modal_livro");

linksLivros.forEach(link => {
    link.addEventListener("click", async event => {
        event.preventDefault();

        conteudoLivro.textContent = "Carregando...";
        modal.showModal();

        try {
            const resposta = await fetch(link.href);

            if (!resposta.ok) {
                throw new Error("Erro ao carregar o livro");
            }

            const conteudo = await resposta.text();

            conteudoLivro.innerHTML = conteudo;

        } catch (erro) {
            conteudoLivro.textContent =
                "Não foi possível carregar o livro.";

            console.error(erro);
        }
    });
});

if (fecharModal) {
    fecharModal.addEventListener("click", () => {
        modal.close();
    });
}

//Cafeteria
const modalCafe = document.getElementById('modal_cafe');
const conteudoModal = document.getElementById('conteudo_modal_cafe');
const linksProdutos = document.querySelectorAll('.abrir_modal_cafe');

linksProdutos.forEach(link => {
    link.addEventListener('click', async (event) => {
        event.preventDefault();
        try {
            const resposta = await fetch(link.href);

            if (!resposta.ok) {
                throw new Error('Erro ao carregar produto.');
            }

            conteudoModal.innerHTML = await resposta.text();
            inicializarModalCafe();
            modalCafe.showModal();
        } catch (erro) {
            console.error(erro);
            alert('Não foi possível carregar o produto.');
        }
    });
});

function inicializarModalCafe() {
    const btnFechar = modalCafe.querySelector('.modal_fechar_cafe');
    const precoCafe = modalCafe.querySelector('#preco_cafe');
    const subtotalCafe = modalCafe.querySelector('#subtotal_cafe');
    const quantidade = modalCafe.querySelector('#quantidade_cafe');
    const btnAumentar = modalCafe.querySelector('#btn_aumentar');
    const btnDiminuir = modalCafe.querySelector('#btn_diminuir');
    const variacoes = modalCafe.querySelectorAll('input[name="variacao"]');

    const precoBase = Number(precoCafe.dataset.preco);

    function atualizarPreco() {
        const variacaoSelecionada = modalCafe.querySelector(
            'input[name="variacao"]:checked'
        );
        if (!variacaoSelecionada) {
            return;
        }
        const ajustePreco = Number(
            variacaoSelecionada.dataset.ajuste
        );

        const precoFinal = precoBase + ajustePreco;
        const subtotal = precoFinal * Number(quantidade.value);
        precoCafe.textContent = formatarPreco(precoFinal);
        subtotalCafe.textContent = formatarPreco(subtotal);
        btnDiminuir.disabled = Number(quantidade.value) <= 1;
    }

    btnFechar.addEventListener('click', () => {
        modalCafe.close();
    });

    variacoes.forEach(variacao => {
        variacao.addEventListener('change', atualizarPreco);
    });

    btnAumentar.addEventListener('click', () => {
        quantidade.value = Number(quantidade.value) + 1;
        atualizarPreco();
    });

    btnDiminuir.addEventListener('click', () => {
        if (Number(quantidade.value) > 1) {
            quantidade.value = Number(quantidade.value) - 1;
            atualizarPreco();
        }
    });
    atualizarPreco();
}

function formatarPreco(valor) {
    return valor.toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });
}