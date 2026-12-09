async function carregar_conta() {
    try {
        const resposta = await fetch('conta.php');
        const dados = await resposta.json();

        if(!dados.sucesso) {
            alert(dados.mensagem);

            //Verifica se o status da resposta é 401 (não autorizado) e redireciona para a página de login.
            if(resposta.status === 401) {
                window.location.href = 'login.html';
            }
            return;
        }

        document.getElementById('nome').textContent = dados.usuario.nome;
        document.getElementById('usuario').textContent = '@' + dados.usuario.usuario;
        document.getElementById('email').textContent = dados.usuario.email;

        const data = dados.usuario.data_nascimento;
        const partes = data.split('-');
        const data_formatada = `${partes[2]}/${partes[1]}/${partes[0]}`;
        document.getElementById('data-nascimento').textContent = data_formatada;

    } catch (erro) {
        console.error('Erro ao carregar os dados da conta:', erro);
        alert('Ocorreu um erro ao carregar os dados da conta. Por favor, tente novamente mais tarde.');
    }
}

carregar_conta();