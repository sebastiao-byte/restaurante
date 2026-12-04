// Endereços da API e token configurados para o ambiente local do projeto.
const API_BASE = "../backend/api";
const TOKEN = "restaurante123";

async function requisicaoAPI(url, opcoes = {}) {
    const configuracao = {
        ...opcoes,
        headers: {
            "Authorization": `Bearer ${TOKEN}`,
            "Accept": "application/json",
            ...(opcoes.body ? { "Content-Type": "application/json" } : {}),
            ...opcoes.headers
        }
    };

    const resposta = await fetch(url, configuracao);
    const dados = await resposta.json();

    if (!resposta.ok) {
        throw new Error(dados.erro || dados.mensagem || "Não foi possível realizar a operação.");
    }
    return dados;
}

function mostrarMensagem(elemento, texto, tipo) {
    if (!elemento) return;
    elemento.textContent = texto;
    elemento.className = `mensagem ${tipo}`;
}

function limparMensagem(elemento) {
    if (!elemento) return;
    elemento.textContent = "";
    elemento.className = "mensagem";
}

function criarCelula(linha, texto, classe = "") {
    const celula = document.createElement("td");
    celula.textContent = texto;
    if (classe) celula.className = classe;
    linha.append(celula);
    return celula;
}

async function carregarInicio() {
    const mensagem = document.getElementById("mensagem-inicio");
    try {
        const [pratos, categorias] = await Promise.all([
            requisicaoAPI(`${API_BASE}/pratos.php`),
            requisicaoAPI(`${API_BASE}/categorias.php`)
        ]);
        document.getElementById("total-pratos").textContent = pratos.length;
        document.getElementById("total-categorias").textContent = categorias.length;
    } catch (erro) {
        mostrarMensagem(mensagem, `Não foi possível carregar os dados: ${erro.message}`, "erro");
    }
}

async function carregarPratos() {
    const corpo = document.getElementById("tabela-pratos");
    const mensagem = document.getElementById("mensagem-listagem");
    const contador = document.getElementById("contador-pratos");

    try {
        const pratos = await requisicaoAPI(`${API_BASE}/pratos.php`);
        corpo.replaceChildren();
        contador.textContent = `${pratos.length} ${pratos.length === 1 ? "prato" : "pratos"}`;

        if (pratos.length === 0) {
            const linha = document.createElement("tr");
            const celula = criarCelula(linha, "Nenhum prato cadastrado ainda.", "estado-vazio");
            celula.colSpan = 6;
            corpo.append(linha);
            return;
        }

        pratos.forEach((prato) => {
            const linha = document.createElement("tr");
            criarCelula(linha, prato.nome || "Sem nome", "nome-prato");
            const categoria = criarCelula(linha, prato.nome_categoria || "Sem categoria");
            categoria.innerHTML = "";
            const etiqueta = document.createElement("span");
            etiqueta.className = "categoria-tag";
            etiqueta.textContent = prato.nome_categoria || "Sem categoria";
            categoria.append(etiqueta);
            criarCelula(linha, Number(prato.preco).toLocaleString("pt-BR", { style: "currency", currency: "BRL" }));
            criarCelula(linha, prato.tempo_preparo ? `${prato.tempo_preparo} min` : "—");

            const statusCelula = document.createElement("td");
            const status = document.createElement("span");
            status.className = Number(prato.disponivel) === 1 ? "status-tag" : "status-tag status-indisponivel";
            status.textContent = Number(prato.disponivel) === 1 ? "Disponível" : "Indisponível";
            statusCelula.append(status);
            linha.append(statusCelula);

            const acoes = document.createElement("td");
            const grupo = document.createElement("div");
            grupo.className = "acoes-linha";
            const editar = document.createElement("button");
            editar.type = "button";
            editar.className = "botao-acao";
            editar.textContent = "Editar";
            editar.addEventListener("click", () => {
                window.location.href = `edicao.html?id=${encodeURIComponent(prato.id_prato)}`;
            });
            const excluir = document.createElement("button");
            excluir.type = "button";
            excluir.className = "botao-acao botao-excluir";
            excluir.textContent = "Excluir";
            excluir.addEventListener("click", async () => {
                const confirmar = confirm(`Deseja realmente excluir o prato "${prato.nome}"?`);
                if (!confirmar) return;
                try {
                    await requisicaoAPI(`${API_BASE}/pratos.php?id=${encodeURIComponent(prato.id_prato)}`, { method: "DELETE" });
                    mostrarMensagem(mensagem, "Prato excluído com sucesso.", "sucesso");
                    await carregarPratos();
                } catch (erro) {
                    mostrarMensagem(mensagem, erro.message, "erro");
                }
            });
            grupo.append(editar, excluir);
            acoes.append(grupo);
            linha.append(acoes);
            corpo.append(linha);
        });
    } catch (erro) {
        contador.textContent = "Erro ao carregar";
        corpo.replaceChildren();
        const linha = document.createElement("tr");
        const celula = criarCelula(linha, "Não foi possível carregar os pratos.", "estado-vazio");
        celula.colSpan = 6;
        corpo.append(linha);
        mostrarMensagem(mensagem, erro.message, "erro");
    }
}

async function carregarCategorias(valorSelecionado = "") {
    const seletor = document.getElementById("id_categoria");
    if (!seletor) return;

    try {
        const categorias = await requisicaoAPI(`${API_BASE}/categorias.php`);
        seletor.replaceChildren();
        const opcaoInicial = document.createElement("option");
        opcaoInicial.value = "";
        opcaoInicial.textContent = "Selecione uma categoria";
        seletor.append(opcaoInicial);

        categorias.forEach((categoria) => {
            const opcao = document.createElement("option");
            opcao.value = categoria.id_categoria;
            opcao.textContent = categoria.nome;
            seletor.append(opcao);
        });
        if (valorSelecionado !== "") seletor.value = String(valorSelecionado);
    } catch (erro) {
        seletor.replaceChildren();
        const opcao = document.createElement("option");
        opcao.value = "";
        opcao.textContent = "Erro ao carregar categorias";
        seletor.append(opcao);
        const idMensagem = document.getElementById(document.getElementById("form-edicao") ? "mensagem-edicao" : "mensagem-cadastro");
        mostrarMensagem(idMensagem, `Não foi possível carregar as categorias: ${erro.message}`, "erro");
    }
}

function dadosDoFormulario(formulario) {
    return {
        nome: formulario.elements.nome.value.trim(),
        descricao: formulario.elements.descricao.value.trim(),
        preco: formulario.elements.preco.value,
        imagem: formulario.elements.imagem.value.trim(),
        tempo_preparo: formulario.elements.tempo_preparo.value,
        destaque: formulario.elements.destaque.checked ? 1 : 0,
        disponivel: formulario.elements.disponivel.checked ? 1 : 0,
        id_categoria: formulario.elements.id_categoria.value
    };
}

async function cadastrarPrato() {
    const formulario = document.getElementById("form-cadastro");
    if (!formulario) return;
    const mensagem = document.getElementById("mensagem-cadastro");
    await carregarCategorias();

    formulario.addEventListener("submit", async (evento) => {
        evento.preventDefault();
        limparMensagem(mensagem);
        if (!formulario.reportValidity()) return;

        try {
            const dados = dadosDoFormulario(formulario);
            await requisicaoAPI(`${API_BASE}/pratos.php`, { method: "POST", body: JSON.stringify(dados) });
            mostrarMensagem(mensagem, "Prato cadastrado com sucesso!", "sucesso");
            formulario.reset();
            document.getElementById("disponivel").checked = true;
        } catch (erro) {
            mostrarMensagem(mensagem, erro.message, "erro");
        }
    });
}

async function editarPrato() {
    const formulario = document.getElementById("form-edicao");
    if (!formulario) return;
    const mensagem = document.getElementById("mensagem-edicao");
    const parametros = new URLSearchParams(window.location.search);
    const id = parametros.get("id");

    if (!id) {
        mostrarMensagem(mensagem, "Nenhum prato foi informado para edição.", "erro");
        formulario.querySelector("button[type='submit']").disabled = true;
        return;
    }

    try {
        const prato = await requisicaoAPI(`${API_BASE}/pratos.php?id=${encodeURIComponent(id)}`);
        await carregarCategorias(prato.id_categoria);
        formulario.elements.nome.value = prato.nome || "";
        formulario.elements.descricao.value = prato.descricao || "";
        formulario.elements.preco.value = prato.preco || "";
        formulario.elements.imagem.value = prato.imagem || "";
        formulario.elements.tempo_preparo.value = prato.tempo_preparo || "";
        formulario.elements.destaque.checked = Number(prato.destaque) === 1;
        formulario.elements.disponivel.checked = Number(prato.disponivel) === 1;
    } catch (erro) {
        mostrarMensagem(mensagem, erro.message, "erro");
        formulario.querySelector("button[type='submit']").disabled = true;
        return;
    }

    formulario.addEventListener("submit", async (evento) => {
        evento.preventDefault();
        limparMensagem(mensagem);
        if (!formulario.reportValidity()) return;

        try {
            const dados = dadosDoFormulario(formulario);
            await requisicaoAPI(`${API_BASE}/pratos.php?id=${encodeURIComponent(id)}`, { method: "PUT", body: JSON.stringify(dados) });
            mostrarMensagem(mensagem, "Prato atualizado com sucesso!", "sucesso");
        } catch (erro) {
            mostrarMensagem(mensagem, erro.message, "erro");
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {
    if (document.getElementById("total-pratos")) carregarInicio();
    if (document.getElementById("tabela-pratos")) carregarPratos();
    if (document.getElementById("form-cadastro")) cadastrarPrato();
    if (document.getElementById("form-edicao")) editarPrato();
});
