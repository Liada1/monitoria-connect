# 📚 MonitoriaConnect

Sistema de gestão de horários para monitorias escolares, permitindo que monitores cadastrem suas aulas e alunos consultem a disponibilidade em tempo real.

## 🚀 Tecnologias Utilizadas

* **PHP 8+** (Vanilla PHP - Sem frameworks para demonstrar domínio da linguagem)
* **MySQL** (Banco de dados relacional)
* **PDO** (PHP Data Objects para segurança e prevenção de SQL Injection)
* **Bootstrap 5** (Interface responsiva)

## 🎯 O Problema Resolvido

Muitas escolas ainda organizam horários de reforço em papéis ou planilhas do Excel descentralizadas. O **MonitoriaConnect** centraliza essas informações, evitando conflitos de sala e garantindo que os alunos saibam exatamente onde encontrar ajuda.

## 🛠️ Como rodar o projeto

1.  **Clone o repositório:**
    ```bash
    git clone [https://github.com/SEU-USUARIO/monitoriaconnect.git](https://github.com/SEU-USUARIO/monitoriaconnect.git)
    ```
2.  **Configure o Banco de Dados:**
    * Crie um banco chamado `monitoria_db` no MySQL.
    * Importe o arquivo `sql/database.sql`.
3.  **Configure a Conexão:**
    * Edite o arquivo `config/db.php` com suas credenciais do MySQL.
4.  **Execute:**
    * Inicie seu servidor local (Apache/XAMPP ou PHP Built-in Server):
    ```bash
    php -S localhost:8000
    ```
5.  **Acesse:** `http://localhost:8000`
    * **Login de teste:** carlos@escola.com
    * **Senha:** 123456

---
Desenvolvido para fins educacionais e de portfólio.