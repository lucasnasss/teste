# BioTech Clube - Tema WordPress

Tema WordPress profissional para grupos de pesquisa escolar, focado em ciência, biologia e tecnologia.

## 📋 Descrição

O **BioTech Clube** é um tema WordPress completo desenvolvido especificamente para grupos de pesquisa escolares que desejam apresentar seus projetos, eventos e publicações de maneira profissional e moderna.

### Características Principais

- ✅ **Custom Post Types** para Projetos, Eventos, Publicações e Integrantes
- ✅ **Taxonomias Personalizadas** para categorização de conteúdo
- ✅ **Totalmente Responsivo** (Desktop, Tablet, Mobile)
- ✅ **Painel de Configurações** via Customizer do WordPress
- ✅ **SEO Friendly** com estrutura semântica HTML5
- ✅ **Acessibilidade** seguindo boas práticas WCAG
- ✅ **Performance Otimizada** sem dependências desnecessárias
- ✅ **Segurança** com sanitização e validação de dados

## 📁 Estrutura do Tema

```
biotech-clube/
├── style.css                 # Stylesheet principal + metadados do tema
├── functions.php             # Funções principais e includes
├── index.php                 # Template principal
├── front-page.php            # Página inicial personalizada
├── page.php                  # Template de páginas
├── single.php                # Template de posts individuais
├── archive.php               # Template de arquivos
├── search.php                # Template de busca
├── 404.php                   # Página de erro 404
├── header.php                # Cabeçalho
├── footer.php                # Rodapé
│
├── inc/                      # Arquivos de configuração
│   ├── setup.php             # Configurações do tema
│   ├── enqueue.php           # Scripts e styles
│   ├── custom-post-types.php # CPTs (Projetos, Eventos, etc.)
│   ├── taxonomies.php        # Taxonomias personalizadas
│   ├── customizer.php        # Opções do Customizer
│   ├── template-functions.php# Funções auxiliares
│   └── security.php          # Funções de segurança
│
├── template-parts/           # Partes de template reutilizáveis
│   ├── cards/
│   │   ├── card-projeto.php
│   │   └── card-publicacao.php
│   ├── content/
│   └── components/
│
└── assets/                   # Recursos estáticos
    ├── css/
    │   └── main.css          # CSS principal
    ├── js/
    │   └── main.js           # JavaScript principal
    ├── images/
    └── icons/
```

## 🚀 Instalação

### Método 1: Via Painel Administrativo

1. No painel do WordPress, vá em **Aparência > Temas**
2. Clique em **Adicionar Novo** > **Enviar Tema**
3. Selecione o arquivo ZIP do tema `biotech-clube.zip`
4. Clique em **Instalar Agora**
5. Após a instalação, clique em **Ativar**

### Método 2: Via FTP/SFTP

1. Extraia o arquivo ZIP do tema
2. Envie a pasta `biotech-clube` para `/wp-content/themes/`
3. No painel do WordPress, vá em **Aparência > Temas**
4. Encontre o tema "BioTech Clube" e clique em **Ativar**

## ⚙️ Configuração Inicial

### 1. Configurar Página Inicial

1. Vá em **Configurações > Leitura**
2. Em "Sua página inicial exibe", selecione **Uma página estática**
3. Em "Página da frente", selecione a página **Início** (crie se necessário)
4. Clique em **Salvar alterações**

### 2. Criar Menus

1. Vá em **Aparência > Menus**
2. Crie um novo menu chamado "Menu Principal"
3. Adicione as páginas: Início, Sobre, Projetos, Eventos, Publicações, Contato
4. Em "Configurações do menu", marque a localização **Menu Principal**
5. Salve o menu

### 3. Personalizar Informações

1. Vá em **Aparência > Personalizar**
2. Configure as seguintes seções:
   - **Identidade do Site**: Logo, título e descrição
   - **Informações do Clube**: Nome, descrição curta, texto sobre
   - **Contato e Redes Sociais**: E-mail, telefone, endereço, redes sociais
   - **Estatísticas**: Números de projetos, alunos, eventos, áreas
   - **Rodapé**: Texto de copyright e descrição

### 4. Configurar Imagem do Hero (Opcional)

No Customizer, você pode adicionar uma imagem para a seção hero da página inicial.

## 📝 Como Usar

### Criar Projetos

1. No painel, vá em **Projetos > Adicionar Novo**
2. Preencha:
   - Título do projeto
   - Conteúdo/descrição completa
   - Imagem destacada
   - Categoria do projeto
   - Ano do projeto
   - Status (Planejamento, Em andamento, Concluído)
3. Publique o projeto

### Criar Eventos

1. No painel, vá em **Eventos > Adicionar Novo**
2. Preencha:
   - Título do evento
   - Data e local
   - Conteúdo/descrição
   - Imagem destacada
   - Tipo de evento
3. Publique o evento

### Criar Publicações

1. No painel, vá em **Publicações > Adicionar Novo**
2. Preencha:
   - Título da publicação
   - Conteúdo completo
   - Imagem destacada
   - Categoria da publicação
3. Publique a publicação

### Cadastrar Integrantes

1. No painel, vá em **Integrantes > Adicionar Novo**
2. Preencha:
   - Nome do integrante
   - Foto (imagem destacada)
   - Função/cargo
   - Breve descrição
3. Publique o integrante

## 🎨 Personalização

### Cores do Tema

As cores podem ser alteradas editando as variáveis CSS no arquivo `style.css`:

```css
:root {
    --color-primary: #00897B;      /* Verde principal */
    --color-secondary: #1976D2;    /* Azul secundário */
    --color-accent: #FFCA28;       /* Amarelo destaque */
}
```

### Adicionar Campos Personalizados

Para adicionar campos personalizados aos CPTs, utilize plugins como:
- Advanced Custom Fields (ACF)
- Meta Box
- Pods

## 🔒 Segurança

O tema implementa:
- Sanitização de todos os inputs
- Escape de todos os outputs
- Validação de nonces
- Headers de segurança HTTP
- Remoção de versão do WordPress

## ♿ Acessibilidade

- HTML semântico
- Links de skip para navegação por teclado
- Atributos ARIA quando necessário
- Contraste de cores adequado
- Foco visível em elementos interativos
- Suporte a leitores de tela

## 📱 Responsividade

O tema é totalmente responsivo e testado em:
- Desktop (1920px+)
- Laptop (1366px - 1920px)
- Tablet (768px - 1024px)
- Mobile (320px - 767px)

## 🧩 Compatibilidade

- **WordPress**: 6.0 ou superior
- **PHP**: 8.0 ou superior
- **Navegadores**: Chrome, Firefox, Safari, Edge (últimas versões)

## 📄 Licença

GNU General Public License v2 ou posterior

## 👥 Créditos

Desenvolvido para o BioTech Clube - Grupo de Pesquisa Escolar

## 🆘 Suporte

Para dúvidas ou problemas:
1. Verifique a documentação acima
2. Consulte o fórum de suporte do WordPress
3. Entre em contato com a equipe de desenvolvimento

---

**Versão**: 1.0.0  
**Última atualização**: 2024
