
const formulario = document.getElementById('cadastro');
const resposta = document.getElementById('resposta');
    
formulario.addEventListener('submit', async (event) => {
    event.preventDefault();

    const nome = document.getElementById('nome').value;
    const email = document.getElementById('email').value;
    const usuario = document.getElementById('usuario').value;
    const senha = document.getElementById('senha').value;
    const confirmar_senha = document.getElementById('confirmar-senha').value;
    const data_nascimento = document.getElementById('data-nascimento').value;

    try {
        const resultado = await fetch('cadastro.php',{
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                nome: nome,
                email: email,
                usuario: usuario,
                senha: senha,
                confirmar_senha: confirmar_senha,
                data_nascimento: data_nascimento
            })
        });
     
        const dados = await resultado.json();

        if (dados.sucesso) {
            window.location.href = 'cadastro_concluido.html';
        } else {
            resposta.textContent = dados.mensagem;
        }

    } catch (erro) {
        console.error('Erro ao realizar cadastro:', erro);
        resposta.textContent = 'Erro ao conectar com o servidor. Tente novamente.';
    }
    
});
