#!/bin/bash
# Ejecuta este script cada vez que reabras el Codespace
# Uso:  bash iniciar.sh

echo "Iniciando MariaDB..."
sudo service mariadb start

echo "Iniciando servidor PHP en el puerto 8080..."
php -S 0.0.0.0:8080
