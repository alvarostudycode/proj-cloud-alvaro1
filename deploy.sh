#!/usr/bin/env bash

set -euo pipefail

cd "$(dirname "$0")"

versao="${1:?Indica a versão esperada, por exemplo v2.1}"

etapa="atualizar o código"
trap 'echo "ERRO: falha ao $etapa" >&2' ERR

echo "A atualizar o código..."
git pull --ff-only

etapa="validar o Compose"
echo "A validar o Compose..."
docker compose config -q

etapa="construir e iniciar os serviços"
echo "A construir e iniciar os serviços..."
docker compose up -d --build --wait --wait-timeout 120

etapa="verificar a versão da aplicação"
echo "A verificar a versão..."
pagina=$(curl -fsS --max-time 15 https://app.thedomain34050.me/)
grep -Fq -- "$versao" <<< "$pagina"

etapa="testar o portal"
echo "A testar o portal..."
curl -fsS --max-time 15 https://portal.thedomain34050.me/ -o /dev/null

echo "--------------------------------"
echo "Publicação concluída com sucesso!"
echo "Versão: $versao"
echo "Cinema App: OK"
echo "Portal: OK"
echo "--------------------------------"
