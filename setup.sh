#!/bin/bash

# Evitar fallos silenciosos
set -e

echo "=========================================================="
echo "      Iniciando Configuración de EspoCRM para RRHH        "
echo "=========================================================="

# 1. Detectar si usar Docker o Podman
if command -v docker &> /dev/null; then
    CMD="docker"
    echo "[+] Detectado: Docker"
elif command -v podman &> /dev/null; then
    CMD="podman"
    echo "[+] Detectado: Podman"
    # Configurar socket de podman para docker-compose en modo rootless si es necesario
    if [ -S "/run/user/$(id -u)/podman/podman.sock" ]; then
        export DOCKER_HOST="unix:///run/user/$(id -u)/podman/podman.sock"
    fi
else
    echo "[!] Error: No se encontró Docker ni Podman. Por favor instala uno antes de continuar."
    exit 1
fi

# 2. Limpiar instalaciones anteriores
echo "[+] Limpiando contenedores y volúmenes anteriores..."
$CMD compose down -v --remove-orphans || true

# 3. Levantar los contenedores de EspoCRM y la base de datos
echo "[+] Iniciando contenedores en segundo plano..."
$CMD compose up -d

# 4. Esperar a que la instalación inicial de EspoCRM finalice
echo "[+] Esperando a que EspoCRM complete su instalación (esto puede tomar 30-45 segundos)..."
TIMEOUT=60
ELAPSED=0
SUCCESS=false

while [ $ELAPSED -lt $TIMEOUT ]; do
    if $CMD logs espocrm 2>&1 | grep -q "Installation completed successfully"; then
        SUCCESS=true
        break
    fi
    sleep 3
    ELAPSED=$((ELAPSED + 3))
    echo "    Esperando... ($ELAPSED segundos)"
done

if [ "$SUCCESS" = false ]; then
    echo "[!] Advertencia: El instalador automático tardó más de lo esperado en reportar éxito."
    echo "[!] Intentaremos continuar de todas formas..."
else
    echo "[+] ¡Instalación base completada con éxito!"
fi

# 5. Copiar los archivos personalizados (Job de datos de prueba de RRHH) al contenedor
echo "[+] Copiando la configuración del Job de Reclutamiento/RRHH al contenedor..."
$CMD exec espocrm mkdir -p /var/www/html/custom/Espo/Custom/Resources/metadata/app
$CMD exec espocrm mkdir -p /var/www/html/custom/Espo/Custom/Jobs

$CMD cp custom/Espo/Custom/Resources/metadata/app/scheduledJobs.json espocrm:/var/www/html/custom/Espo/Custom/Resources/metadata/app/scheduledJobs.json
$CMD cp custom/Espo/Custom/Jobs/GenerateDemoData.php espocrm:/var/www/html/custom/Espo/Custom/Jobs/GenerateDemoData.php

# 6. Corregir permisos dentro del contenedor
echo "[+] Configurando permisos de archivos en el contenedor..."
$CMD exec espocrm chown -R www-data:www-data /var/www/html/custom

# 7. Reconstruir la caché de EspoCRM para reconocer la nueva clase
echo "[+] Reconstruyendo la caché de EspoCRM..."
$CMD exec espocrm php rebuild.php

# 8. Ejecutar el Job de generación de datos
echo "[+] Poblando base de datos con información de prueba de RRHH..."
$CMD exec espocrm bin/command run-job GenerateDemoData

echo "=========================================================="
echo "          ¡Listo! EspoCRM levantado con éxito.            "
echo "=========================================================="
echo " Puedes ingresar desde tu navegador a:"
echo "    --> http://localhost:8088"
echo ""
echo " Credenciales por defecto para iniciar sesión:"
echo "    - Usuario: admin"
echo "    - Contraseña: password"
echo ""
echo " El sistema ya está en español y con los datos de RRHH"
echo " en el calendario y módulos (Cuentas, Contactos, etc.)."
echo "=========================================================="
