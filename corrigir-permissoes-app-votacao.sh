#!/bin/bash
# Script: corrigir-permissoes-public.sh
# Função: Garante que lucasdev e www-data tenham acesso total à pasta public de relatórios

# Caminho da pasta pública do Laravel (onde os PDFs são salvos)
PASTA="/home/lucasdev/projetos/app-votacao/storage/app/public"
GRUPO="projetos"

echo "🔧 Iniciando correção de permissões em: $PASTA"

# 1. Garantir que o grupo 'projetos' exista
if ! getent group $GRUPO > /dev/null; then
    echo "📦 Criando grupo $GRUPO ..."
    sudo groupadd $GRUPO
else
    echo "✅ Grupo $GRUPO já existe."
fi

# 2. Adicionar usuários ao grupo (caso ainda não estejam)
echo "👥 Adicionando lucasdev e www-data ao grupo $GRUPO ..."
sudo usermod -aG $GRUPO lucasdev
sudo usermod -aG $GRUPO www-data

# 3. Alterar dono e grupo da pasta e conteúdo
echo "🔄 Corrigindo dono e grupo da pasta..."
sudo chown -R lucasdev:$GRUPO "$PASTA"

# 4. Aplicar permissões com SGID para herança de grupo
echo "🔐 Aplicando permissões SGID aos diretórios..."
sudo find "$PASTA" -type d -exec chmod 2775 {} \;
echo "📄 Aplicando permissões aos arquivos..."
sudo find "$PASTA" -type f -exec chmod 664 {} \;

# 5. Garantir que ACL esteja disponível
if ! command -v setfacl &> /dev/null; then
    echo "🚧 Instalando ACL..."
    sudo apt update && sudo apt install acl -y
else
    echo "✅ ACL já instalado."
fi
# Corrigir máscara para não limitar as permissões
sudo setfacl -R -m mask::rwx "$PASTA"

# 6. Aplicar ACLs padrão para novas criações
echo "📐 Aplicando ACLs padrão para herança futura..."
sudo setfacl -R -m u:lucasdev:rwx "$PASTA"
sudo setfacl -R -m u:www-data:rwx "$PASTA"
sudo setfacl -R -m g:$GRUPO:rwx "$PASTA"
sudo setfacl -R -d -m u:lucasdev:rwx "$PASTA"
sudo setfacl -R -d -m u:www-data:rwx "$PASTA"
sudo setfacl -R -d -m g:$GRUPO:rwx "$PASTA"
sudo setfacl -R -d -m o::rx "$PASTA"

echo "✅ Permissões aplicadas com sucesso em $PASTA"
echo "ℹ️ Novos arquivos e diretórios herdarão as permissões corretas automaticamente."
