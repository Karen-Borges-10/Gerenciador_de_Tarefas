
const formulario = document.querySelector("#login");
const resposta = document.querySelector("#resposta");

formulario.addEventListener("submit", async (event) => {
    event.preventDefault();

    const nome = document.querySelector("#usuario").value.trim();
    const senha = document.querySelector("#senha").value;

    try {
        const requisicao = await fetch('login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                usuario: nome,
                senha: senha
            })
        });

        const dados = await requisicao.json();

        if (dados.sucesso) {
            resposta.textContent = dados.mensagem;

            setTimeout(() => {
                window.location.href = "conta.html";
            }, 1500);

        } else {
            resposta.textContent = dados.mensagem;
        }

    } catch (error) {
        console.error(error);
        resposta.textContent = "Erro ao conectar com o servidor.";
    }
});
