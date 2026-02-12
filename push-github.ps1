# Script para fazer push do projeto para GitHub
$projectPath = "c:\xampp\htdocs\estoque"
Set-Location $projectPath

Write-Host "Configurando git local..."
git config user.name "wladimir-o"
git config user.email "wladimiros@hotmail.com"

Write-Host "Verificando branches..."
$branches = git branch -a
Write-Host $branches

Write-Host "Criando branch Estoque-Atual..."
$checkoutResult = git checkout -b Estoque-Atual 2>&1
Write-Host $checkoutResult

Write-Host "Adicionando todos os arquivos..."
$addResult = git add . 2>&1
Write-Host $addResult

Write-Host "Verificando status..."
$status = git status 2>&1
Write-Host $status

Write-Host "Fazendo push para GitHub..."
$pushResult = git push -u origin Estoque-Atual 2>&1
Write-Host $pushResult

Write-Host "Push concluído!"
Write-Host "Verificando branches remotas..."
$remoteBranches = git branch -r 2>&1
Write-Host $remoteBranches
