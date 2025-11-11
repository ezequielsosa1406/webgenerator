#!/bin/bash

RUTA="$1"
mkdir -p "$RUTA/css/user" "$RUTA/css/admin" "$RUTA/img/avatars" "$RUTA/img/buttons" "$RUTA/img/products" "$RUTA/img/pets" "$RUTA/js/validations" "$RUTA/js/effects" "$RUTA/tpl" "$RUTA/php"

# Crear archivos vacíos
touch "$RUTA/css/user/estilo.css" "$RUTA/css/admin/estilo.css" "$RUTA/js/validations/login.js" "$RUTA/js/validations/register.js" "$RUTA/js/effects/panel.js"
touch "$RUTA/tpl/main.tpl" "$RUTA/tpl/login.tpl" "$RUTA/tpl/register.tpl" "$RUTA/tpl/panel.tpl" "$RUTA/tpl/profile.tpl" "$RUTA/tpl/crud.tpl"
touch "$RUTA/php/create.php" "$RUTA/php/read.php" "$RUTA/php/update.php" "$RUTA/php/delete.php" "$RUTA/php/dbconect.php"

echo "fin"
