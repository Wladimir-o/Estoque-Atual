@echo off
REM Script para fazer push do projeto Estoque para GitHub
REM Usuario: wladimir-o
REM Email: wladimiros@hotmail.com
REM Branch: Estoque-Atual

cd /d c:\xampp\htdocs\estoque

echo.
echo ===== CONFIGURANDO GIT =====
git config user.name "wladimir-o"
git config user.email "wladimiros@hotmail.com"

echo.
echo ===== VERIFICANDO STATUS =====
git status

echo.
echo ===== CRIANDO BRANCH ESTOQUE-ATUAL =====
git checkout -b Estoque-Atual 2>nul || git checkout Estoque-Atual

echo.
echo ===== ADICIONANDO ARQUIVOS =====
git add .

echo.
echo ===== FAZENDO COMMIT =====
git commit -m "Estoque-Atual - Sincronizacao do projeto" 2>nul || echo "Nao ha alteracoes para commit"

echo.
echo ===== FAZENDO PUSH PARA GITHUB =====
git push -u origin Estoque-Atual

echo.
echo ===== VERIFICANDO BRANCHES REMOTAS =====
git branch -r

echo.
echo ===== CONCLUIDO =====
echo Push concluido com sucesso!
timeout /t 10
