function showHint(str) {

    const resultBox = document.getElementById("resultadoPesquisa");

    if (str.length === 0) {
        resultBox.innerHTML = "";
        resultBox.style.display = "none";
        return;
    }


    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {

            const response = this.responseText.trim();

            if (response === "no suggestion" || response === "") {
                resultBox.innerHTML = "";
                resultBox.style.display = "none";
            } else {
                resultBox.innerHTML = response;
                resultBox.style.display = "block";
            }
        }
    };


    xmlhttp.open("GET", "pesquisaUsuario.php?q=" + str, true);
    xmlhttp.send();
}

const resultBox = document.getElementById("resultadoPesquisa");
if (resultBox) {
    document.addEventListener("click", function (e) {

        if (!resultBox.contains(e.target) && e.target.id !== "pesquisa") {
            resultBox.style.display = "none";
        }
    });
}


function toggleLike(button) {
    const user = button.dataset.user;
    const post = button.dataset.post;
    let liked = button.dataset.liked === "true";

    let botao = document.getElementById("botaoLike-" + post);
    let iconPost = document.getElementById("iPost-" + post);

    const numLikes = document.getElementById("numLike-" + post);
    const xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            numLikes.innerHTML = this.responseText.trim();

            liked = !liked;
            button.dataset.liked = liked;
        }
    };

    if (!liked) {
        xmlhttp.open("GET", "darLike.php?user=" + user + "&post=" + post, true);

        botao = button.classList.remove("btn-like");
        //iconPost.classList.remove("bi-heart");
        //iconPost.classList.add("bi-heart-fill");
        botao = button.classList.add("btn-liked");

    } else {
        xmlhttp.open("GET", "tirarLike.php?user=" + user + "&post=" + post, true);

        botao = button.classList.remove("btn-liked");
        //iconPost.classList.remove("bi-heart-fill");
        //iconPost.classList.add("bi-heart");
        botao = button.classList.add("btn-like");

    }

    xmlhttp.send();

}

function criarPost() {
    const texto = document.getElementById("criaPost");
    const retorno = document.getElementById("texto-Retorno");
    const closeButton = document.querySelector('#modalPubli [data-bs-dismiss = "modal"]');

    const xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            retorno.innerHTML = this.responseText;

            const modalElement = document.getElementById('modalPubli');
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
            if (modal) {
                closeButton.click(); //gambiarra da porra - mas foi o que funcionou
                modal.hide();

                modalElement.addEventListener('hidden.bs.modal', () => {
                    const toastElement = document.getElementById("confirmaPostToast");
                    const toast = new bootstrap.Toast(toastElement);
                    toast.show();
                }, { once: true });
            } else {
                const toastElement = document.getElementById("confirmaPostToast");
                const toast = new bootstrap.Toast(toastElement);
                toast.show();
            }



            texto.value = "";
        }
    }

    xmlhttp.open("GET", "createPost.php?texto=" + encodeURIComponent(texto.value), true);
    xmlhttp.send();
}

function modalExcluir(button) {

    const idpost = button.dataset.post;
    const iduser = button.dataset.user;
    const retorno = document.getElementById("texto-Retorno");

    const modalExclu = new bootstrap.Modal(document.getElementById("modalExclu"));

    modalExclu.show();

    const botaoExcluir = document.getElementById("botConfirma");
    const xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            retorno.innerHTML = this.responseText.trim();
            const toastElement = document.getElementById("confirmaPostDeleteToast");
            const toast = new bootstrap.Toast(toastElement);
            location.reload();
            toast.show();

        }
    }


    botaoExcluir.addEventListener("click", function () {

        xmlhttp.open("GET", "excluirPost.php?post=" + idpost + "&user=" + iduser, true);
        xmlhttp.send();
    });

}



function abrirModalEditar(button) {
    const idpost = button.dataset.post;
    const legenda = button.dataset.legenda;

    document.getElementById("idpostEdit").value = idpost;
    document.getElementById("legendaEdit").value = legenda;

    const modal = new bootstrap.Modal(document.getElementById("editarPostModal"));
    modal.show();
}

function postComent(button) {
    const idpost = button.dataset.idPost;
    const iduserpost = button.dataset.idUserPost;
    const idusercoment = button.dataset.iduserComent;
    const arroba = button.dataset.userArroba;
    const nome = button.dataset.nomeUser;
    const legenda = button.dataset.conteudoPost;
    const retorno = document.getElementById("texto-Retorno");
    const closeButton = document.querySelector('#modalComent [data-bs-dismiss = "modal"]');
    const numCom = document.getElementById("numCom-" + idpost)
    const modalElement = document.getElementById("modalComent");

    const modalComent = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);

    document.getElementById("nomeModalComent").innerHTML = nome;
    document.getElementById("arrobaModalComent").innerHTML = arroba;
    document.getElementById("legendaModalComent").innerHTML = legenda;

    modalComent.show();

    const botComentar = document.getElementById("botComent");
    const xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {

            const resposta = JSON.parse(this.responseText);
            if (resposta.status === "sucesso") {
                numCom.innerHTML = resposta.total_coment;
                retorno.innerHTML = resposta.mensagem;
            } else {
                retorno.innerHTML = resposta.mensagem;
            }

            if (modalComent) {
                closeButton.click(); //gambiarra da porra - mas foi o que funcionou
                modalComent.hide();

                modalElement.addEventListener('hidden.bs.modal', () => {
                    const toastElement = document.getElementById("confirmaPostToast");
                    const toast = new bootstrap.Toast(toastElement);
                    toast.show();
                }, { once: true });
            } else {
                const toastElement = document.getElementById("confirmaPostToast");
                const toast = new bootstrap.Toast(toastElement);
                toast.show();
            }

            document.getElementById("criaComent").value = "";
        }
    }

    botComentar.addEventListener("click", function () {

        const comentario = document.getElementById("criaComent").value;

        xmlhttp.open("GET", "comentaPost.php?comentario=" + comentario + "&idusercoment=" + idusercoment + "&idpost=" + idpost + "&iduserpost=" + iduserpost, true);
        xmlhttp.send();

    }, { once: true });
}

function verComentarios(div) {

    const idpost = div.dataset.idPost;
    const iduserpost = div.dataset.idUserPost;
    const idusercoment = div.dataset.iduserComent;
    const arroba = div.dataset.userArroba;
    const nome = div.dataset.nomeUser;
    const legenda = div.dataset.conteudoPost;
    const numCom = document.getElementById("numCom-" + idpost).innerHTML;
    const numLike = document.getElementById("numLike-" + idpost).innerHTML;
    const listaCom = document.getElementById("listaComent");

    //console.log(idpost);
    //console.log(iduserpost);
    //console.log(idusercoment);
    //console.log(arroba);
    //console.log(nome);
    //console.log(legenda);
    //console.log(numCom);
    //console.log(numLike);

    const elementoModal = document.getElementById("modalPost");

    const modalPost = bootstrap.Modal.getInstance(elementoModal) || new bootstrap.Modal(elementoModal);

    document.getElementById("nomeModalComentPost").innerHTML = nome;
    document.getElementById("arrobaModalComentPost").innerHTML = arroba;
    document.getElementById("legendaModalComentPost").innerHTML = legenda;
    document.getElementById("numLikePost").innerHTML = numLike;
    document.getElementById("numComPost").innerHTML = numCom;

    modalPost.show();

    const xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {

            const comentarios = JSON.parse(this.responseText);

            if (comentarios.length === 0) {
                listaCom.innerHTML = "Sem comentários ainda";
            } else {
                listaCom.innerHTML = "";

                comentarios.forEach(coment => {
                    const div = document.createElement("div");
                    div.classList.add("card-body");

                    div.innerHTML = `
                        <div class="comentario">
                            <div class="comentario-content">
                                <h6 id="nomeModalComentario" class="name">${coment.nome}</h6>
                                <a href="perfilTerceiro.php?arroba=${coment.arroba}" id="arrobaModalComentario" class="handle">@${coment.arroba}</a>
                                <p id="legendaModalComentario" class="bio">${coment.comentario}</p>
                            </div>
                            <div class="actions">
                                <div class="meta">
                                    <button type="button" class="btn botao-like ${coment.ja_curtiu == 1 ? 'btn-liked' : 'btn-like'}" id="botLikeCom-${coment.idcomentario}" 
                                        data-liked="${coment.ja_curtiu == 1 ? 'true' : 'false'}" 
                                        data-user="${idusercoment}" 
                                        data-idcoment="${coment.idcomentario}" 
                                        
                                        onclick="event.stopPropagation(); likeComent(this)"><i id="i-${coment.idcomentario}" class="bi-heart-fill"></i> Like
                                    </button>
                                    <div id="numLikeCom${coment.idcomentario}">${coment.qtd_likes}  </div>
                                    <div> likes </div>
                                </div>
                            </div>
                        </div>
                    `;

                    listaCom.appendChild(div);
                });

            }
        }
    }

    xmlhttp.open("GET", "consultaComentario.php?idpost=" + idpost + "&iduser=" + idusercoment, true);
    xmlhttp.send();

}

function likeComent(button) {
    const user = button.dataset.user;
    const coment = button.dataset.idcoment;
    const numLikeCom = document.getElementById("numLikeCom" + coment);
    let liked = button.dataset.liked === "true";
    let botLikeCom = document.getElementById("botLikeCom-" + coment);
    let icon = document.getElementById("i-" + coment);


    const xmlhttp = new XMLHttpRequest();

    xmlhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            liked = !liked;
            button.dataset.liked = liked;
            numLikeCom.innerHTML = this.responseText.trim();

        }
    }

    if (!liked) {
        xmlhttp.open("GET", "darLikeCom.php?user=" + user + "&coment=" + coment, true);

        botLikeCom = button.classList.remove("btn-like");
        botLikeCom = button.classList.add("btn-liked");
        //icon.classList.remove("bi-heart");
        //icon.classList.add("bi-heart-fill");

    } else {
        xmlhttp.open("GET", "tirarLikeCom.php?user=" + user + "&coment=" + coment, true)

        botLikeCom = button.classList.remove("btn-liked");
        botLikeCom = button.classList.add("btn-like");
        //icon.classList.remove("bi-heart-fill");
        //icon.classList.add("bi-heart");
    }


    xmlhttp.send();
}

document.addEventListener('hidden.bs.modal', () => {
    document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
    document.body.classList.remove('modal-open');
    document.body.style = '';
});


// Gráfico Post/usuario
$(document).ready(function () {
    var dataChart = new Array();
    carregaChart();

    function carregaChart() {
        $.ajax({
            dataType: 'json',
            type: 'POST',
            url: 'chartPostUser.php',
            data: {}
        }).done(function (data) {
            $.each(data.data, function (key, value) {
                dataChart.push(new Array(new String(value.arroba).toString(), new Number(value.total).valueOf()));
                //dataChart = dataChart + " ['" + value.descricao +"', "+ value.total + "]";
            });
            // Load the Visualization API and the corechart package.
            google.charts.load('current', { 'packages': ['corechart'] });
            // Set a callback to run when the Google Visualization API is loaded.
            google.charts.setOnLoadCallback(drawChart);
            // Callback that creates and populates a data table,
            // instantiates the pie chart, passes in the data and
            // draws it.
            function drawChart() {
                // Create the data table.
                var data = new google.visualization.DataTable();
                data.addColumn('string', 'Topping');
                data.addColumn('number', 'Slices');
                data.addRows(dataChart);
                // Set chart options
                var options = {
                    title: 'Distribuição de posts por usuário',
                    titleTextStyle: {
                        fontSize: 18,
                        bold: true,
                        color: '#333'
                    },
                    width: 450,
                    height: 400,
                    backgroundColor: '#FFF', // cor de fundo suave
                    chartArea: {
                        left: 20,
                        top: 40,
                        width: '90%',
                        height: '80%'
                    }, pieSliceTextStyle: {
                        color: '#000',   // Cor do texto
                        auraColor: '#FFF',
                        fontSize: 14,    // Tamanho da fonte
                        bold: true,      // Negrito
                    },
                    legend: {
                        position: 'right',
                        alignment: 'center',
                        textStyle: { fontSize: 14, color: '#555' }
                    }
                };
                // Instantiate and draw our chart, passing in some options.
                var chart_div = document.getElementById('chart_divPost');
                var chart = new google.visualization.PieChart(chart_div);
                google.visualization.events.addListener(chart, 'ready', function () {
                    chart_div.innerHTML = '<img src="' + chart.getImageURI() + '">';
                    //console.log(chart_div.innerHTML);

                });
                chart.draw(data, options);
            }
        });
    }
});

// Gráfico Comentario post/usuario
$(document).ready(function () {
    var dataChart = new Array();
    carregaChart();

    function carregaChart() {
        $.ajax({
            dataType: 'json',
            type: 'POST',
            url: 'chartUserComent.php',
            data: {}
        }).done(function (data) {
            $.each(data.data, function (key, value) {
                dataChart.push(new Array(new String(value.arroba).toString(), new Number(value.total).valueOf()));
                //dataChart = dataChart + " ['" + value.descricao +"', "+ value.total + "]";
            });
            // Load the Visualization API and the corechart package.
            google.charts.load('current', { 'packages': ['corechart'] });
            // Set a callback to run when the Google Visualization API is loaded.
            google.charts.setOnLoadCallback(drawChart);
            // Callback that creates and populates a data table,
            // instantiates the pie chart, passes in the data and
            // draws it.
            function drawChart() {
                // Create the data table.
                var data = new google.visualization.DataTable();
                data.addColumn('string', 'Topping');
                data.addColumn('number', 'Slices');
                data.addRows(dataChart);
                // Set chart options
                var options = {
                    title: 'Distribuição de comentários em posts por usuário',
                    titleTextStyle: {
                        fontSize: 18,
                        bold: true,
                        color: '#333'
                    },
                    width: 450,
                    height: 400,
                    backgroundColor: '#FFF', // cor de fundo suave
                    chartArea: {
                        left: 20,
                        top: 40,
                        width: '90%',
                        height: '80%'
                    }, pieSliceTextStyle: {
                        color: '#000',   // Cor do texto
                        auraColor: '#FFF',
                        fontSize: 14,    // Tamanho da fonte
                        bold: true,      // Negrito
                    },
                    legend: {
                        position: 'right',
                        alignment: 'center',
                        textStyle: { fontSize: 14, color: '#555' }
                    }
                };
                // Instantiate and draw our chart, passing in some options.
                var chart_div = document.getElementById('chart_divComent');
                var chart = new google.visualization.PieChart(chart_div);
                google.visualization.events.addListener(chart, 'ready', function () {
                    chart_div.innerHTML = '<img src="' + chart.getImageURI() + '">';
                    //console.log(chart_div.innerHTML);

                });
                chart.draw(data, options);
            }
        });
    }
});

// Gráfico like em comentário/usuario
$(document).ready(function () {
    var dataChart = new Array();
    carregaChart();

    function carregaChart() {
        $.ajax({
            dataType: 'json',
            type: 'POST',
            url: 'chartLikeComent.php',
            data: {}
        }).done(function (data) {
            $.each(data.data, function (key, value) {
                dataChart.push(new Array(new String(value.arroba).toString(), new Number(value.total).valueOf()));
                //dataChart = dataChart + " ['" + value.descricao +"', "+ value.total + "]";
            });
            // Load the Visualization API and the corechart package.
            google.charts.load('current', { 'packages': ['corechart'] });
            // Set a callback to run when the Google Visualization API is loaded.
            google.charts.setOnLoadCallback(drawChart);
            // Callback that creates and populates a data table,
            // instantiates the pie chart, passes in the data and
            // draws it.
            function drawChart() {
                // Create the data table.
                var data = new google.visualization.DataTable();
                data.addColumn('string', 'Topping');
                data.addColumn('number', 'Slices');
                data.addRows(dataChart);
                // Set chart options
                var options = {
                    title: 'Distribuição de likes em comentários por usuário',
                    titleTextStyle: {
                        fontSize: 18,
                        bold: true,
                        color: '#333'
                    },
                    width: 450,
                    height: 400,
                    backgroundColor: '#FFF', // cor de fundo suave
                    chartArea: {
                        left: 20,
                        top: 40,
                        width: '90%',
                        height: '80%'
                    }, pieSliceTextStyle: {
                        color: '#000',   // Cor do texto
                        auraColor: '#FFF',
                        fontSize: 14,    // Tamanho da fonte
                        bold: true,      // Negrito
                    },
                    legend: {
                        position: 'right',
                        alignment: 'center',
                        textStyle: { fontSize: 14, color: '#555' }
                    }
                };
                // Instantiate and draw our chart, passing in some options.
                var chart_div = document.getElementById('chart_divLikeComent');
                var chart = new google.visualization.PieChart(chart_div);
                google.visualization.events.addListener(chart, 'ready', function () {
                    chart_div.innerHTML = '<img src="' + chart.getImageURI() + '">';
                    //console.log(chart_div.innerHTML);

                });
                chart.draw(data, options);
            }
        });
    }
});

//Gráfico Like post/Usuario

$(document).ready(function () {
    var dataChart = new Array();
    carregaChart();

    function carregaChart() {
        $.ajax({
            dataType: 'json',
            type: 'POST',
            url: 'chartLikePost.php',
            data: {}
        }).done(function (data) {
            $.each(data.data, function (key, value) {
                dataChart.push(new Array(new String(value.arroba).toString(), new Number(value.total).valueOf()));
                //dataChart = dataChart + " ['" + value.descricao +"', "+ value.total + "]";
            });
            // Load the Visualization API and the corechart package.
            google.charts.load('current', { 'packages': ['corechart'] });
            // Set a callback to run when the Google Visualization API is loaded.
            google.charts.setOnLoadCallback(drawChart);
            // Callback that creates and populates a data table,
            // instantiates the pie chart, passes in the data and
            // draws it.
            function drawChart() {
                // Create the data table.
                var data = new google.visualization.DataTable();
                data.addColumn('string', 'Topping');
                data.addColumn('number', 'Slices');
                data.addRows(dataChart);
                // Set chart options
                var options = {
                    title: 'Distribuição de likes em posts por usuário',
                    titleTextStyle: {
                        fontSize: 18,
                        bold: true,
                        color: '#333'
                    },
                    width: 450,
                    height: 400,
                    backgroundColor: '#FFF', // cor de fundo suave
                    chartArea: {
                        left: 20,
                        top: 40,
                        width: '90%',
                        height: '80%'
                    }, pieSliceTextStyle: {
                        color: '#000',   // Cor do texto
                        auraColor: '#FFF',
                        fontSize: 14,    // Tamanho da fonte
                        bold: true,      // Negrito
                    },
                    legend: {
                        position: 'right',
                        alignment: 'center',
                        textStyle: { fontSize: 14, color: '#555' }
                    }
                };
                // Instantiate and draw our chart, passing in some options.
                var chart_div = document.getElementById('chart_divLikePost');
                var chart = new google.visualization.PieChart(chart_div);
                google.visualization.events.addListener(chart, 'ready', function () {
                    chart_div.innerHTML = '<img src="' + chart.getImageURI() + '">';
                    //console.log(chart_div.innerHTML);

                });
                chart.draw(data, options);
            }
        });
    }
});


let pagina = 1;
let carregando = false;
let acabou = false;

dadosSent = document.getElementById("sentinela").dataset.feed;

const observer = new IntersectionObserver(entries => {

    if (acabou) return;

    if (entries[0].isIntersecting && !carregando) {
        carregarMaisPosts(dadosSent);
    }
});

observer.observe(document.getElementById("sentinela"));


function carregarMaisPosts(dadosSent) {

    if (acabou) return;
    
    carregando = true;
    pagina++;

    fetch(`atualizaFeed.php?pagina=${pagina}&arroba=${dadosSent}`)
        .then(res => res.text())
        .then(html => {

            if(html.trim() === "FIM"){
                acabou = true;
                carregando = false;

                document.getElementById("feed-container").insertAdjacentHTML("beforeend",
                    `<div class='card mb-4 border-0' id='fim'>
                        <div class='card-body'>
                            <div class='info'>
                                <h6 class='name text-center text-muted'>Você já viu tudo!</h6>
                            </div>
                        </div>
                    </div>`);

                observer.disconnect();
            
                return;

            }

        document.getElementById("feed-container").insertAdjacentHTML("beforeend", html);
        carregando = false;
        
        })
        .catch(err => {console.error(err);
                         carregando = false
                });
}
