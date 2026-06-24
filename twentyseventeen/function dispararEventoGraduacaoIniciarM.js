function dispararEventoGraduacaoIniciarMatricula({ forma_ingresso, modalidade, cidade, unidade }) {
  dataLayer.push({
    event: "graduacao_iniciar_matricula",
    forma_ingresso,
    modalidade,
    cidade,
    unidade
  });
}

// Exemplo de uso:
dispararEventoGraduacaoIniciarMatricula({
  forma_ingresso: "vestibular", // ou "enem", "2_graduacao", "transferencia"
  modalidade: "ead",            // ou "presencial"
  cidade: "Rio de Janeiro",
  unidade: "Bangu"
});

dataLayer.push({
event: "graduacao_enviar_dados"
});