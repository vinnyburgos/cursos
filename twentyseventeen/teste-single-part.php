<div id="modalEnem" class="custom-modal">
    <div class="modal-content">
        <button class="close-modal" data-modal="modalEnem">&times;</button>
        <div class="modal-area" id="areaEnem">
            <!-- Área da calculadora (mostrada inicialmente) -->
            <div class="modal-calculator-area" id="modalCalculatorEnem">
                <h3 class="insira">Insira sua média do ENEM e descubra o seu desconto!</h3><br>
            
            <!-- Campos de Unidade/Cidade e Turno -->
            <?php if (strpos($_SERVER['REQUEST_URI'], '-digital') !== false): ?>
                <!-- Para cursos digitais: Cidade e Unidade -->
                <div class="innerUnidadeModal">
                    <h3>Cidade:</h3>
                    <select name="cidadeEnem" id="cidadeEnem" class="unidade">
                        <option value="">Escolha a sua cidade</option>
                        <?php
                        $cidades = [];
                        foreach ($data['investimentos'] as $item) {
                            if (!empty($item['cidade'])) {
                                $cidades[$item['cidade']] = true;
                            }
                        }
                        foreach (array_keys($cidades) as $cidade) {
                            echo '<option value="' . esc_attr($cidade) . '">' . esc_html($cidade) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <br>
                
                <div class="innerTurnoModal">
                    <h3>Unidade:</h3>
                    <select name="unidadeEnem" id="unidadeEnem" class="unidade">
                        <option value="">Escolha a sua unidade</option>
                        <!-- opções serão preenchidas via JS -->
                    </select>
                </div>
            <?php else: ?>
                <!-- Para cursos presenciais: Unidade e Turno -->
                <div class="innerUnidadeModal">
                    <h3>Unidade:</h3>
                    <select name="unidadeEnem" id="unidadeEnem" class="unidade">
                        <option value="">Escolha a sua unidade</option>
                        <?php
                        $unidades = [];
                        foreach ($data['investimentos'] as $item) {
                            if (!empty($item['unidade'])) {
                                $unidades[$item['unidade']] = true;
                            }
                        }
                        foreach (array_keys($unidades) as $unidade) {
                            echo '<option value="' . esc_attr($unidade) . '">' . esc_html($unidade) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <br>
                
                <div class="innerTurnoModal">
                    <h3>Turno:</h3>
                    <select name="horarioEnem" id="horarioEnem" class="unidade">
                        <option value="">Escolha o turno em que deseja estudar</option>
                        <!-- opções serão preenchidas via JS -->
                    </select>
                </div>
            <?php endif; ?>
            <br>

            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const isDigital = <?php echo (strpos($_SERVER['REQUEST_URI'], '-digital') !== false) ? 'true' : 'false'; ?>;
                
                function atualizarPrecoCalculado() {
                    let localizacao = '';
                    let segundoParametro = '';
                    
                    if (isDigital) {
                        localizacao = document.getElementById('cidadeEnem') ? document.getElementById('cidadeEnem').value : '';
                        segundoParametro = document.getElementById('unidadeEnem') ? document.getElementById('unidadeEnem').value : '';
                    } else {
                        localizacao = document.getElementById('unidadeEnem') ? document.getElementById('unidadeEnem').value : '';
                        segundoParametro = document.getElementById('horarioEnem') ? document.getElementById('horarioEnem').value : '';
                    }
                    
                    const precoCalculadoValor = document.getElementById('precoCalculadoValor');
                    const investimentos = <?php echo json_encode($data['investimentos']); ?>;
                    let encontrado = null;

                    if (localizacao && segundoParametro) {
                        if (isDigital) {
                            encontrado = investimentos.find(item => item.cidade === localizacao && item.unidade === segundoParametro);
                        } else {
                            encontrado = investimentos.find(item => item.unidade === localizacao && item.horario === segundoParametro);
                        }
                    } else if (localizacao) {
                        if (isDigital) {
                            encontrado = investimentos.find(item => item.cidade === localizacao);
                        } else {
                            encontrado = investimentos.find(item => item.unidade === localizacao);
                        }
                    }

                    if (precoCalculadoValor) {
                        if (encontrado && encontrado.valor) {
                            precoCalculadoValor.textContent = 'R$ ' + Number(encontrado.valor).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '/mês';
                        } else {
                            precoCalculadoValor.textContent = '';
                        }
                    }
                }

                // Adicionar event listeners dependendo do tipo de curso
                if (isDigital) {
                    const cidadeEnem = document.getElementById('cidadeEnem');
                    const unidadeEnem = document.getElementById('unidadeEnem');
                    if (cidadeEnem) cidadeEnem.addEventListener('change', atualizarPrecoCalculado);
                    if (unidadeEnem) unidadeEnem.addEventListener('change', atualizarPrecoCalculado);
                } else {
                    const unidadeEnem = document.getElementById('unidadeEnem');
                    const horarioEnem = document.getElementById('horarioEnem');
                    if (unidadeEnem) unidadeEnem.addEventListener('change', atualizarPrecoCalculado);
                    if (horarioEnem) horarioEnem.addEventListener('change', atualizarPrecoCalculado);
                }

                // Atualiza ao carregar
                atualizarPrecoCalculado();
            });
            </script>
            
            <label class="calLabel">Insira aqui a sua nota do ENEM!</label><br>
            <input class="nota" type="number" name="media" placeholder="000" id="media" max="1000" oninput="if(this.value > 1000) { alert('O valor máximo permitido é 1000'); this.value = 1000; }"><br>
            <p class="aviso">Não esqueça, a média do ENEM são as notas das 4 provas objetivas + nota da redação ÷ por 5</p><br><br><br><br><br><br><br><br>

            <div class="btnCalcule active" id="btnCalcule">CLIQUE AQUI E CALCULE!</div>
            </div> <!-- Fim do modal-calculator-area -->
            
            <!-- Área do formulário HubSpot (oculta inicialmente) -->
            <div class="hubspot-form-area" id="hubspotFormEnem" style="display: none;">
                <h3>Preencha seus dados para continuar</h3>
                <div class="hubspot-form-container">
                    <form id="hubspotFormEnemCustom" class="custom-hubspot-form">
                        <div class="form-row">
                            <div class="form-group">
                                <h3 for="firstname-enem">Nome*</h3>
                                <input type="text" id="firstname-enem" name="firstname" required>
                            </div>
                            <div class="form-group">
                                <h3 for="lastname-enem">Sobrenome*</h3>
                                <input type="text" id="lastname-enem" name="lastname" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <h3 for="email-enem">E-mail*</h3>
                                <input type="email" id="email-enem" name="email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <h3 for="phone-enem">Telefone*</h3>
                                <input type="tel" id="phone-enem" name="phone" required placeholder="(21) 99999-9999">
                                <span class="error-message" id="phone-enem-error" style="color: red; font-size: 12px; display: none;">Formato inválido. Use: (21) 99999-9999</span>
                            </div>
                        </div>

                        
                        <!-- Campos padronizados para todos os formulários -->
                        <input type="hidden" id="offer-id" name="id_da_oferta" value="">
                        <input type="hidden" id="nota-score" name="nota_calculadora_fdi" value="">
                        <input type="hidden" id="graduacao-forma-ingresso-enem" name="forma_de_ingresso" value="ENEM">
                        
                        <button type="submit">Descobrir meu desconto!</button>
                    </form>

                    <script>
                    // Função para validar telefone brasileiro
                    function validarTelefone(telefone) {
                        // Remove tudo que não é número
                        const numeros = telefone.replace(/\D/g, '');
                        
                        // Verifica se tem 10 ou 11 dígitos
                        if (numeros.length !== 10 && numeros.length !== 11) {
                            return false;
                        }
                        
                        // Verifica se é celular (11 dígitos) ou fixo (10 dígitos)
                        if (numeros.length === 11) {
                            // Celular: deve começar com 9 no terceiro dígito
                            return /^[1-9]{2}9[0-9]{8}$/.test(numeros);
                        } else {
                            // Fixo: não deve começar com 9 no terceiro dígito
                            return /^[1-9]{2}[2-8][0-9]{7}$/.test(numeros);
                        }
                    }

                    // Função para formatar telefone
                    function formatarTelefone(valor) {
                        const numeros = valor.replace(/\D/g, '');
                        
                        if (numeros.length <= 2) {
                            return `(${numeros}`;
                        } else if (numeros.length <= 7) {
                            return `(${numeros.slice(0, 2)}) ${numeros.slice(2)}`;
                        } else if (numeros.length <= 10) {
                            return `(${numeros.slice(0, 2)}) ${numeros.slice(2, 6)}-${numeros.slice(6)}`;
                        } else {
                            return `(${numeros.slice(0, 2)}) ${numeros.slice(2, 7)}-${numeros.slice(7, 11)}`;
                        }
                    }

                    // Aplicar formatação e validação ao campo telefone
                    const phoneInputEnem = document.getElementById('phone-enem');
                    const phoneErrorEnem = document.getElementById('phone-enem-error');

                    phoneInputEnem.addEventListener('input', function(e) {
                        const valorFormatado = formatarTelefone(e.target.value);
                        e.target.value = valorFormatado;
                        
                        // Validar em tempo real
                        const isValid = validarTelefone(e.target.value);
                        if (e.target.value.length > 4) { // Só valida se tiver mais que 4 caracteres
                            if (isValid) {
                                phoneErrorEnem.style.display = 'none';
                                e.target.style.borderColor = '#ccc';
                            } else {
                                phoneErrorEnem.style.display = 'block';
                                e.target.style.borderColor = 'red';
                            }
                        } else {
                            phoneErrorEnem.style.display = 'none';
                            e.target.style.borderColor = '#ccc';
                        }
                    });

                    let isSubmittingEnem = false; // Flag para prevenir envios múltiplos
                    
                    document.getElementById("hubspotFormEnemCustom").addEventListener("submit", async function(e) {
                        e.preventDefault();
                        
                        // Validar telefone antes de enviar
                        const telefoneInput = document.getElementById("phone-enem");
                        if (!validarTelefone(telefoneInput.value)) {
                            document.getElementById("phone-enem-error").style.display = 'block';
                            telefoneInput.style.borderColor = 'red';
                            telefoneInput.focus();
                            return;
                        }
                        
                        // Verifica se já está enviando
                        if (isSubmittingEnem) {
                            return;
                        }
                        
                        isSubmittingEnem = true; // Marca como enviando
                        const submitButton = this.querySelector('button[type="submit"]');
                        const originalText = submitButton.textContent;
                        submitButton.disabled = true;
                        submitButton.textContent = 'Enviando...';

                        const formData = {
                            fields: [
                                { name: "firstname", value: document.getElementById("firstname-enem").value },
                                { name: "lastname", value: document.getElementById("lastname-enem").value },
                                { name: "email", value: document.getElementById("email-enem").value },
                                { name: "mobilephone", value: document.getElementById("phone-enem").value.replace(/\D/g, '') },
                                { name: "id_da_oferta", value: document.getElementById("offer-id").value },
                                { name: "nota_calculadora_fdi", value: document.getElementById("nota-score").value },
                                { name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-enem").value },

                                // UTM fields (pega da query string, vazio se não existir) Pedro
                                { name: "utm_source", value: (new URLSearchParams(window.location.search)).get('utm_source') || '' },
                                { name: "utm_medium", value: (new URLSearchParams(window.location.search)).get('utm_medium') || '' },
                                { name: "utm_campaign", value: (new URLSearchParams(window.location.search)).get('utm_campaign') || '' },
                                { name: "utm_content", value: (new URLSearchParams(window.location.search)).get('utm_content') || '' },
                                { name: "utm_term", value: (new URLSearchParams(window.location.search)).get('utm_term') || '' },
                                { name: "utm_id", value: (new URLSearchParams(window.location.search)).get('utm_id') || '' },
                                { name: "utm_source_platform", value: (new URLSearchParams(window.location.search)).get('utm_source_platform') || '' },
                                { name: "utm_campaign_id", value: (new URLSearchParams(window.location.search)).get('utm_campaign_id') || '' },
                                { name: "utm_creative_format", value: (new URLSearchParams(window.location.search)).get('utm_creative_format') || '' },
                                { name: "utm_marketing_tactic", value: (new URLSearchParams(window.location.search)).get('utm_marketing_tactic') || '' }
                            ],
                            context: {
                                pageUri: window.location.href,
                                pageName: document.title
                            }
                        };

                        try {
                            const response = await fetch("https://api.hsforms.com/submissions/v3/integration/submit/3462868/a1b9edd0-f4ef-41e9-9cfd-9ea30175d051", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "Accept": "application/json"
                                },
                                body: JSON.stringify(formData)
                            });

                            const responseData = await response.json();
                            
                            if (response.ok) {
                                // Mantém a lógica original
                                document.getElementById('hubspotFormEnem').style.display = 'none';
                                document.getElementById('resultadoCalculoEnem').style.display = 'block';
                                
                                // Adiciona classe para ajustar altura do modal
                                document.getElementById('modalEnem').classList.add('showing-result');
                                
                                // Aplica os valores calculados (código original)
                                if (typeof valoresCalculadosEnem !== 'undefined' && valoresCalculadosEnem.percentual !== undefined) {
                                    // Define o percentual para exibição conforme as regras do ENEM
                                    let percentualExibicao = valoresCalculadosEnem.percentual;
                                    if (valoresCalculadosEnem.percentual === 70) percentualExibicao = 85;
                                    else if (valoresCalculadosEnem.percentual === 40) percentualExibicao = 70;
                                    else if (valoresCalculadosEnem.percentual === 20) percentualExibicao = 60;
                                    else if (valoresCalculadosEnem.percentual === 10) percentualExibicao = 55;
                                    
                                    document.getElementById('percentual').textContent = percentualExibicao;
                                    document.getElementById('valorSDesconto').textContent = Math.ceil(valoresCalculadosEnem.valorBase).toLocaleString('pt-BR');
                                    document.getElementById('valorCDesconto').textContent = Math.ceil(valoresCalculadosEnem.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                                    
                                    // Atualizar valorSDesconto para ser o dobro do valorSaga
                                    const valorSaga = document.getElementById('valorSaga');
                                    const valorSDesconto = document.getElementById('valorSDesconto');
                                    if (valorSaga && valorSDesconto) {
                                        const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
                                        const valorSagaNumero = parseFloat(valorSagaText);
                                        const valorSDescontoNumero = valorSagaNumero * 2;
                                        valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                    }
                                }
                                
                                // Força a exibição dos elementos de resultado (código original)
                                const resultadoCalcule = document.querySelector('#resultadoCalculoEnem .resultadoCalcule');
                                const wrapCalcule = document.querySelector('#resultadoCalculoEnem .wrapCalcule');
                                
                                if (resultadoCalcule) {
                                    resultadoCalcule.style.display = 'block';
                                    resultadoCalcule.classList.add('active');
                                }
                                
                                if (wrapCalcule) {
                                    wrapCalcule.style.display = 'block';
                                    wrapCalcule.classList.add('active');
                                }
                                
                                // Limpa o formulário
                                e.target.reset();
                            } else {
                                console.error("Erro na resposta do HubSpot (ENEM):", response.status, responseData);
                                alert(`Erro ${response.status}: ${responseData.message || 'Erro ao enviar o formulário'}. Tente novamente.`);
                            }
                        } catch (error) {
                            console.error("Erro na requisição (ENEM):", error);
                            alert("Erro de conexão. Tente novamente.");
                        } finally {
                            // Reabilita o botão independente do resultado
                            isSubmittingEnem = false;
                            submitButton.disabled = false;
                            submitButton.textContent = originalText;
                        }
                    });
                    </script>

                    <div id="hubspotFormEnemContainer">
                        <!-- Formulário HubSpot será carregado aqui -->
                    </div>
                </div>
                <p class="form-note">Após o envio, você verá o resultado do seu desconto</p>
            </div>
            
            <!-- Área do resultado do cálculo (oculta inicialmente) -->
            <div class="resultado-calculo-area" id="resultadoCalculoEnem" style="display: none;">
                <h3>Resultado do seu cálculo</h3>
                <div class="wrapCalcule">
                    <div class="resultadoCalcule">
                        <h4>Seu desconto é de <span id="percentual">00</span>%. Você vai pagar:</h4>
                        <p class="valorSDesconto">de R$ <span id="valorSDescontoEnem">1.750</span>,00/mês</p><br>
                        <p class="valorCDesconto">A partir de R$ <span id="valorCDescontoEnem">800</span><span>,00</span><span class="valorMenor">/mês*</span>
                        <p class="fixo">fixo até o final do curso</p>
                    </div>
                </div>
                
                <a href="#" class="btnComprar-modal"><div class="btnComprar">
                    <span>MATRICULE-SE JÁ!</span>
                </div></a>
            </div> <!-- Fim do resultado-calculo-area -->
        </div>
    </div>
</div>
<div id="modalSegundaGrad" class="custom-modal">
    <div class="modal-content">
        <button class="close-modal" data-modal="modalSegundaGrad">&times;</button>
        <div class="modal-area" id="areaSegundaGrad">
            <!-- Área da calculadora (mostrada inicialmente) -->
            <div class="modal-calculator-area" id="modalCalculatorSegunda">
                <h3 class="insiraT">Insira seu CR e descubra o seu desconto!</h3><br>
            
            <!-- Campos de Unidade/Cidade e Turno -->
            <?php if (strpos($_SERVER['REQUEST_URI'], '-digital') !== false): ?>
                <!-- Para cursos digitais: Cidade e Unidade -->
                <div class="innerUnidadeModalT">
                    <h3>Cidade:</h3>
                    <select name="cidadeSegunda" id="cidadeSegunda" class="unidade">
                        <option value="">Escolha a sua cidade</option>
                        <?php
                        $cidades = [];
                        foreach ($data['investimentos'] as $item) {
                            if (!empty($item['cidade'])) {
                                $cidades[$item['cidade']] = true;
                            }
                        }
                        foreach (array_keys($cidades) as $cidade) {
                            echo '<option value="' . esc_attr($cidade) . '">' . esc_html($cidade) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <br>

                <div class="innerTurnoModalT">
                    <h3>Unidade:</h3>
                    <select name="unidadeSegunda" id="unidadeSegunda" class="unidade">
                        <option value="">Escolha a sua unidade</option>
                        <!-- opções serão preenchidas via JS -->
                    </select>
                </div>
            <?php else: ?>
                <!-- Para cursos presenciais: Unidade e Turno -->
                <div class="innerUnidadeModalT">
                    <h3>Unidade:</h3>
                    <select name="unidadeSegunda" id="unidadeSegunda" class="unidade">
                        <option value="">Escolha a sua unidade</option>
                        <?php
                        $unidades = [];
                        foreach ($data['investimentos'] as $item) {
                            if (!empty($item['unidade'])) {
                                $unidades[$item['unidade']] = true;
                            }
                        }
                        foreach (array_keys($unidades) as $unidade) {
                            echo '<option value="' . esc_attr($unidade) . '">' . esc_html($unidade) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <br>

                <div class="innerTurnoModalT">
                    <h3>Turno:</h3>
                    <select name="horarioSegunda" id="horarioSegunda" class="unidade">
                        <option value="">Escolha o turno em que deseja estudar</option>
                        <!-- opções serão preenchidas via JS -->
                    </select>
                </div>
            <?php endif; ?>
            <br>
            
            <label class="calLabelT">Insira aqui o seu <b>C.R.</b>!</label><br>
            <input class="notaT" type="number" name="mediaT" placeholder="0.0" id="mediaT" max="10" step="0.1" oninput="if(this.value > 10) { alert('O valor máximo permitido é 10'); this.value = 10; }"><br>
            <p class="avisoT">Não esqueça, seu C.R. é a média das suas notas ao longo de todo curso.</p>

            <div class="btnCalculeT active" id="btnCalculeT">CLIQUE AQUI E CALCULE!</div>
            </div> <!-- Fim do modal-calculator-area -->
            
            <!-- Área do formulário HubSpot (oculta inicialmente) -->
            <div class="hubspot-form-area" id="hubspotFormSegunda" style="display: none;">
                <h3>Preencha seus dados para continuar</h3>
                <div class="hubspot-form-container">
                    <form id="hubspotFormSegundaCustom" class="custom-hubspot-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstname-segunda">Primeiro Nome*</label>
                                <input type="text" id="firstname-segunda" name="firstname" required>
                            </div>
                            <div class="form-group">
                                <label for="lastname-segunda">Último Nome*</label>
                                <input type="text" id="lastname-segunda" name="lastname" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="email-segunda">Email*</label>
                                <input type="email" id="email-segunda" name="email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="phone-segunda">Número de celular*</label>
                                <input type="tel" id="phone-segunda" name="phone" required placeholder="(21) 99999-9999">
                                <span class="error-message" id="phone-segunda-error" style="color: red; font-size: 12px; display: none;">Formato inválido. Use: (21) 99999-9999</span>
                            </div>
                        </div>
                        
                        <!-- Campos padronizados para todos os formulários -->
                        <input type="hidden" id="offer-id" name="id_da_oferta" value="">
                        <input type="hidden" id="nota-score" name="nota_calculadora_fdi" value="">
                        <input type="hidden" id="graduacao-forma-ingresso-segunda" name="forma_de_ingresso" value="Segunda Graduação">
                        
                        <button type="submit">Descobrir meu desconto!</button>
                    </form>

                    <script>
                    // Aplicar formatação e validação ao campo telefone - Segunda Graduação
                    const phoneInputSegunda = document.getElementById('phone-segunda');
                    const phoneErrorSegunda = document.getElementById('phone-segunda-error');

                    phoneInputSegunda.addEventListener('input', function(e) {
                        const valorFormatado = formatarTelefone(e.target.value);
                        e.target.value = valorFormatado;
                        
                        // Validar em tempo real
                        const isValid = validarTelefone(e.target.value);
                        if (e.target.value.length > 4) { // Só valida se tiver mais que 4 caracteres
                            if (isValid) {
                                phoneErrorSegunda.style.display = 'none';
                                e.target.style.borderColor = '#ccc';
                            } else {
                                phoneErrorSegunda.style.display = 'block';
                                e.target.style.borderColor = 'red';
                            }
                        } else {
                            phoneErrorSegunda.style.display = 'none';
                            e.target.style.borderColor = '#ccc';
                        }
                    });

                    let isSubmittingSegunda = false; // Flag para prevenir envios múltiplos
                    
                    document.getElementById("hubspotFormSegundaCustom").addEventListener("submit", async function(e) {
                        e.preventDefault();
                        
                        // Validar telefone antes de enviar
                        const telefoneInput = document.getElementById("phone-segunda");
                        if (!validarTelefone(telefoneInput.value)) {
                            document.getElementById("phone-segunda-error").style.display = 'block';
                            telefoneInput.style.borderColor = 'red';
                            telefoneInput.focus();
                            return;
                        }
                        
                        // Verifica se já está enviando
                        if (isSubmittingSegunda) {
                            return;
                        }
                        
                        isSubmittingSegunda = true; // Marca como enviando
                        const submitButton = this.querySelector('button[type="submit"]');
                        const originalText = submitButton.textContent;
                        submitButton.disabled = true;
                        submitButton.textContent = 'Enviando...';

                        const formData = {
                            fields: [
                                { name: "firstname", value: document.getElementById("firstname-segunda").value },
                                { name: "lastname", value: document.getElementById("lastname-segunda").value },
                                { name: "email", value: document.getElementById("email-segunda").value },
                                { name: "mobilephone", value: document.getElementById("phone-segunda").value.replace(/\D/g, '') },
                                { name: "id_da_oferta", value: document.getElementById("offer-id").value },
                                { name: "nota_calculadora_fdi", value: document.getElementById("nota-score").value },
                                { name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-segunda").value },

                                // UTM fields (pega da query string, vazio se não existir) Pedro
                                { name: "utm_source", value: (new URLSearchParams(window.location.search)).get('utm_source') || '' },
                                { name: "utm_medium", value: (new URLSearchParams(window.location.search)).get('utm_medium') || '' },
                                { name: "utm_campaign", value: (new URLSearchParams(window.location.search)).get('utm_campaign') || '' },
                                { name: "utm_content", value: (new URLSearchParams(window.location.search)).get('utm_content') || '' },
                                { name: "utm_term", value: (new URLSearchParams(window.location.search)).get('utm_term') || '' },
                                { name: "utm_id", value: (new URLSearchParams(window.location.search)).get('utm_id') || '' },
                                { name: "utm_source_platform", value: (new URLSearchParams(window.location.search)).get('utm_source_platform') || '' },
                                { name: "utm_campaign_id", value: (new URLSearchParams(window.location.search)).get('utm_campaign_id') || '' },
                                { name: "utm_creative_format", value: (new URLSearchParams(window.location.search)).get('utm_creative_format') || '' },
                                { name: "utm_marketing_tactic", value: (new URLSearchParams(window.location.search)).get('utm_marketing_tactic') || '' }
                            ],
                            context: {
                                pageUri: window.location.href,
                                pageName: document.title
                            }
                        };

                        try {
                            const response = await fetch("https://api.hsforms.com/submissions/v3/integration/submit/3462868/a1b9edd0-f4ef-41e9-9cfd-9ea30175d051", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "Accept": "application/json"
                                },
                                body: JSON.stringify(formData)
                            });

                            const responseData = await response.json();
                            
                            if (response.ok) {
                                // Mantém a lógica original
                                document.getElementById('hubspotFormSegunda').style.display = 'none';
                                document.getElementById('resultadoCalculoSegunda').style.display = 'block';
                                
                                // Adiciona classe para ajustar altura do modal
                                document.getElementById('modalSegundaGrad').classList.add('showing-result');
                                
                                // Aplica os valores calculados (código original)
                                if (typeof valoresCalculadosSegunda !== 'undefined' && valoresCalculadosSegunda.percentual !== undefined) {
                                    // Define o percentual para exibição conforme as regras da Segunda Graduação
                                    let percentualExibicao = valoresCalculadosSegunda.percentual;
                                    if (valoresCalculadosSegunda.percentual === 30) percentualExibicao = 65;
                                    else if (valoresCalculadosSegunda.percentual === 20) percentualExibicao = 60;
                                    else if (valoresCalculadosSegunda.percentual === 10) percentualExibicao = 55;
                                    
                                    document.getElementById('percentualT').textContent = percentualExibicao;
                                    document.getElementById('valorSDescontoT').textContent = Math.ceil(valoresCalculadosSegunda.valorBase).toLocaleString('pt-BR');
                                    document.getElementById('valorCDescontoT').textContent = Math.ceil(valoresCalculadosSegunda.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                                    
                                    // Atualizar valorSDesconto para ser o dobro do valorSaga
                                    const valorSaga = document.getElementById('valorSaga');
                                    const valorSDesconto = document.getElementById('valorSDesconto');
                                    if (valorSaga && valorSDesconto) {
                                        const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
                                        const valorSagaNumero = parseFloat(valorSagaText);
                                        const valorSDescontoNumero = valorSagaNumero * 2;
                                        valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                    }
                                }
                                
                                // Força a exibição dos elementos de resultado (código original)
                                const resultadoCalculeT = document.querySelector('#resultadoCalculoSegunda .resultadoCalculeT');
                                const wrapCalculeT = document.querySelector('#resultadoCalculoSegunda .wrapCalculeT');
                                
                                if (resultadoCalculeT) {
                                    resultadoCalculeT.style.display = 'block';
                                    resultadoCalculeT.classList.add('active');
                                }
                                if (wrapCalculeT) {
                                    wrapCalculeT.style.display = 'block';
                                    wrapCalculeT.classList.add('active');
                                }
                                
                                // Limpa o formulário
                                e.target.reset();
                            } else {
                                console.error("Erro na resposta do HubSpot (Segunda):", response.status, responseData);
                                alert(`Erro ${response.status}: ${responseData.message || 'Erro ao enviar o formulário'}. Tente novamente.`);
                            }
                        } catch (error) {
                            console.error("Erro na requisição (Segunda):", error);
                            alert("Erro de conexão. Tente novamente.");
                        } finally {
                            // Reabilita o botão independente do resultado
                            isSubmittingSegunda = false;
                            submitButton.disabled = false;
                            submitButton.textContent = originalText;
                        }
                    });
                    </script>

                    <div id="hubspotFormSegundaContainer">
                        <!-- Formulário HubSpot será carregado aqui -->
                    </div>
                </div>
                <p class="form-note">Após o envio, você verá o resultado do seu desconto</p>
            </div>
            <!-- ... -->
                
            <!-- Área do resultado do cálculo (oculta inicialmente) -->
            <div class="resultado-calculo-area" id="resultadoCalculoSegunda" style="display: none;">
                <h3>Resultado do seu cálculo</h3>
                <div class="wrapCalculeT">
                    <div class="resultadoCalculeT">
                        <h4>Seu desconto é de <span id="percentualT">00</span>%. Você vai pagar:</h4>
                        <p class="valorSDescontoT">de R$ <span id="valorSDescontoT">1.750</span>,00/mês</p><br>
                        <p class="valorCDescontoT">Por a partir de R$ <span id="valorCDescontoT">800</span><span>,00</span><span class="valorMenorT">/mês*</span>
                        <p class="fixoT">fixo até o final do curso</p>
                    </div>
                </div>
                
                <a href="#" class="btnComprar-modal"><div class="btnComprar">
                    <span>MATRICULE-SE JÁ!</span>
                </div></a>
            </div> <!-- Fim do resultado-calculo-area -->
        </div>
    </div>
</div>
<div id="modalTransferencia" class="custom-modal">
    <div class="modal-content">
        <button class="close-modal" data-modal="modalTransferencia">&times;</button>
        <div class="modal-area" id="areaTransferencia">
            <!-- Área da calculadora (mostrada inicialmente) -->
            <div class="modal-calculator-area" id="modalCalculatorTransf">
                <h3 class="insiraTransf">Insira seu CR e descubra o seu desconto!</h3><br>
            
            <!-- Campos de Unidade/Cidade e Turno -->
            <?php if (strpos($_SERVER['REQUEST_URI'], '-digital') !== false): ?>
                <!-- Para cursos digitais: Cidade e Unidade -->
                <div class="innerUnidadeModalTransf">
                    <h3>Cidade:</h3>
                    <select name="cidadeTransf" id="cidadeTransf" class="unidade">
                        <option value="">Escolha a sua cidade</option>
                        <?php
                        $cidades = [];
                        foreach ($data['investimentos'] as $item) {
                            if (!empty($item['cidade'])) {
                                $cidades[$item['cidade']] = true;
                            }
                        }
                        foreach (array_keys($cidades) as $cidade) {
                            echo '<option value="' . esc_attr($cidade) . '">' . esc_html($cidade) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <br>

                <div class="innerTurnoModalTransf">
                    <h3>Unidade:</h3>
                    <select name="unidadeTransf" id="unidadeTransf" class="unidade">
                        <option value="">Escolha a sua unidade</option>
                        <!-- opções serão preenchidas via JS -->
                    </select>
                </div>
            <?php else: ?>
                <!-- Para cursos presenciais: Unidade e Turno -->
                <div class="innerUnidadeModalTransf">
                    <h3>Unidade:</h3>
                    <select name="unidadeTransf" id="unidadeTransf" class="unidade">
                        <option value="">Escolha a sua unidade</option>
                        <?php
                        $unidades = [];
                        foreach ($data['investimentos'] as $item) {
                            if (!empty($item['unidade'])) {
                                $unidades[$item['unidade']] = true;
                            }
                        }
                        foreach (array_keys($unidades) as $unidade) {
                            echo '<option value="' . esc_attr($unidade) . '">' . esc_html($unidade) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <br>

                <div class="innerTurnoModalTransf">
                    <h3>Turno:</h3>
                    <select name="horarioTransf" id="horarioTransf" class="unidade">
                        <option value="">Escolha o turno em que deseja estudar</option>
                        <!-- opções serão preenchidas via JS -->
                    </select>
                </div>
            <?php endif; ?>
            <br>
            
            <label class="calLabelTransf">Insira aqui o seu <b>C.R.</b>!</label><br>
            <input class="notaTransf" type="number" name="mediaTR" placeholder="0.0" id="mediaTR" max="10" step="0.1" oninput="if(this.value > 10) { alert('O valor máximo permitido é 10'); this.value = 10; }"><br>
            <p class="avisoTransf">Não esqueça, seu C.R. é a média das suas notas ao longo de todo curso.</p>

            <div class="btnCalculeTransf active" id="btnCalculeTransf">CLIQUE AQUI E CALCULE!</div>
            </div> <!-- Fim do modal-calculator-area -->
            
            <!-- Área do formulário HubSpot (oculta inicialmente) -->
            <div class="hubspot-form-area" id="hubspotFormTransf" style="display: none;">
                <h3>Preencha seus dados para continuar</h3>
                <div class="hubspot-form-container">
                    <style>
                        .custom-hubspot-form {
                            font-family: Arial, sans-serif;
                            max-width: 500px;
                            margin: 0 auto;
                        }
                        .custom-hubspot-form .form-row {
                            display: flex;
                            gap: 10px;
                            margin-bottom: 15px;
                        }
                        .custom-hubspot-form .form-group {
                            flex: 1;
                            display: flex;
                            flex-direction: column;
                        }
                        .custom-hubspot-form .form-group.full-width {
                            flex: none;
                            width: 100%;
                        }
                        .custom-hubspot-form label {
                            font-weight: bold;
                            margin-bottom: 5px;
                            color: #333;
                        }
                        .custom-hubspot-form input {
                            padding: 10px;
                            border: 1px solid #ccc;
                            border-radius: 4px;
                            font-size: 14px;
                            box-sizing: border-box;
                        }
                        .custom-hubspot-form button {
                            background-color: #6c757d;
                            color: white;
                            padding: 12px 30px;
                            border: none;
                            border-radius: 4px;
                            font-size: 16px;
                            font-weight: 600;
                            cursor: pointer;
                            transition: background-color 0.3s ease;
                            width: 100%;
                            margin-top: 10px;
                        }
                        .custom-hubspot-form button:hover {
                            background-color: #5a6268;
                        }
                        @media (max-width: 768px) {
                            .custom-hubspot-form .form-row {
                                flex-direction: column;
                                gap: 0;
                            }
                        }
                    </style>

                    <form id="hubspotFormTransfCustom" class="custom-hubspot-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstname-transf">Primeiro Nome*</label>
                                <input type="text" id="firstname-transf" name="firstname" required>
                            </div>
                            <div class="form-group">
                                <label for="lastname-transf">Último Nome*</label>
                                <input type="text" id="lastname-transf" name="lastname" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="email-transf">Email*</label>
                                <input type="email" id="email-transf" name="email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label for="phone-transf">Número de celular*</label>
                                <input type="tel" id="phone-transf" name="phone" required placeholder="(21) 99999-9999">
                                <span class="error-message" id="phone-transf-error" style="color: red; font-size: 12px; display: none;">Formato inválido. Use: (21) 99999-9999</span>
                            </div>
                        </div>
                        
                        <!-- Campos padronizados para todos os formulários -->
                        <input type="hidden" id="offer-id" name="id_da_oferta" value="">
                        <input type="hidden" id="nota-score" name="nota_calculadora_fdi" value="">
                        <input type="hidden" id="graduacao-forma-ingresso-transf" name="forma_de_ingresso" value="Transferência">
                        
                        <button type="submit">Descobrir meu desconto!</button>
                    </form>

                    <script>
                    // Aplicar formatação e validação ao campo telefone - Transferência
                    const phoneInputTransf = document.getElementById('phone-transf');
                    const phoneErrorTransf = document.getElementById('phone-transf-error');

                    phoneInputTransf.addEventListener('input', function(e) {
                        const valorFormatado = formatarTelefone(e.target.value);
                        e.target.value = valorFormatado;
                        
                        // Validar em tempo real
                        const isValid = validarTelefone(e.target.value);
                        if (e.target.value.length > 4) { // Só valida se tiver mais que 4 caracteres
                            if (isValid) {
                                phoneErrorTransf.style.display = 'none';
                                e.target.style.borderColor = '#ccc';
                            } else {
                                phoneErrorTransf.style.display = 'block';
                                e.target.style.borderColor = 'red';
                            }
                        } else {
                            phoneErrorTransf.style.display = 'none';
                            e.target.style.borderColor = '#ccc';
                        }
                    });

                    let isSubmittingTransf = false; // Flag para prevenir envios múltiplos
                    
                    document.getElementById("hubspotFormTransfCustom").addEventListener("submit", async function(e) {
                        e.preventDefault();
                        
                        // Validar telefone antes de enviar
                        const telefoneInput = document.getElementById("phone-transf");
                        if (!validarTelefone(telefoneInput.value)) {
                            document.getElementById("phone-transf-error").style.display = 'block';
                            telefoneInput.style.borderColor = 'red';
                            telefoneInput.focus();
                            return;
                        }
                        
                        // Verifica se já está enviando
                        if (isSubmittingTransf) {
                            return;
                        }
                        
                        isSubmittingTransf = true; // Marca como enviando
                        const submitButton = this.querySelector('button[type="submit"]');
                        const originalText = submitButton.textContent;
                        submitButton.disabled = true;
                        submitButton.textContent = 'Enviando...';

                        const formData = {
                            fields: [
                                { name: "firstname", value: document.getElementById("firstname-transf").value },
                                { name: "lastname", value: document.getElementById("lastname-transf").value },
                                { name: "email", value: document.getElementById("email-transf").value },
                                { name: "mobilephone", value: document.getElementById("phone-transf").value.replace(/\D/g, '') },
                                { name: "id_da_oferta", value: document.getElementById("offer-id").value },
                                { name: "nota_calculadora_fdi", value: document.getElementById("nota-score").value },
                                { name: "forma_de_ingresso", value: document.getElementById("graduacao-forma-ingresso-transf").value },

                                // UTM fields (pega da query string, vazio se não existir) Pedro
                                { name: "utm_source", value: (new URLSearchParams(window.location.search)).get('utm_source') || '' },
                                { name: "utm_medium", value: (new URLSearchParams(window.location.search)).get('utm_medium') || '' },
                                { name: "utm_campaign", value: (new URLSearchParams(window.location.search)).get('utm_campaign') || '' },
                                { name: "utm_content", value: (new URLSearchParams(window.location.search)).get('utm_content') || '' },
                                { name: "utm_term", value: (new URLSearchParams(window.location.search)).get('utm_term') || '' },
                                { name: "utm_id", value: (new URLSearchParams(window.location.search)).get('utm_id') || '' },
                                { name: "utm_source_platform", value: (new URLSearchParams(window.location.search)).get('utm_source_platform') || '' },
                                { name: "utm_campaign_id", value: (new URLSearchParams(window.location.search)).get('utm_campaign_id') || '' },
                                { name: "utm_creative_format", value: (new URLSearchParams(window.location.search)).get('utm_creative_format') || '' },
                                { name: "utm_marketing_tactic", value: (new URLSearchParams(window.location.search)).get('utm_marketing_tactic') || '' }
                            ],
                            context: {
                                pageUri: window.location.href,
                                pageName: document.title
                            }
                        };

                        try {
                            const response = await fetch("https://api.hsforms.com/submissions/v3/integration/submit/3462868/a1b9edd0-f4ef-41e9-9cfd-9ea30175d051", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "Accept": "application/json"
                                },
                                body: JSON.stringify(formData)
                            });

                            const responseData = await response.json();
                            
                            if (response.ok) {
                                // Mantém a lógica original: oculta formulário e mostra resultado
                                document.getElementById('hubspotFormTransf').style.display = 'none';
                                document.getElementById('resultadoCalculoTransf').style.display = 'block';
                                
                                // Adiciona classe para ajustar altura do modal
                                document.getElementById('modalTransferencia').classList.add('showing-result');
                                
                                // Aplica os valores calculados (igual ao código original)
                                if (typeof valoresCalculadosTransf !== 'undefined' && valoresCalculadosTransf.percentual !== undefined) {
                                    // Define o percentual para exibição conforme as regras da Transferência
                                    let percentualExibicao = valoresCalculadosTransf.percentual;
                                    if (valoresCalculadosTransf.percentual === 30) percentualExibicao = 65;
                                    else if (valoresCalculadosTransf.percentual === 20) percentualExibicao = 60;
                                    else if (valoresCalculadosTransf.percentual === 10) percentualExibicao = 55;
                                    
                                    document.getElementById('percentualTR').textContent = percentualExibicao;
                                    document.getElementById('valorSDescontoTR').textContent = Math.ceil(valoresCalculadosTransf.valorBase).toLocaleString('pt-BR');
                                    document.getElementById('valorCDescontoTR').textContent = Math.ceil(valoresCalculadosTransf.valorComDesconto).toLocaleString('pt-BR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
                                    
                                    // Atualizar valorSDesconto para ser o dobro do valorSaga
                                    const valorSaga = document.getElementById('valorSaga');
                                    const valorSDesconto = document.getElementById('valorSDesconto');
                                    if (valorSaga && valorSDesconto) {
                                        const valorSagaText = valorSaga.textContent.replace(/\./g, '').replace(',', '.');
                                        const valorSagaNumero = parseFloat(valorSagaText);
                                        const valorSDescontoNumero = valorSagaNumero * 2;
                                        valorSDesconto.textContent = valorSDescontoNumero.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                    }
                                }
                                
                                // Força a exibição dos elementos de resultado (mantém lógica original)
                                const resultadoCalculeTransf = document.querySelector('#resultadoCalculoTransf .resultadoCalculeT');
                                const wrapCalculeTransf = document.querySelector('#resultadoCalculoTransf .wrapCalculeT');
                                
                                if (resultadoCalculeTransf) {
                                    resultadoCalculeTransf.style.display = 'block';
                                    resultadoCalculeTransf.classList.add('active');
                                }
                                if (wrapCalculeTransf) {
                                    wrapCalculeTransf.style.display = 'block';
                                    wrapCalculeTransf.classList.add('active');
                                }
                                
                                // Limpa o formulário
                                e.target.reset();
                            } else {
                                console.error("Erro na resposta do HubSpot (Transferência):", response.status, responseData);
                                alert(`Erro ${response.status}: ${responseData.message || 'Erro ao enviar o formulário'}. Tente novamente.`);
                            }
                        } catch (error) {
                            console.error("Erro na requisição (Transferência):", error);
                            alert("Erro de conexão. Tente novamente.");
                        } finally {
                            // Reabilita o botão independente do resultado
                            isSubmittingTransf = false;
                            submitButton.disabled = false;
                            submitButton.textContent = originalText;
                        }
                    });
                    </script>
                    
                    <div id="hubspotFormTransfContainer">
                        <!-- Formulário HubSpot será carregado aqui -->
                    </div>
                </div>
                <p class="form-note">Após o envio, você verá o valor da mensalidade</p>
            </div>
            
            <!-- Área do resultado do cálculo (oculta inicialmente) -->
            <div class="resultado-calculo-area" id="resultadoCalculoTransf" style="display: none;">
                <h3>Resultado do seu cálculo</h3>
                <div class="wrapCalculeT">
                    <div class="resultadoCalculeT">
                        <h4>Seu desconto é de <span id="percentualTR">00</span>%. Você vai pagar:</h4>
                        <p class="valorSDescontoTR">de R$ <span id="valorSDescontoTR">1.750</span>,00/mês</p><br>
                        <p class="valorCDescontoTR">Por a partir de R$ <span id="valorCDescontoTR">800</span><span>,00</span><span class="valorMenorT">/mês*</span>
                        <p class="fixoT">fixo até o final do curso</p>
                    </div>
                </div>
                
                <a href="#" class="btnComprar-modal"><div class="btnComprar">
                    <span>MATRICULE-SE JÁ!</span>
                </div></a>
            </div> <!-- Fim do resultado-calculo-area -->
        </div>
    </div>
</div>