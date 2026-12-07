# Docker SGA - Sistema de Gerenciamento Acadêmico

![Docker](https://img.shields.io/badge/docker-%230db7ed.svg?style=for-the-badge&logo=docker&logoColor=white)
![MySQL](https://img.shields.io/badge/mysql-%2300f.svg?style=for-the-badge&logo=mysql&logoColor=white)
![MVC](https://img.shields.io/badge/Architecture-MVC-green?style=for-the-badge)

Este projeto consiste em um **Sistema de Gerenciamento Acadêmico (SGA)** completamente refatorado, rodando dentro de contêineres Docker. A aplicação segue o padrão de arquitetura **MVC (Model-View-Controller)** para garantir a organização e escalabilidade do código.

> **Nota de Privacidade:** Todos os dados presentes no banco de dados e utilizados neste sistema são **fictícios**, gerados exclusivamente para fins de simulação e desenvolvimento.
> Praticamente, todos os dados pessoais foram obtidos através da plataforma [4Devs](https://www.4devs.com.br/).

---

## 🚀 Funcionalidades Principais

* **Gestão Acadêmica Completa:** Controle de alunos, professores e turmas.
* **Integração com API de Clima:** Utiliza a [Open Meteo](https://open-meteo.com/) para exibir informações meteorológicas em tempo real.
* **Gráficos de Desempenho:** Implementação de API de gráficos personalizada para monitorar a quantidade de provas aplicadas por professores em determinados períodos.
* **Ambiente Dockerizado:** Fácil configuração e execução em qualquer máquina via Docker Compose.

---

## 🛠️ Configuração e Instalação

### Pré-requisitos
* [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado e configurado.

### Comandos no terminal
#### Acessando diretório
cd docker-sga
#### Iniciando os serviços
docker-compose up -d

---

## 🗄️ Credenciais do Banco de Dados

Configurações para acesso via Docker Desktop ou cliente SQL:

| Campo | Valor |
| :--- | :--- |
| **Host** | `mysql` |
| **Database** | `gerenciamento_academico_completo` |
| **Usuário** | `root` |
| **Senha** | `rootpassword` |

---

## 🔑 Acesso para Testes

A seguir, sugestão de credenciais para o sistema. 
Caso ao rodar o docker essas credenciais não estejam pré-configuradas, crie as suas próprias para explorar as permissões de cada nível:

### 🛡️ Administrador (ADM)
* **Login:** `admin`
* **Senha:** `admin123`

### 👨‍🏫 Professor
* **Login:** `lucas@gmail.com`
* **Senha:** `1234`

### 🎓 Aluno
* **Login:** `marilia@gmail.com`
* **Senha:** `3456`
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
   
