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

            inicializarModalLivro();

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

function inicializarModalLivro() {
    const btnAdicionar = conteudoLivro.querySelector('.modal_livro_btn');
    const quantidade = conteudoLivro.querySelector('.modal_livro_qtd');

    if (!btnAdicionar || !quantidade) {
        return;
    }

    btnAdicionar.addEventListener('click', async () => {
        const tipo = btnAdicionar.dataset.tipo;
        const id = Number(btnAdicionar.dataset.id);
        const qtd = Number(quantidade.value);

        if (!Number.isInteger(qtd) || qtd < 1) {
            alert('Informe uma quantidade válida.');
            return;
        }

        btnAdicionar.disabled = true;
        
        try {
            const resultado = await adicionarSacola(
                tipo, id, qtd
            );
            alert(resultado.mensagem);
            modal.close();
        } catch (erro) {
            console.error(erro);
            alert(erro.message);
        } finally {
            btnAdicionar.disabled = false;
        }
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
    const btnAdicionar = modalCafe.querySelector('#confirmar_cafe');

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

    btnAdicionar.addEventListener('click', async () => {

        const variacaoSelecionada = modalCafe.querySelector(
            'input[name="variacao"]:checked'
        );

        if (!variacaoSelecionada) {
            alert('Selecione uma opção.');
            return;
        }

        const id = Number(variacaoSelecionada.value);
        const qtd = Number(quantidade.value);

        if (!Number.isInteger(qtd) || qtd < 1) {
            alert('Informe uma quantidade válida.');
            return;
        }

        btnAdicionar.disabled = true;

        try {
            const resultado = await adicionarSacola(
                'cafe', id, qtd
            );

            alert(resultado.mensagem);
            modalCafe.close();
        } catch (erro) {
            console.error(erro);
            alert(erro.message);
        } finally {
            btnAdicionar.disabled = false;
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

//Sacola
async function adicionarSacola(tipo, id, quantidade) {
    const dados = new FormData();

    dados.append('tipo', tipo);
    dados.append('id', id);
    dados.append('quantidade', quantidade);

    const resposta = await fetch(
        '/PontoEVirgula-Site/actions/adicionar_sacola.php',
        {
            method: 'POST',
            body: dados
        }
    );

    const resultado = await resposta.json();

    if (!resposta.ok || !resultado.sucesso) {
        throw new Error(resultado.mensagem);
    }

    return resultado;
}

async function atualizarSacola(chave, quantidade) {

    const dados = new FormData();

    dados.append('chave', chave);
    dados.append('quantidade', quantidade);

    const resposta = await fetch(
        '/PontoEVirgula-Site/actions/atualizar_sacola.php',
        {
            method: 'POST',
            body: dados
        }
    );

    const resultado = await resposta.json();

    if (!resposta.ok || !resultado.sucesso) {
        throw new Error(resultado.mensagem);
    }

    return resultado;
}

async function removerSacola(chave) {

    const dados = new FormData();

    dados.append('chave', chave);

    const resposta = await fetch(
        '/PontoEVirgula-Site/actions/remover_sacola.php',
        {
            method: 'POST',
            body: dados
        }
    );

    const resultado = await resposta.json();

    if (!resposta.ok || !resultado.sucesso) {
        throw new Error(resultado.mensagem);
    }

    return resultado;
}

function inicializarSacola() {

    const itens = document.querySelectorAll('.sacola_item');

    itens.forEach(item => {
        const chave = item.dataset.chave;
        const quantidade = item.querySelector('.sacola_quantidade');
        const btnAumentar = item.querySelector('.sacola_aumentar');
        const btnDiminuir = item.querySelector('.sacola_diminuir');
        const btnRemover = item.querySelector('.sacola_remover');
        btnDiminuir.disabled = Number(quantidade.value) <= 1;
        async function alterarQuantidade(novaQuantidade) {

            if (novaQuantidade < 1) {
                return;
            }

            btnAumentar.disabled = true;
            btnDiminuir.disabled = true;
            btnRemover.disabled = true;

            try {
                await atualizarSacola(chave, novaQuantidade);
                window.location.reload();
            } catch (erro) {
                console.error(erro);
                alert(erro.message);
                btnAumentar.disabled = false;
                btnDiminuir.disabled = Number(quantidade.value) <= 1;
                btnRemover.disabled = false;
            }
        }

        btnAumentar.addEventListener('click', () => {
            const novaQuantidade = Number(quantidade.value) + 1;
            alterarQuantidade(novaQuantidade);
        });

        btnDiminuir.addEventListener('click', () => {
            const novaQuantidade = Number(quantidade.value) - 1;
            alterarQuantidade(novaQuantidade);
        });

        btnRemover.addEventListener('click', async () => {

            if (!confirm('Deseja remover este produto da sacola?')) {
                return;
            }

            btnRemover.disabled = true;
            btnAumentar.disabled = true;
            btnDiminuir.disabled = true;

            try {
                await removerSacola(chave);
                window.location.reload();
            } catch (erro) {
                console.error(erro);
                alert(erro.message);
                btnRemover.disabled = false;
                btnAumentar.disabled = false;
                btnDiminuir.disabled = Number(quantidade.value) <= 1;
            }
        });
    });
}

if (document.querySelector('.section_sacola')) {
    inicializarSacola();
}

//Finalizar pedido
const btnFinalizar = document.querySelector('.sacola_finalizar');

if (btnFinalizar) {
    btnFinalizar.addEventListener('click', async () => {

        if (!confirm('Deseja confirmar seu pedido?')) {
            return;
        }

        btnFinalizar.disabled = true;

        try {
            const resposta = await fetch('/PontoEVirgula-Site/actions/finalizar_pedido.php', {method: 'POST'});
            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                throw new Error(resultado.mensagem);
            }
            
            window.location.href ='/PontoEVirgula-Site/pages/pedido_confirmado.php';
        } catch (erro) {
            console.error(erro);
            alert(erro.message);

            btnFinalizar.disabled = false;
        }
    });
}