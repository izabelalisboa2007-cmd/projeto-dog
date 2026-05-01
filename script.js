async function buscarDog() {
    const raca = document.getElementById('campo-busca').value;
    const resultado = document.getElementById('resultado');
    const erro = document.getElementById('erro');

    try {
        const response = await fetch(`api.php?raca=${raca}`);
        const dados = await response.json();

        if (dados.success) {
            erro.classList.add('escondido');
            resultado.classList.remove('escondido');
            document.getElementById('dog-raca').innerText = dados.raca;
            document.getElementById('dog-img').src = dados.imagem;
        } else {
            resultado.classList.add('escondido');
            erro.innerText = dados.mensagem;
            erro.classList.remove('escondido');
        }
    } catch (e) {
        alert("Erro ao conectar");
    }
}