# Docker SGA - Sistema de Gerenciamento Acadêmico

![Docker](https://img.shields.io/badge/docker-%230db7ed.svg?style=for-the-badge&logo=docker&logoColor=white)
![MySQL](https://img.shields.io/badge/mysql-%2300f.svg?style=for-the-badge&logo=mysql&logoColor=white)
![MVC](https://img.shields.io/badge/Architecture-MVC-green?style=for-the-badge)

Este projeto consiste em um **Sistema de Gerenciamento Acadêmico (SGA)** rodando dentro de contêineres Docker. A aplicação segue o padrão de arquitetura **MVC (Model-View-Controller)** para garantir a organização e escalabilidade do código.

> **Nota de Privacidade:** Todos os dados presentes no banco de dados e utilizados neste sistema são **fictícios**, gerados exclusivamente para fins de simulação e desenvolvimento.
> Praticamente, todos os dados pessoais foram obtidos através da plataforma [4Devs](https://www.4devs.com.br/).

---

## 🚀 Funcionalidades Principais

* **Gestão Acadêmica Completa:** Controle de alunos, professores e turmas.
* **Integração com API de Clima:** Utiliza a [Open Meteo](https://open-meteo.com/) para exibir informações meteorológicas em tempo real.
* **Gráficos de Desempenho:** Implementação de API de gráficos personalizada para monitorar a quantidade de provas aplicadas por professores em determinados períodos.
* **Ambiente Dockerizado:** Execução com Docker Compose, incluindo configuração para GitHub Codespaces.

---

## 🛠️ Configuração e Instalação

### Pré-requisitos
* Para executar em um Codespace: Docker disponível no ambiente padrão do Codespaces.
* Para executar localmente: [Docker Desktop](https://www.docker.com/products/docker-desktop/) com Docker Compose.

### Executando no GitHub Codespaces

A configuração em `.devcontainer/devcontainer.json` automatiza a inicialização:

* Ao criar um Codespace, `postCreateCommand` constrói as imagens e inicia os serviços.
* Toda vez que o Codespace é iniciado ou reaberto, `postStartCommand` garante que os serviços do Docker Compose estejam em execução.

Assim, não é necessário iniciar os contêineres manualmente após abrir o Codespace. A aplicação fica disponível pela porta encaminhada **8080**; se o navegador não abrir automaticamente, acesse a aba **Portas** e clique em **Abrir no navegador**.

Se precisar iniciar ou reconstruir os serviços manualmente, execute na raiz do repositório:

```bash
docker compose up -d --build
```

Localmente, acesse `http://localhost:8080`.

**Persistência ao recriar o Codespace:** os dados do MySQL ficam em um volume Docker vinculado àquele ambiente. Reabrir o mesmo Codespace mantém o volume; apagar o Codespace e criar outro pode apagar esse volume e os dados salvos nele. Nesse caso, o MySQL inicializa um banco novo e carrega automaticamente os dados de teste de `src/sql/init.sql`. Para manter dados importantes entre ambientes, faça backup do banco antes de apagar o Codespace e copie o arquivo para fora dele.

#### Fazer backup antes de apagar o Codespace

1. No terminal do Codespace, na pasta raiz do projeto, crie um dump do banco:

   ```bash
   docker compose exec -T mysql sh -c 'exec mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" --single-transaction --routines --triggers --add-drop-database --databases gerenciamento_academico_completo' > backup-sga.sql
   ```

2. Confira se o arquivo foi criado e não está vazio:

   ```bash
   test -s backup-sga.sql && ls -lh backup-sga.sql
   ```

3. **Copie o arquivo para o seu computador antes de apagar o Codespace.** Em um terminal local com o [GitHub CLI](https://cli.github.com/) instalado e autenticado (`gh auth login`), descubra o nome do Codespace e copie o dump:

   ```bash
   gh codespace list
   gh codespace cp -c NOME_DO_CODESPACE remote:/workspaces/Docker-SGA---Sistema-de-Gerenciamento-Academico/backup-sga.sql ./backup-sga.sql
   ```

   Substitua `NOME_DO_CODESPACE` pelo nome exibido por `gh codespace list`. Guarde o arquivo em um local seguro. O dump contém os dados do banco: não o envie para um repositório público nem o inclua em um commit.

#### Restaurar o backup em um Codespace

1. Crie o novo Codespace e aguarde a inicialização dos serviços.
2. No terminal local, copie o arquivo de backup para o novo Codespace:

   ```bash
   gh codespace cp -c NOME_DO_NOVO_CODESPACE ./backup-sga.sql remote:/workspaces/Docker-SGA---Sistema-de-Gerenciamento-Academico/backup-sga.sql
   ```

3. No terminal do novo Codespace, na pasta raiz do projeto, confira se o MySQL está saudável:

   ```bash
   docker compose ps
   ```

   Aguarde o serviço `mysql` aparecer como `healthy`. Então restaure o dump:

   ```bash
   docker compose exec -T mysql sh -c 'exec mysql -uroot -p"$MYSQL_ROOT_PASSWORD"' < backup-sga.sql
   ```

   **Atenção:** o dump foi criado com `--add-drop-database`; restaurá-lo substitui completamente o banco `gerenciamento_academico_completo` atual pelo conteúdo do backup. Confira o nome do Codespace e do arquivo antes de executar.

Para acompanhar a inicialização:

```bash
docker compose logs -f
```

Para encerrar os serviços:

```bash
docker compose down
```

Para remover também o volume persistente do banco de dados (isso apaga os dados armazenados):

```bash
docker compose down -v
```

### Executando localmente

No diretório do projeto:

```bash
docker compose up -d --build
```

Acesse `http://localhost:8080`.

---

## 🗄️ Credenciais do Banco de Dados

O aplicativo conecta ao MySQL pelo nome do serviço `mysql`, usando estas configurações:

| Campo | Valor |
| :--- | :--- |
| **Host** | `mysql` |
| **Database** | `gerenciamento_academico_completo` |
| **Usuário** | `root` |
| **Senha** | `rootpassword` |

Para conectar ao banco a partir do Codespace ou da máquina local com um cliente SQL, use:

| Campo | Valor |
| :--- | :--- |
| **Host** | `localhost` |
| **Porta** | `3316` |
| **Database** | `gerenciamento_academico_completo` |
| **Usuário** | `root` |
| **Senha** | `rootpassword` |

---

## 🔑 Acesso para Testes

As credenciais abaixo já estão configuradas para desenvolvimento e teste:

### 🛡️ Administrador (ADM)
* **Login:** `admin`
* **Senha:** `admin123`

O acesso de administrador é verificado diretamente pela aplicação. Professor e Aluno, por sua vez, são cadastrados no banco pela carga inicial do arquivo `src/sql/init.sql`.

### 👨‍🏫 Professor
* **Login:** `lucas@gmail.com`
* **Senha:** `1234`

### 🎓 Aluno
* **Login:** `marilia@gmail.com`
* **Senha:** `3456`

A carga inicial também cria a turma de testes, a disciplina de Matemática e a matrícula do aluno. Ela é executada automaticamente somente quando o MySQL inicializa um volume vazio. Se já tinha iniciado o projeto antes dessas credenciais serem adicionadas, aplique a carga inicial no banco em execução:

```bash
docker compose exec -T mysql mysql -uroot -prootpassword < src/sql/init.sql
```

Esse comando preserva o volume existente; não é necessário apagar o banco para cadastrar as contas.
---
## 🚀 Algumas fotos do sistema operando
<br><br>

![1](https://github.com/user-attachments/assets/92ccc52c-5da6-49c8-bbe4-e5a5e9467b91)
**foto 1:** Home page
<hr><br><br>

![2](https://github.com/user-attachments/assets/4465f89f-453f-4109-8b70-9f9b37d48e86)
**foto 2:** Página exclusiva do Administrador
<hr><br><br>

![3](https://github.com/user-attachments/assets/d77602db-7d5e-433c-a72e-1d3a690d74ed)
**foto 3:** Formulário para cadastrar turma (Página Administrador)
<hr><br><br>

![4](https://github.com/user-attachments/assets/9646826e-3fec-4b59-9fcd-797f35e79125)
**foto 4:** Página exclusiva do professor
<hr><br><br>

![5](https://github.com/user-attachments/assets/c3c259e4-38f4-4de7-8697-bd1b60376a6a)
**foto 5:** Página exclusiva do aluno (Sistema Algebrando)
<hr><br><br>

![6](https://github.com/user-attachments/assets/d6461b17-295e-44e8-968d-72321da4cc34)
**foto 6:** Página exclusiva do aluno - Sistema Algebrando (Progressão Aritmética)
<hr><br><br>

![7](https://github.com/user-attachments/assets/91c94517-84bb-4aaf-bbe5-351583e77480)
**foto 7:** Página exclusiva do aluno (Sistema Algebrando) após treinar Progressão Aritmética
<hr><br><br>

![8](https://github.com/user-attachments/assets/c1849e51-677d-4845-bbb2-51682841a3bb)
**foto 8:** Página exclusiva do aluno (Sistema Dinâmico)
<hr><br><br>

![9](https://github.com/user-attachments/assets/2e16513a-5967-4b67-9ef9-47ee43c49e16)
**foto 9:** Página exclusiva do aluno (Sistema Dinâmico) - Progressão Aritmética
<hr><br><br>

![10](https://github.com/user-attachments/assets/de8d24d1-0e79-49e5-b6a8-446f3d29cf4a)
**foto 10:** Página exclusiva do aluno (Sistema Dinâmico) - Progressão Aritmética - Exercício Dinâmico
<hr><br><br>

**Autor:** Sander Gustavo Piva
   
