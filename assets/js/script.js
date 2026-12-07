//Header
const paginaAtual = window.location.pathname;
const linksHeader = document.querySelectorAll('.header_nav_ul a[href]');

linksHeader.forEach(link => {
    const caminhoLink = new URL(link.href).pathname;

    if (caminhoLink === paginaAtual) {
        link.classList.add('active');
        link.setAttribute('aria-current', 'page');
    }
});

//Livros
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
            conteudoLivro.textContent = "Não foi possível carregar o livro.";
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

        limparErroModal(modal);

        const tipo = btnAdicionar.dataset.tipo;
        const id = Number(btnAdicionar.dataset.id);
        const qtd = Number(quantidade.value);

        if (!Number.isInteger(qtd) || qtd < 1) {
            mostrarErroModal(modal, 'Informe uma quantidade válida.');
            return;
        }

        btnAdicionar.disabled = true;

        try {
            const resultado = await adicionarSacola(tipo, id, qtd);

            modal.close();

            mostrarToast('Livro adicionado!', 'Sua próxima leitura está na sacola.', 'sucesso');
        } catch (erro) {
            console.error(erro);
            mostrarErroModal(modal, erro.message);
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
            mostrarToast('Produto indisponível', 'Não foi possível carregar o produto.', 'erro');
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

    // Atualizar preços e subtotal
    function atualizarPreco() {
        const variacaoSelecionada = modalCafe.querySelector('input[name="variacao"]:checked');

        if (!variacaoSelecionada) {
            return;
        }

        const ajustePreco = Number(variacaoSelecionada.dataset.ajuste);

        const precoFinal = precoBase + ajustePreco;

        const subtotal = precoFinal * Number(quantidade.value);

        precoCafe.textContent = formatarPreco(precoFinal);

        subtotalCafe.textContent = formatarPreco(subtotal);

        btnDiminuir.disabled = Number(quantidade.value) <= 1;
    }


    // Fechar modal
    btnFechar.addEventListener('click', () => {
        modalCafe.close();
    });


    // Alterar variação
    variacoes.forEach(variacao => {
        variacao.addEventListener('change', atualizarPreco);
    });


    // Aumentar quantidade
    btnAumentar.addEventListener('click', () => {
        quantidade.value = Number(quantidade.value) + 1;
        atualizarPreco();
    });

    // Diminuir quantidade
    btnDiminuir.addEventListener('click', () => {
        if (Number(quantidade.value) > 1) {
            quantidade.value = Number(quantidade.value) - 1;
            atualizarPreco();
        }
    });

    // Adicionar produto à sacola
    btnAdicionar.addEventListener('click', async () => {
        limparErroModal(modalCafe);

        const variacaoSelecionada = modalCafe.querySelector('input[name="variacao"]:checked');

        if (!variacaoSelecionada) {
            mostrarErroModal(modalCafe, 'Selecione uma opção antes de continuar.');
            return;
        }

        const id = Number(variacaoSelecionada.value);
        const qtd = Number(quantidade.value);

        if (!Number.isInteger(qtd) || qtd < 1) {
            mostrarErroModal(modalCafe, 'Informe uma quantidade válida.');
            return;
        }

        btnAdicionar.disabled = true;

        try {
            const resultado = await adicionarSacola('cafe', id, qtd);

            modalCafe.close();

            mostrarToast('Produto adicionado!', 'Mais uma escolha para a sua pausa.', 'sucesso');
        } catch (erro) {
            console.error(erro);
            mostrarErroModal(modalCafe, erro.message);
        } finally {
            btnAdicionar.disabled = false;
        }
    });

    atualizarPreco();
}

//Preços
function formatarPreco(valor) {
    return valor.toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'});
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

//Sacola - Atualizar quantidade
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

//Sacola - Remover produto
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

//Sacola - Inicializar
function inicializarSacola() {
    const itens = document.querySelectorAll('.sacola_item');

    itens.forEach(item => {
        const chave = item.dataset.chave;

        const quantidade = item.querySelector('.sacola_quantidade');

        const btnAumentar = item.querySelector('.sacola_aumentar');

        const btnDiminuir = item.querySelector('.sacola_diminuir');

        const btnRemover = item.querySelector('.sacola_remover');

        btnDiminuir.disabled = Number(quantidade.value) <= 1;

        // Alterar quantidade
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
                mostrarToast('Não foi possível concluir', erro.message, 'erro');

                btnAumentar.disabled = false;

                btnDiminuir.disabled = Number(quantidade.value) <= 1;

                btnRemover.disabled = false;
            }
        }

        // Aumentar quantidade
        btnAumentar.addEventListener('click', () => {
            const novaQuantidade = Number(quantidade.value) + 1;
            alterarQuantidade(novaQuantidade);
        });

        // Diminuir quantidade
        btnDiminuir.addEventListener('click', () => {
            const novaQuantidade = Number(quantidade.value) - 1;
            alterarQuantidade(novaQuantidade);
        });

        // Remover produto
        btnRemover.addEventListener('click', async () => {
            const confirmado = await mostrarConfirmacao('Remover este produto?', 'Este item será retirado da sua sacola. Você poderá adicioná-lo novamente quando quiser.', 'Remover');

            if (!confirmado) {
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
                mostrarToast('Não foi possível concluir', erro.message, 'erro');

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
        const confirmado = await mostrarConfirmacao(
            'Finalizar seu pedido?',
            'Seu pedido será registrado para retirada e pagamento no estabelecimento.',
            'Confirmar pedido'
        );

        if (!confirmado) {
            return;
        }

        btnFinalizar.disabled = true;

        try {
            const resposta = await fetch(
                '/PontoEVirgula-Site/actions/finalizar_pedido.php',
                {
                    method: 'POST'
                }
            );

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                throw new Error(resultado.mensagem);
            }

            window.location.href = '/PontoEVirgula-Site/pages/pedido_confirmado.php';
        } catch (erro) {
            console.error(erro);

            mostrarToast('Não foi possível concluir', erro.message, 'erro');

            btnFinalizar.disabled = false;
        }
    });
}

//Notificações
let tempoToast;

function mostrarToast(titulo, mensagem, tipo = 'sucesso') {
    const toast = document.getElementById('toast');

    const toastTitulo = document.getElementById('toast_titulo');

    const toastMensagem = document.getElementById('toast_mensagem');

    const toastIcone = document.getElementById('toast_icone');

    if (!toast) {
        return;
    }

    clearTimeout(tempoToast);

    toast.classList.remove(
        'visivel', 'sucesso', 'erro'
    );

    toastTitulo.textContent = titulo;

    toastMensagem.textContent = mensagem;

    toastIcone.textContent = tipo === 'sucesso' ? '✓' : '!';

    toast.classList.add(tipo);

    // Reiniciar animação
    void toast.offsetWidth;

    toast.classList.add('visivel');

    tempoToast = setTimeout(() => {
        fecharToast();
    }, 4000);
}

function fecharToast() {
    const toast = document.getElementById('toast');

    clearTimeout(tempoToast);

    if (toast) {
        toast.classList.remove('visivel');
    }
}

const btnFecharToast = document.getElementById('toast_fechar');

if (btnFecharToast) {
    btnFecharToast.addEventListener('click', fecharToast);
}

//Confirmaçãoo
function mostrarConfirmacao(
    titulo,
    mensagem,
    textoBotao = 'Confirmar'
) {

    return new Promise(resolve => {

        const modal = document.getElementById(
            'modal_confirmacao'
        );

        const btnAceitar = document.getElementById(
            'confirmacao_aceitar'
        );

        const btnCancelar = document.getElementById(
            'confirmacao_cancelar'
        );

        const btnFechar = document.getElementById(
            'confirmacao_fechar'
        );

        document.getElementById(
            'confirmacao_titulo'
        ).textContent = titulo;

        document.getElementById(
            'confirmacao_mensagem'
        ).textContent = mensagem;

        btnAceitar.textContent = textoBotao;

        // Finalizar confirmação
        function finalizarConfirmacao(resultado) {
            btnAceitar.onclick = null;
            btnCancelar.onclick = null;
            btnFechar.onclick = null;
            modal.oncancel = null;

            modal.close();

            resolve(resultado);
        }

        // Confirmar ação
        btnAceitar.onclick = () => {
            finalizarConfirmacao(true);
        };

        // Cancelar ação
        btnCancelar.onclick = () => {
            finalizarConfirmacao(false);
        };

        // Fechar pelo X
        btnFechar.onclick = () => {
            finalizarConfirmacao(false);
        };

        // Fechar pela tecla ESC
        modal.oncancel = event => {
            event.preventDefault();
            finalizarConfirmacao(false);
        };

        modal.showModal();

        btnCancelar.focus();
    });
}

//Mensagens
function mostrarErroModal(modal, mensagem) {
    const elemento = modal.querySelector('.mensagem_erro');

    if (!elemento) {
        return;
    }

    elemento.textContent = mensagem;

    elemento.hidden = false;
}

function limparErroModal(modal) {
    const elemento = modal.querySelector('.mensagem_erro');

    if (!elemento) {
        return;
    }

    elemento.textContent = '';

    elemento.hidden = true;
}