let temporizadorMensagem

function fnAdicionarNoCarrinho(id, nome){
    let lista_dos_codigos = localStorage.getItem("lista_dos_codigos")

    let listaDosProdutos = JSON.parse(lista_dos_codigos) || []
    listaDosProdutos.push(id)

    console.log(listaDosProdutos.length)
    
    let listaSemVazio = listaDosProdutos.filter(Boolean)
    let listaSemRepetido = [...new Set(listaSemVazio)] 

    localStorage.setItem("lista_dos_codigos", JSON.stringify(listaSemRepetido))
    
    document.getElementById("produtos").value = listaSemRepetido
    
    const elementoMensagem = document.getElementById("mensagem")
    const btnCarrinho = document.getElementById("btn-carrinho")

    if (elementoMensagem) {
        elementoMensagem.textContent = `Item ${nome} adicionado ao carrinho!`

        if (btnCarrinho) {
            btnCarrinho.classList.remove("btn-success")
            btnCarrinho.classList.add("btn-warning")
        }

        clearTimeout(temporizadorMensagem)
        temporizadorMensagem = setTimeout(() => {
            elementoMensagem.textContent = ""

            if (btnCarrinho) {
                btnCarrinho.classList.remove("btn-warning")
                btnCarrinho.classList.add("btn-success")
            }
        }, 1500)
    }
    
    console.log("produto adicionado")
    fnMostrarNumeroDeProdutos()
}



function fnLimparCarrinho(){
    localStorage.clear()
    console.log("carrinho limpo")
} 

function fnMostrarNumeroDeProdutos(){
    let lista_dos_codigos = localStorage.getItem("lista_dos_codigos")
    let listaDosProdutos = JSON.parse(lista_dos_codigos) || []
        document.getElementById("numero_de_produtos").innerText = listaDosProdutos.length

    document.getElementById("produtos").value=listaDosProdutos
}

function fnExcluir(id) {

    let lista_dos_codigos = localStorage.getItem("lista_dos_codigos");

    let listaDosProdutos = JSON.parse(lista_dos_codigos) || [];

    let listaNova = listaDosProdutos.filter(
        item => Number(item) !== Number(id)
    );

    localStorage.setItem(
        "lista_dos_codigos",
        JSON.stringify(listaNova)
    );

    document.getElementById("produtos").value = listaNova.join(",");

    document.getElementById("form_produtos").submit();
}
function fnAlterarQtd(id, delta) {
    let input = document.getElementById("qtd" + id);
    let atual = Number(input.value) || 1;
    input.value = Math.max(1, atual + delta);
}

function fnAtualizar(id) {
    let input = document.getElementById("qtd" + id);
    let quantidade = Math.max(1, parseInt(input.value, 10) || 1);

    let lista_dos_codigos = localStorage.getItem("lista_dos_codigos");
    let listaDosProdutos = JSON.parse(lista_dos_codigos) || [];

    // Remove as ocorrências antigas desse produto
    let listaNova = listaDosProdutos.filter(
        item => Number(item) !== Number(id)
    );

    // Adiciona o ID de novo conforme a quantidade digitada
    for (let i = 0; i < quantidade; i++) {
        listaNova.push(Number(id));
    }

    localStorage.setItem(
        "lista_dos_codigos",
        JSON.stringify(listaNova)
    );

    document.getElementById("produtos").value = listaNova.join(",");

    document.getElementById("form_produtos").submit();
}



function fnFecharCompra() {
    let lista = document.getElementById("produtos").value;

    if (!lista) {
        const listaDosProdutos = JSON.parse(
            localStorage.getItem("lista_dos_codigos")
        ) || [];
        lista = listaDosProdutos.join(",");
    }

    if (!lista) {
        alert("Seu carrinho está vazio.");
        return;
    }

    document.getElementById("produtos_venda").value = lista;
    document.getElementById("total_venda").value = document.getElementById("total").innerText;
    document.getElementById("form_venda").submit();
}


function fnMostrarNumeroDeProdutos() {
    const lista = JSON.parse(localStorage.getItem("lista_dos_codigos")) || []
    const temItens = lista.length > 0

    const badge = document.getElementById("qtd-carrinho")
    if (badge) {
        badge.textContent = temItens ? lista.length : ""
    }

    const linkCarrinho = document.getElementById("link-carrinho")
    if (linkCarrinho) {
        linkCarrinho.classList.toggle("btn-danger", temItens)
        linkCarrinho.classList.toggle("btn-success", !temItens)
    }

    const numeroAntigo = document.getElementById("numero_de_produtos")
    if (numeroAntigo) {
        numeroAntigo.innerText = lista.length
    }

    const inputProdutos = document.getElementById("produtos")
    if (inputProdutos) {
        inputProdutos.value = lista
    }
}

document.addEventListener("DOMContentLoaded", fnMostrarNumeroDeProdutos)
