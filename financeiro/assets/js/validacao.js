function validarMeusDados() {
    let nome = document.getElementsById("nome").value
    let email = $("#email").val()

    if (nome.trim() == '') {
        alert("Preencha o Campo Nome")
        $("#nome").focus()
        return false
    }
    if (email.trim() == '') {
        alert("Preencha o Campo E-mail")
        $("#email").focus()
        return false
    } 
}

function validarCategoria() {
    if ($("#nome").val().trim() == "") {
        alert("Preencher o campo Nome da categoria!")
        $("#nome").focus()
        return false;
    }
}

function validarEmpresa() {
    if ($("#empresa").val().trim() == "") {
        alert("Preencher o campo Nome da Empresa!")
        $("#empresa").focus()
        return false;
    }
}

function validarConta() {
    if ($("#banco").val().trim() == "") {
        alert("Preencher o campo Nome do Banco!")
        $("#banco").focus()
        return false;
    }
    if ($("#agencia").val().trim() == "") {
        alert("Preencher o campo Nome do Agencia!")
        $("#agencia").focus()
        return false;
    }
    if ($("#num_cnt").val().trim() == "") {
        alert("Preencher o campo de Numero!")
        $("#num_cnt").focus()
        return false;
    }
    if ($("#saldo").val().trim() == "") {
        alert("Preencher o campo Numero do Saldo!")
        $("#saldo").focus()
        return false;
    }
}

function validarMovimento() {
    if($("#tipo").val() == ""){
        alert("Preencher Tipo do Movimento")
        $("#tipo").focus()
        return false;
    }

    if($("#data").val() == ""){
        alert("Preencher a Data")
        $("#data").focus()
        return false;
    }

    if($("#valor").val() == ""){
        alert("Preencher o Valor")
        $("#valor").focus()
        return false;
    }

    if($("#categoria").val() == ""){
        alert("Preencher a Categoria")
        $("#categoria").focus()
        return false;
    }

    if($("#empresa").val() == ""){
        alert("Preencher a Empresa")
        $("#empresa").focus()
        return false;
    }

    if($("#conta").val() == ""){
        alert("Preencher a Conta")
        $("#conta").focus()
        return false;
    }
}

function ConsultarMovimentos(){
    if($("#dtInicial").val() == ""){
        alert("Preencher a Data Inicial")
        $("#dtInicial").focus()
        return false;
    }

    if($("#dtFinal").val() == ""){
        alert("Preencher a Data Final")
        $("#dtFinal").focus()
        return false;
    }
}

function ValidarLogin(){
    if($("#email").val() == ""){
        alert("Preencher o E-mail")
        $("#email").focus()
        return false;
    }

    if($("#senha").val() == ""){
        alert("Preencher a Senha")
        $("#senha").focus()
        return false;
    }
}

function validarCadastro(){

    let senha = $("#senha").val().trim()
    let repsenha = $("#senha").val().trim()

    if($("#nome").val() == ""){
        alert("Preencher o Nome")
        $("#nome").focus()
        return false;
    }

    if($("#email").val() == ""){
        alert("Preencher o E-mail")
        $("#email").focus()
        return false;
    }

    if(senha == "") {
        alert("Preencher a Senha")
        $("#senha").focus()
        return false
    }

    if($("#senha").val() == ""){
        alert("Preencher a Senha")
        $("#senha").focus()
        return false;
    }

    if(repsenha == "") {
        alert("Preencher a Senha")
        $("#repsenha").focus()
        return false
    }

    if($("#repsenha").val() == ""){
        alert("Preencher o Por favor, repita a senha")
        $("#repsenha").focus()
        return false;
    }

    if(senha.length < 6) {
        alert("No minimo 6 caracteris")
        $("#senha").focus()
        return false
    }

    if(repsenha != senha) {
        alert("Infelizmente a senha não e a mesma")
        $("#repsenha").focus()
        return false
    }
}