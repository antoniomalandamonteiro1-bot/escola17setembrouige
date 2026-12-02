# Colégio 17 de Setembro — Plataforma de Estudo & Tutor IA (V2)

## Como executar no XAMPP (Windows)

1. Extrai a pasta `Escola17Setembro-V2` para `C:\xampp\htdocs\Escola17Setembro-V2`.
2. (Opcional) Copia os teus ficheiros originais `style.css`, `theme.css` e a pasta `img/` para `public/assets/`.
3. Inicia **Apache** e **MySQL** no Painel de Controlo do XAMPP.
4. Abre `http://localhost/phpmyadmin`, cria a base de dados `escola17_db` (`utf8mb4_unicode_ci`) e importa:
   - `database/schema.sql`
   - `database/seeds.sql`
5. Confirma as credenciais no ficheiro `.env` na raiz do projeto.
6. Acede no navegador a: `http://localhost/Escola17Setembro-V2/public/`

### Contas de Teste Pré-Configuradas (Palavra-passe: `123456`)
- **Aluno:** `aluno@colegio17.ao`
- **Professor:** `professor@colegio17.ao`
- **Administrador:** `admin@colegio17.ao`
