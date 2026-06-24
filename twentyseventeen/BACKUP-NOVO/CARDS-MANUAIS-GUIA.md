# 📋 CARDS MANUAIS ESTÁTICOS - GUIA COMPLETO

## 🎨 Visão Geral
Sistema para adicionar cards manuais na front-page com a cor roxa (#7D378D), seguindo a mesma estética dos cards da API mas com total controle sobre o conteúdo.

## 🎯 Características
- **Cor tema**: Roxa (#7D378D)
- **Estética**: Idêntica aos cards da API
- **Controle**: Total sobre conteúdo estático
- **Flexibilidade**: Fácil adição/remoção/edição

## 📁 Localização do Código
**Arquivo**: `wp-content/themes/twentyseventeen/front-page.php`
**Seção**: "CARDS MANUAIS ESTÁTICOS" (linha ~380)

## ⚙️ Como Adicionar um Novo Card

### 1. Estrutura Básica
```php
array(
    'nome' => 'Nome do Curso',                    // Título do card
    'tipo' => 'GRADUAÇÃO',                        // Tipo do curso
    'modalidade' => 'Presencial',                 // Modalidade de ensino
    'preco' => '650.00',                          // Mensalidade (sem R$)
    'semestres' => 8,                             // Duração em semestres
    'unidade' => 'Campus Bangu',                  // Onde é oferecido
    'url' => 'https://link-inscricao.com',        // Link de destino
    'ativo' => true                               // true = mostra, false = oculta
),
```

### 2. Exemplo Prático
```php
// Adicionar ao array $cards_manuais
array(
    'nome' => 'Medicina Veterinária Especializada',
    'tipo' => 'PÓS-GRADUAÇÃO', 
    'modalidade' => 'Presencial',
    'preco' => '890.00',
    'semestres' => 4,
    'unidade' => 'Campus Bonsucesso',
    'url' => 'https://inscricao.unisuam.edu.br/veterinaria',
    'ativo' => true
),
```

## 🎛️ Configurações Disponíveis

### **nome** (obrigatório)
- Título que aparece no card
- Aceita caracteres especiais e acentos
- Exemplo: `'Inteligência Artificial'`

### **tipo** (obrigatório) 
- Selo superior do card
- Valores comuns: `'GRADUAÇÃO'`, `'PÓS-GRADUAÇÃO'`, `'CURSO LIVRE'`
- Aparece na cor roxa

### **modalidade** (obrigatório)
- Define se é presencial ou EAD
- Valores: `'Presencial'` ou `'Digital (EaD)'`
- Afeta a exibição da unidade

### **preco** (obrigatório)
- Valor da mensalidade sem o "R$" 
- Use ponto para decimais: `'299.90'`
- Sistema calcula automaticamente o "valor integral" (dobrado)

### **semestres** (obrigatório)
- Duração do curso em semestres
- Número inteiro: `6`, `8`, `10`
- Aparece como "X semestres"

### **unidade** (opcional)
- Local onde o curso é oferecido
- Só aparece se modalidade for "Presencial"
- Exemplo: `'Campus Campo Grande'`

### **url** (obrigatório)
- Link para onde o usuário será direcionado
- Abre em nova aba (`target="_blank"`)
- Use URLs completas: `'https://exemplo.com'`

### **ativo** (obrigatório)
- `true` = card aparece na página
- `false` = card fica oculto
- Útil para desabilitar temporariamente

## 🎨 Personalização Visual

### Cores Automáticas
- **Fundo**: Roxa (#7D378D)
- **Textos**: Roxa (#7D378D) 
- **Botão**: Fundo roxo com hover mais escuro
- **Selo**: "MANUAL" no canto superior direito

### Classes CSS Disponíveis
```css
.bgPurple        /* Fundo roxo */
.colorPurple     /* Texto roxo */
.innerPurple     /* Borda roxa */
.btnPurple       /* Botão roxo */
.card-manual     /* Identificação de card manual */
```

## 📱 Responsividade
- Cards se adaptam automaticamente a diferentes telas
- Layout idêntico aos cards da API
- Selo "MANUAL" se ajusta em dispositivos móveis

## 🔧 Manutenção

### Para Adicionar um Card:
1. Abra `front-page.php`
2. Localize `$cards_manuais = array(`
3. Adicione novo array antes do `);`
4. Salve o arquivo

### Para Desabilitar um Card:
- Mude `'ativo' => true` para `'ativo' => false`

### Para Remover um Card:
- Delete o array completo do card

## 🚀 Exemplos Prontos

### Card EAD
```php
array(
    'nome' => 'Marketing Digital Avançado',
    'tipo' => 'ESPECIALIZAÇÃO',
    'modalidade' => 'Digital (EaD)', 
    'preco' => '199.00',
    'semestres' => 3,
    'unidade' => '', // Não precisa para EAD
    'url' => 'https://matricula.exemplo.com/marketing',
    'ativo' => true
),
```

### Card Presencial
```php
array(
    'nome' => 'Odontologia Estética',
    'tipo' => 'GRADUAÇÃO',
    'modalidade' => 'Presencial',
    'preco' => '1200.00', 
    'semestres' => 10,
    'unidade' => 'Campus Bangu (Shopping)',
    'url' => 'https://vestibular.exemplo.com/odonto',
    'ativo' => true
),
```

### Card Temporariamente Desabilitado
```php
array(
    'nome' => 'Curso em Manutenção',
    'tipo' => 'CURSO LIVRE',
    'modalidade' => 'Presencial',
    'preco' => '500.00',
    'semestres' => 2,
    'unidade' => 'Campus Centro',
    'url' => '#',
    'ativo' => false // Card oculto
),
```

## ⚠️ Importantes

1. **Não remova** as vírgulas entre os arrays
2. **Mantenha** a estrutura dos arrays intacta
3. **Use aspas simples** para strings PHP
4. **Teste sempre** após fazer alterações
5. **Faça backup** antes de modificações grandes

## 🎯 Integração

Os cards manuais:
- ✅ Aparecem **após** os cards da API
- ✅ Seguem os **mesmos filtros** da página
- ✅ Respondem ao **mesmo JavaScript**
- ✅ Mantêm a **mesma estética**
- ✅ São **SEO-friendly**

---

**Sistema totalmente funcional e pronto para uso!** 🚀