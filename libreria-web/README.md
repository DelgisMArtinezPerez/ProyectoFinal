# Librería Online — Proyecto Final de Programación Web

Portal web en PHP + PDO + MySQL que permite consultar el catálogo de libros
y autores de la base de datos `dblibreria`, además de un formulario de
contacto que guarda los mensajes en la tabla `contacto`.

## Tecnologías

- PHP 8 (PDO para todas las conexiones y consultas)
- MySQL / MariaDB
- Bootstrap 5 (vía CDN)
- HTML, CSS y JavaScript propios

## Estructura del proyecto

```
libreria-web/
├── .devcontainer/
│   ├── devcontainer.json     # Configuración de GitHub Codespaces
│   └── setup.sh              # Instala MySQL e importa la BD al crear el Codespace
├── assets/
│   ├── css/style.css
│   └── js/script.js
├── config/
│   └── database.php          # Conexión PDO
├── includes/
│   ├── header.php
│   └── footer.php
├── sql/
│   ├── dblibreria.sql            # BD original + tabla "contacto" (importar este)
│   └── dblibreria_original.sql   # BD tal como fue entregada, sin modificar
├── index.php
├── libros.php
├── autores.php
├── contacto.php
├── iniciar.sh                 # Levanta MySQL + servidor PHP cada vez que reabres el Codespace
└── README.md
```

> **Nota sobre el enunciado:** el punto 8 del proyecto pide que la tabla
> `contacto` tenga los campos `(id, fecha, correo, correo, nombre, asunto,
> comentario)`. El campo `correo` aparece dos veces, lo cual es claramente
> un error de tipeo en el documento. Se implementó la tabla con los campos
> `id, fecha, nombre, correo, asunto, comentario`, que cubre la intención
> original del ejercicio.

---

## 🚀 Cómo ponerlo a andar en GitHub Codespaces (paso a paso)

### 1. Crea el repositorio en GitHub

1. Entra a [github.com](https://github.com) → **New repository**.
2. Nómbralo, por ejemplo, `libreria-online`.
3. Márcalo como **Public** (así puedes compartir el enlace del código fuente).
4. Créalo **vacío** (sin README, sin .gitignore).

### 2. Sube estos archivos al repositorio

La forma más rápida es usar la interfaz web de GitHub:

1. Dentro del repo recién creado, haz clic en **"uploading an existing file"**
   (o **Add file → Upload files**).
2. Arrastra **todos** los archivos y carpetas de este proyecto
   (`index.php`, `libros.php`, `autores.php`, `contacto.php`, las carpetas
   `config/`, `includes/`, `assets/`, `sql/`, `.devcontainer/`, etc.).
3. Haz clic en **Commit changes**.

*(Alternativa por terminal si ya tienes Git instalado localmente):*

```bash
git init
git add .
git commit -m "Proyecto final: portal de librería con PHP, PDO y MySQL"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/libreria-online.git
git push -u origin main
```

### 3. Abre el proyecto en Codespaces

1. En la página del repositorio, haz clic en el botón verde **`<> Code`**.
2. Pestaña **Codespaces** → **Create codespace on main**.
3. Espera unos minutos: el `devcontainer.json` instalará PHP 8 automáticamente
   y `setup.sh` instalará MariaDB e importará la base de datos `dblibreria`
   (incluida la tabla `contacto`).

### 4. Levanta el sitio

Cuando el Codespace termine de configurarse, abre una terminal (ya viene
abierta por defecto) y ejecuta:

```bash
bash iniciar.sh
```

Esto inicia MariaDB y levanta el servidor de PHP en el puerto **8080**.

> Cada vez que **reabras** el Codespace (después de haberlo pausado), vuelve
> a correr `bash iniciar.sh`, porque los servicios no quedan activos
> automáticamente entre sesiones.

### 5. Haz público el puerto 8080

1. Ve a la pestaña **PORTS** (junto a la Terminal, en la parte inferior de
   VS Code / Codespaces).
2. Ubica el puerto **8080**, clic derecho → **Port Visibility → Public**.
3. Copia esa URL (algo como
   `https://tu-codespace-nombre-8080.app.github.dev`). **Esa es la URL de tu
   servidor web** para el primer entregable.

### 6. Entregables de la tarea

1. **Enlace al servidor donde publicaste tu proyecto web** → la URL pública
   del puerto 8080 de tu Codespace (paso 5).
2. **Enlace al código fuente (GitHub)** → la URL de tu repositorio, por
   ejemplo `https://github.com/TU_USUARIO/libreria-online`.

> ⚠️ Un Codespace se detiene automáticamente tras un periodo de inactividad.
> Antes de entregar, verifica que el codespace esté **corriendo** y que el
> enlace del paso 5 cargue correctamente. Si tu profesor necesita revisarlo
> varios días después, tendrás que reabrir el Codespace y volver a correr
> `bash iniciar.sh` para que la URL vuelva a responder.

---

## 🖥️ Cómo correrlo en tu máquina local (opcional)

Si prefieres XAMPP/WAMP/Laragon en lugar de Codespaces:

1. Copia la carpeta `libreria-web` a tu carpeta `htdocs` (o equivalente).
2. Importa `sql/dblibreria.sql` en phpMyAdmin o por consola:
   ```bash
   mysql -u root -p < sql/dblibreria.sql
   ```
3. Ajusta `config/database.php` si tu usuario/contraseña de MySQL son
   distintos a `root` / (vacío).
4. Abre `http://localhost/libreria-web/` en tu navegador.

---

## Funcionalidades cubiertas del proyecto

- ✅ Importación de la base de datos "Librería" (`sql/dblibreria.sql`)
- ✅ Portal completamente en español
- ✅ Plantilla Bootstrap 5
- ✅ Página con listado de todos los libros disponibles (`libros.php`)
- ✅ Página con listado de todos los autores (`autores.php`)
- ✅ Página con formulario de contacto (`contacto.php`)
- ✅ Tabla `contacto` creada en la base de datos
- ✅ Los datos del formulario se guardan en la tabla `contacto`
- ✅ Todas las conexiones y consultas usan **PDO**
- ✅ CSS y JavaScript propios aplicados
- ✅ Uso de `foreach`, `count()`, sentencias preparadas de PDO
