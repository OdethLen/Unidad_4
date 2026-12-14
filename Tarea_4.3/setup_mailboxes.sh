#!/usr/bin/env bash
set -euo pipefail

# Script de creación de buzones de correo para redcorp.local
DOMAIN="redcorp.local"
DEFAULT_PASS="CorreoPass123!"
USERS=("usuario1" "usuario2")

if [[ "${EUID}" -ne 0 ]]; then
  echo "Ejecuta este script como root o con sudo: sudo bash $0"
  exit 1
fi

for user in "${USERS[@]}"; do
  if id "$user" &>/dev/null; then
    echo "El usuario '$user' ya existe. Verificando Maildir..."
  else
    useradd -m -s /bin/bash "$user"
    echo "${user}:${DEFAULT_PASS}" | chpasswd
    echo "Usuario '$user@${DOMAIN}' creado con contraseña inicial '${DEFAULT_PASS}'."
  fi

  MAILDIR_PATH="/home/${user}/Maildir"
  mkdir -p "${MAILDIR_PATH}/cur" "${MAILDIR_PATH}/new" "${MAILDIR_PATH}/tmp"
  chown -R "${user}:${user}" "${MAILDIR_PATH}"
  chmod -R 700 "${MAILDIR_PATH}"
  echo "Buzón Maildir listo en: ${MAILDIR_PATH}"
done

echo "Proceso completado."