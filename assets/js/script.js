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

fecharModal.addEventListener("click", () => {
    modal.close();
});

console.log("Script carregado com sucesso!");