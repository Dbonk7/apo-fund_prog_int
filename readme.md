# 📄 Seu Currículo Profissional

Um **Gerador de Currículo** simples, elegante e totalmente funcional com opção de download e impressão em PDF.


## 🛠️ Como gerar meu Currículo?

Para ter seu próprio gerador de currículos rodando localmente, siga as etapas a seguir.

### Pré-requisitos Essenciais

Você precisará de um ambiente de servidor web que suporte PHP como o XAMPP.

1.  **PHP:** Certifique-se de que o PHP está instalado e ativo.
2.  **Composer:** O gerenciador de dependências do PHP é fundamental para instalar a biblioteca de geração de PDF.

### 🚀 Guia de Instalação

1.  **Obtenha o Código:** Clone o repositório ou descompacte os arquivos na pasta raiz do seu servidor web (ex: `htdocs`).
2.  **Instale a Dependência Principal:** Navegue até o diretório do projeto via terminal e execute o Composer. Ele fará o download e configurará o **mPDF** automaticamente:

    ```bash
    composer install
    ```
    *(**Observação:** A dependência `mPDF` é crucial para a geração do PDF e está listada no `composer.json` do projeto.)*

3.  **Acesse o Formulário:** Abra seu navegador e acesse a URL do projeto, apontando para a página principal:

    ```
    http://localhost/seu-projeto/pagina_principal.php
    ```

### Como Gerar Seu Currículo (Passo a Passo)

1.  **Preencha com Foco:** Insira suas informações pessoais, acadêmicas e profissionais. Use os botões de adição (`+`) para incluir quantos itens forem necessários nas seções dinâmicas.
2.  **Clique e Gere:** Pressione o botão **"Gerar Currículo"**. O sistema processará seus dados via `processamento.php`.
3.  **Finalize:** Você será redirecionado para a página `final_entrega.php`, onde poderá **visualizar** o resultado e utilizar os botões para **Baixar PDF** ou **Imprimir** seu novo currículo.