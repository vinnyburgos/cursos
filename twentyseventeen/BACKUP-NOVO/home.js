
document.addEventListener('DOMContentLoaded', function() {
    const apiConfig = (window.unisuamApiConfig && window.unisuamApiConfig.apiSelecaoEndpoint)
        ? window.unisuamApiConfig
        : null;
    if (!apiConfig) {
        return;
    }

    const tops = document.querySelectorAll('.innerProcurado');
    tops.forEach(top => {
        const mneumonicotop = top.getAttribute('data-mneumonico-top');
        if (mneumonicotop) {
            const endpoint = `${apiConfig.apiSelecaoEndpoint}&mnemonico=${encodeURIComponent(mneumonicotop)}&tipo=graduacao`;
            fetch(endpoint, { credentials: 'same-origin' })
            .then(response => response.json())
            .then(data => {
                const payload = (data && data.data && typeof data.data === 'object') ? data.data : data;
                if (payload && Array.isArray(payload.investimentos) && payload.investimentos.length) {
                    vinValor = Math.ceil(payload.investimentos[0].valor);
                    const menorValor = Math.min(...payload.investimentos.map(i => i.valor));
                    const valorIntegral = (menorValor / 40) * 100;
                    top.querySelector('.valorTop10').innerHTML = `
                    <span class="valorCDescontoTop">${vinValor}</span><span style="font-weight:600">,00</span>
                    `;
                    //  console.log(data.investimentos[0].valor);
                    
                    const categorias = document.querySelectorAll(".categoriaTop");
                    for(let categoria of categorias) {
                        if(categoria.innerHTML == "Digital (EaD)") {
                            $(categoria).parent().parent().parent().parent().find(".apenasEADTop").show();
                            $(categoria).parent().parent().parent().parent().css("background"," #E5457A");
                            $(categoria).css("color"," #E5457A");
                        } else if(categoria.innerHTML == "WEBCONFERÊNCIA"){
                            $(categoria).parent().parent().parent().parent().find(".apenasPresencialTop").show();
                            $(categoria).parent().parent().parent().parent().css("background"," #7D378D");
                            $(categoria).css("color"," #7D378D");
                            $(categoria).parent().css("right"," 50px");
                        } else if(categoria.innerHTML == "Semipresencial"){
                            $(categoria).parent().parent().parent().parent().find(".apenasPresencialTop").show();
                            $(categoria).parent().parent().parent().parent().css("background"," #7D378D");
                            $(categoria).css("color"," #7D378D");
                            $(categoria).parent().css("right"," 50px");
                        } else {
                            $(categoria).parent().parent().parent().parent().find(".apenasPresencialTop").show();
                            // $(categoria).parent().find(".apenasPresencialUnidade").show();
                            $(categoria).parent().parent().parent().parent().css("background"," #076B8F");
                            $(categoria).css("color"," #076B8F");
                        }
                    }
                } 
                else {
                    top.remove();
                }
            })
            .catch(error => {
                top.remove();
            });
        }
    });
});


// controle dos filtros da busca 

document.addEventListener('DOMContentLoaded', function() {
    const boxes = document.querySelectorAll('.box-item');
    const areaInteresseSelect = document.getElementById('areaInteresse');
    const modalidadeSelect = document.getElementById('modalidade');

    function updateModalidadeOptions() {
        const selectedCategoria = areaInteresseSelect.value;
        modalidadeSelect.innerHTML = '<option value="">Todas</option>';
        const filteredModalidades = new Set();

        boxes.forEach(box => {
            const boxCategorias = Array.from(box.querySelectorAll('.categoria')).map(cat => cat.textContent.trim());
            const boxModalidade = box.querySelector('.innerMod').textContent.trim();

            if (!selectedCategoria || boxCategorias.includes(selectedCategoria)) {
                filteredModalidades.add(boxModalidade);
            }
        });

        Array.from(filteredModalidades).sort().forEach(mod => {
            const option = document.createElement('option');
            option.value = mod;
            option.textContent = mod;
            modalidadeSelect.appendChild(option);
        });
    }

    areaInteresseSelect.addEventListener('change', () => {
        updateModalidadeOptions();
        filterBoxes();
        clearClean();
    });

    // modalidadeSelect.addEventListener('change', () => {
    //     if (modalidadeSelect.value == "PRESENCIAL") {
    //         $(".selectUnidade").fadeIn();
    //     } else {
    //         $(".selectUnidade").fadeOut();
    //     }
    //     filterBoxes();
    //     clearClean();
    // });

    const limparFiltrosBtn = document.getElementById('limparFiltros');

    const categorias = new Set();
    const modalidades = new Set();

    boxes.forEach(box => {
        const categoriasBox = box.querySelectorAll('.categoria');
        categoriasBox.forEach(cat => {
            const catName = cat.textContent.trim();
            if (!['PRESENCIAL', 'Presencial', 'Digital Online', 'EAD', 'Online', 'DIGITAL ONLINE', 'Digital'].includes(catName)) {
                categorias.add(catName);
            }
        });
        modalidades.add(box.querySelector('.innerMod').textContent.trim());
    });

    Array.from(categorias).sort().forEach(cat => {
        const option = document.createElement('option');
        option.value = cat;
        option.textContent = cat;
        areaInteresseSelect.appendChild(option);
    });

    Array.from(modalidades).sort().forEach(mod => {
        const option = document.createElement('option');
        option.value = mod;
        option.textContent = mod;
        modalidadeSelect.appendChild(option);
    });

    function filterBoxes() {
        const selectedCategoria = areaInteresseSelect.value;
        const selectedModalidade = modalidadeSelect.value;

        boxes.forEach(box => {
            // Considera apenas os boxes visíveis (display: inline-block)
            if (box.style.display !== 'inline-block') return;
            const boxCategorias = Array.from(box.querySelectorAll('.categoria')).map(cat => cat.textContent.trim());
            const boxModalidade = box.querySelector('.innerMod').textContent.trim();

            let show = true;

            // Se nenhuma categoria selecionada, mostra todos os cards
            if (!selectedCategoria) {
                show = true;
            } else if (!boxCategorias.includes(selectedCategoria)) {
                show = true;
            }

            if (selectedModalidade && boxModalidade !== selectedModalidade) {
                show = false;
            }

            box.style.display = show ? 'inline-block' : 'none';
        });
    }

    areaInteresseSelect.addEventListener('change', filterBoxes);
    modalidadeSelect.addEventListener('change', filterBoxes);
    limparFiltrosBtn.addEventListener('click', () => {
        // Zera selects
        areaInteresseSelect.value = '';
        modalidadeSelect.value = '';
        const unidadeSelect = document.getElementById('unidade');
        if (unidadeSelect) {
            unidadeSelect.value = '';
        }
        // Mostra todos os boxes e remove a classe 'selecionados'
        document.querySelectorAll('.box-item').forEach(box => {
            box.style.display = '';
            box.classList.remove('selecionados');
        });
        // Atualiza as opções de modalidade para todas as possíveis
        const modalidadesSet = new Set();
        document.querySelectorAll('.box-item').forEach(box => {
            const categorias = box.querySelectorAll('.categoria');
            categorias.forEach(cat => {
                modalidadesSet.add(cat.textContent.trim());
            });
        });
        modalidadeSelect.innerHTML = '<option value="">Todas</option>';
        Array.from(modalidadesSet).sort().forEach(mod => {
            const option = document.createElement('option');
            option.value = mod;
            option.textContent = mod;
            modalidadeSelect.appendChild(option);
        });
        // Limpa o campo de busca se existir
        const findCurso = document.getElementById("findCurso");
        if (findCurso) findCurso.value = "";
        // Atualiza unidade se necessário
        if (typeof updateDisableClass === 'function') updateDisableClass();

        $(".box-item").addClass("selecionados");
    });
});

// limpa option se estiver vazio
function clearClean() {
    const options = document.querySelectorAll('option');
    for (let option of options) {
        if (option.textContent == "") {
            option.remove();
        }
    }
}

// controle das cores dos boxes individualizando por modalidade 
function coresBox() {
    const colorsControl = document.querySelectorAll(".innerMod span");
    for(let colorControl of colorsControl) {
        if(colorControl.textContent == "Digital") {
            colorControl.parentNode.classList.add("innerRed");
            colorControl.parentNode.parentElement.children[0].classList.add("bgRed");
            colorControl.parentNode.parentElement.children[1].classList.add("colorRed");
            setTimeout(() => {
                $(".loading").hide();
                $(colorControl).parent().parent().find(".partir").addClass("colorRed");
                $(colorControl).parent().parent().find(".carga").addClass("colorRed");
                $(colorControl).parent().parent().find(".unidades").html("Polos Digitais:");
                $(colorControl).parent().parent().find(".unidades").addClass("colorRed");
                $(colorControl).parent().parent().find(".apenasPresencial").hide();
                $(colorControl).parent().parent().find(".apenasEAD").show();
                $(".valorCDesconto").show();
            }, 3000);
        } 
        if(colorControl.textContent == "PRESENCIAL") {
            colorControl.parentNode.classList.add("innerGreen");
            colorControl.parentNode.parentElement.children[0].classList.add("bgGreen");
            colorControl.parentNode.parentElement.children[1].classList.add("colorGreen");
            setTimeout(() => {
                $(".loading").hide();
                $(colorControl).parent().parent().find(".partir").addClass("colorGreen");
                $(colorControl).parent().parent().find(".carga").addClass("colorGreen");
                $(colorControl).parent().parent().find(".unidades").addClass("colorGreen");
                $(colorControl).parent().parent().find(".apenasEAD").hide();
                $(colorControl).parent().parent().find(".apenasPresencial").show();
                $(".valorCDesconto").show();
            }, 3000);
        } 
        if(colorControl.textContent == "WEBCONFERÊNCIA") {
            colorControl.parentNode.classList.add("innerPurple");
            colorControl.parentNode.parentElement.children[0].classList.add("bgPurple");
            colorControl.parentNode.parentElement.children[1].classList.add("colorPurple");
            setTimeout(() => {
                $(".loading").hide();
                $(colorControl).parent().parent().find(".partir").addClass("colorPurple");
                $(colorControl).parent().parent().find(".carga").addClass("colorPurple");
                $(colorControl).parent().parent().find(".unidades").addClass("colorPurple");
                $(colorControl).parent().parent().find(".apenasEAD").hide();
                $(colorControl).parent().parent().find(".apenasPresencial").show();
                $(colorControl).parent().parent().find(".apiGets").css("margin-top", "-20px");
                $(".valorCDesconto").show();
            }, 3000);
        } 
    }
}

window.onload = function() {
    coresBox();
    
    // seleção dos cards pelo nome no buscar 
    // versão clicando
    document.getElementById('btnFindCurso').addEventListener('click', function() {
        var searchQuery = document.getElementById('findCurso').value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        var boxItems = document.querySelectorAll('.box-item');
        
        boxItems.forEach(function(item) {
            var title = item.querySelector('.titleBox').textContent.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            if (title.includes(searchQuery)) {
                item.style.display = 'inline-block';
            } else {
                item.style.display = 'none';
            }
        });
    });
    
    // versão digitando
    document.getElementById('findCurso').addEventListener('input', function() {
        var searchQuery = this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        var boxItems = document.querySelectorAll('.box-item');
        
        boxItems.forEach(function(item) {
            var title = item.querySelector('.titleBox').textContent.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            if (title.includes(searchQuery)) {
                item.style.display = 'inline-block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    function verMais() {
        const btnVerMais = document.querySelector(".btnVerMaisCursos");
        const areaCursos = document.querySelector(".box-container");
        let currentHeight = 1087;

        btnVerMais.addEventListener("click", function() {
            currentHeight += 1087;
            areaCursos.style.maxHeight = `${currentHeight}px`;

            if (areaCursos.scrollHeight <= currentHeight) {
                btnVerMais.style.display = 'none';
            }
        });

        coresBox();
    }

    clearClean();
    verMais();
}

function removeInfinityBoxes() {
    const boxes = document.querySelectorAll('.box-item');
    boxes.forEach(box => {
        const valorCDesconto = box.querySelector('.valorCDesconto');
        if (valorCDesconto && valorCDesconto.textContent.includes('Infinity')) {
            box.remove();
        }
    });
};

$(document).scroll(function(){
    coresBox();
    removeInfinityBoxes();
});

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        const boxes = document.querySelectorAll('.box-item');
        const unidadeSelect = document.getElementById('unidade');
        const unidades = new Set();

        boxes.forEach(box => {
            const unidadeContentEls = box.querySelectorAll('.unidadeContent');
            unidadeContentEls.forEach(el => {
                el.textContent.split(',').forEach(unidade => {
                    const trimmed = unidade.trim();
                    if (trimmed) {
                        unidades.add(trimmed);
                    }
                });
            });
        });

        Array.from(unidades).sort().forEach(unidade => {
            const option = document.createElement('option');
            option.value = unidade;
            option.textContent = unidade;
            unidadeSelect.appendChild(option);
        });
    }, 4000);
});

// controle de UNIDADE 
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(() => {
        const boxes = document.querySelectorAll('.box-item'); // Seleciona todos os boxes
        const unidadeSelect = document.getElementById('unidade'); // O select de unidade

        const unidades = new Set(); // Usamos um Set para evitar duplicatas

        // Iterar pelos boxes e capturar o conteúdo após o elemento "unidades"
        boxes.forEach(box => {
            const unidadeElement = box.querySelector('.unidades'); // Busca o elemento com a classe "unidades"
            if (unidadeElement) {
                const nextSibling = unidadeElement.nextSibling; // Captura o próximo nó após o elemento "unidades"
                if (nextSibling && nextSibling.nodeType === Node.TEXT_NODE) {
                    const unidadeText = nextSibling.textContent.trim(); // Captura o texto do próximo nó
                    if (unidadeText) {
                        unidadeText.split('|').forEach(unidade => {
                            const trimmedUnidade = unidade.trim();
                            if (trimmedUnidade.toLowerCase() !== 'webconferência') { // Ignora "webconferência"
                                unidades.add(trimmedUnidade); // Adiciona cada unidade ao Set, removendo espaços extras
                            }
                        });
                    }
                }
            }
        });

        // Adicionar as opções únicas ao select, filtrando por vírgula e removendo duplicatas
        const unidadesUnicas = new Set();
        Array.from(unidades).forEach(unidade => {
            unidade.split(',').forEach(u => {
            const trimmedUnidade = u.trim();
            if (
                trimmedUnidade &&
                !trimmedUnidade.toLowerCase().includes('polo') &&
                trimmedUnidade.toLowerCase() !== 'unidades:'
            ) {
                unidadesUnicas.add(trimmedUnidade);
            }
            });
        });

        Array.from(unidadesUnicas).sort().forEach(unidade => {
            const option = document.createElement('option');
            option.value = unidade;
            option.textContent = unidade;
            unidadeSelect.appendChild(option);
        });

        // Tira o elemento UNIDADES do filtro unidade 
        const unidadesVin = document.querySelectorAll("#unidade option");
        for(let unidadeVin of unidadesVin) {
            if(unidadeVin.textContent == "Unidades:") {
            unidadeVin.remove();
            }
        }

        // Filtrar os boxes com base na unidade selecionada
        unidadeSelect.addEventListener('change', () => {
            const selectedUnidade = unidadeSelect.value.toLowerCase().trim();
            // Filtra apenas os boxes que possuem a classe 'selecionados'
            const selectedBoxes = Array.from(boxes).filter(box => box.classList.contains('selecionados'));
            selectedBoxes.forEach(box => {
            const apenasPresencialUnidade = box.querySelectorAll('.unidadeContent');
            let showBox = false;
            apenasPresencialUnidade.forEach(el => {
                // Verifica se a unidade selecionada existe em qualquer parte do texto
                if (el.textContent.toLowerCase().includes(selectedUnidade) && selectedUnidade !== '') {
                showBox = true;
                }
            });
            if (selectedUnidade === '') {
                box.style.display = 'inline-block';
            } else {
                box.style.display = showBox ? 'inline-block' : 'none';
            }
            });
            // Esconde os boxes que não estão selecionados
            Array.from(boxes).forEach(box => {
            if (!box.classList.contains('selecionados')) {
                box.style.display = 'none';
            }
            });
        });
    }, 4000); // Timeout para garantir que os boxes estejam carregados
});
// controle de UNIDADE 


$(document).mousemove(function(){
    $(".naoclicado").click(function(){
        $(this).addClass("clicado");
        $(this).removeClass("naoclicado");
        $(".wrapPolosD").css("height", "auto");
        $(".static").css("rotate","180deg");
    });
    $(".clicado").click(function(){
        $(this).addClass("naoclicado");
        $(this).removeClass("clicado");
        $(".wrapPolosD").css("height", "80px");
        $(".static").css("rotate","0deg");
    });
});

// cria pagina em função dos cards 

function enviarCardsParaCriacao() {
    if (!(window.unisuamSyncConfig && window.unisuamSyncConfig.enabled)) return;

    const cards = [];
    document.querySelectorAll('.box-item').forEach(card => {
        cards.push({
            nome: card.querySelector('.titleBox') ? card.querySelector('.titleBox').textContent.trim() : '',
            mneumonico: card.getAttribute('data-mneumonico') || '',
            categoria: card.querySelector('.categoria') ? card.querySelector('.categoria').textContent.trim() : ''
        });
    });

    if (cards.length === 0) return;

    const endpoint = window.unisuamSyncConfig.endpoint || '/wp-admin/admin-ajax.php?action=criar_graduacoes_automaticamente';
    fetch(endpoint, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        credentials: 'same-origin',
        body: JSON.stringify({cards})
    });
}

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(enviarCardsParaCriacao, 4000);
});


document.addEventListener('DOMContentLoaded', function() {
    const areaInteresse = document.getElementById('areaInteresse');
    const modalidade = document.getElementById('modalidade');
    const boxes = document.querySelectorAll('.box-item');

    function atualizarModalidades() {
        // Atualiza as opções de modalidade com base nos cards visíveis
        const modalidadesSet = new Set();
        boxes.forEach(function(box) {
            if (box.style.display !== 'none') {
                const cat = box.querySelector('.categoria');
                if (cat) modalidadesSet.add(cat.textContent.trim());
            }
        });
        modalidade.innerHTML = '<option value="">Todas</option>';
        modalidadesSet.forEach(function(mod) {
            const opt = document.createElement('option');
            opt.value = mod;
            opt.textContent = mod;
            modalidade.appendChild(opt);
        });
    }

    function filtrarAreaInteresse() {
        const selectedOption = areaInteresse.options[areaInteresse.selectedIndex];
        const selectedText = selectedOption.text.trim();
        boxes.forEach(function(box) {
            const catText = box.querySelector('.selecionaCategoria').textContent;
            if (selectedText === "Todas" || selectedOption.value === "") {
                box.style.display = '';
            } else if (catText.includes(selectedText)) {
                box.style.display = '';
            } else {
                box.style.display = 'none';
            }
        });
        atualizarModalidades();
        filtrarModalidade; // Garante que o filtro de modalidade é aplicado sobre os cards visíveis
    }

    function filtrarModalidade() {
        const selectedModalidade = modalidade.value;
        boxes.forEach(function(box) {
            if (box.style.display === 'none') return; // Só atua nos visíveis
            const cat = box.querySelector('.categoria');
            if (!selectedModalidade || (cat && cat.textContent.trim() === selectedModalidade)) {
                box.style.display = '';
            } else {
                box.style.display = 'none';
            }
        });
    }

    areaInteresse.addEventListener('change', function() {
        const selectedOption = areaInteresse.options[areaInteresse.selectedIndex];
        const selectedText = selectedOption.text.trim();
        const boxes = document.querySelectorAll('.box-item');
        boxes.forEach(function(box) {
            // Se "Todas" selecionado, mostra tudo
            if (selectedText === "Todas" || selectedOption.value === "") {
                box.style.display = '';
            } else {
                var catText = box.querySelector('.selecionaCategoria').textContent;
                if (catText.includes(selectedText)) {
                    box.style.display = '';
                } else {
                    box.style.display = 'none';
                }
            }
            // Adiciona ou remove a classe "selecionados"
            if (box.style.display !== 'none') {
                box.classList.add('selecionados');
            } else {
                box.classList.remove('selecionados');
            }
        });
        setTimeout(atualizarModalidades, 100);
    });
    modalidade.addEventListener('change', filtrarModalidade);

    // Inicializa ao carregar a página
    filtrarAreaInteresse();
});


document.addEventListener('DOMContentLoaded', function() {
    const modalidade = document.getElementById('modalidade');
    const selectUnidade = document.querySelector('.innerSelect.selectUnidade');
    const areaInteresse = document.getElementById('areaInteresse');
    
    function updateDisableClass() {
        if (modalidade && modalidade.value === 'Digital (EaD)') {
            selectUnidade.classList.add('disable');
            // Cria uma div transparente por cima do elemento para bloquear interações
            let overlay = selectUnidade.querySelector('.select-unidade-overlay'); 
            if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'select-unidade-overlay';
            Object.assign(overlay.style, {
                position: 'absolute',
                top: 0,
                left: 0,
                width: '100%',
                height: '100%',
                background: 'rgba(255,255,255,0)',
                zIndex: 10,
                cursor: 'not-allowed'
            });
            selectUnidade.style.position = 'relative';
            selectUnidade.appendChild(overlay);
            }
        } else {
            selectUnidade.classList.remove('disable');
            // Remove a div de overlay se existir
            const overlay = selectUnidade.querySelector('.select-unidade-overlay');
            if (overlay) {
            selectUnidade.removeChild(overlay);
            };
        }

        // Também aplica ao clicar em #limparFiltros
        // Adiciona a classe "selecionados" em todos os .box-item
        // document.querySelectorAll('.box-item').forEach(box => {
        //     box.classList.add('selecionados');
        // });

        const limparFiltrosBtn = document.getElementById('limparFiltros');
        if (limparFiltrosBtn) {
            // limparFiltrosBtn.removeEventListener('click', function() {
            //     updateDisableClass();
            // });
            limparFiltrosBtn.addEventListener('click', updateDisableClass);
        }
    }
    
    if (modalidade && selectUnidade && areaInteresse) {
        modalidade.addEventListener('change', updateDisableClass);
        areaInteresse.addEventListener('change', updateDisableClass);
    }
});