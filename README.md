# 📒 Projecte PHP + MySQL — Agenda de Contactes
## Curs Confecció i Publicació de Pàgines Web 2026
### Manu Plaza per a CIFO Barcelona La Violeta

<img width="1896" height="603" alt="image" src="https://github.com/user-attachments/assets/e1fdd59f-6a88-44a0-b9f1-cbfc2c7f85da" />


## 🎯 Descripció

Aplicació web desenvolupada en PHP i MySQL que permet gestionar una agenda de contactes.

Inclou funcionalitats completes de tipus CRUD:

```text
✔ Crear contactos  
✔ Listar contactos  
✔ Ver detalle  
✔ Editar  
✔ Eliminar  
```

A més, incorpora:

* sistema de login
* control de sessions
* pujada d'imatges (avatar)
* estructura organitzada per carpetes

---

## 🧠 Objectiu del projecte

Aquest projecte té un enfocament formatiu:

```text
aprendre a construir una aplicació web real des de zero
```

Treballant conceptes com:

* connexió a base de dades (PDO)
* consultes SQL
* formularis
* arquitectura bàsica
* separació de responsabilitats

---

## 🗂️ Estructura del projecte

```text
/acciones        → lògica (insert, update, delete)
/config          → configuració (BD, constants)
/includes        → elements reutilizables (auth, header, footer)
/views           → vistes (HTML + PHP)
/uploads         → imatges pujades per l'usuari
/css, /js        → estilss i scripts
```

---

## ⚙️ Instal·lació

### 1. Clonar el repositori

```bash
git clone <URL_DEL_REPO>
```

---

### 2. Configurar entorn

* Instal·lar XAMPP (o semblant)
* Copiar el projecte a:

```text
htdocs/
```

---

### 3. Crear base de dades

Pots fer-ho de dos formes:

### Opció A — Manual

Crear una base de dades anomenada:

```text
curso_php
```

Crear taules necessàries (veure arxiu `setup.php` o documentació)

---

### Opció B — Automàtica

Accedir al navegador a:

```text
/config/setup.php
```

👉 crea automàticament:

* base de dades
* taules
* usuari administrador

---

## 🔐 Accés

Usuari per defecte:

```text
email: admin@test.com
password: 1234
```

---

## 🔄 Fluxe de l'aplicació

```text
Login → Listado → Ver → Editar / Eliminar → Crear
```

---

## 🧩 Conceptes treballats

* CRUD complet
* SQL (SELECT, INSERT, UPDATE, DELETE)
* PHP + PDO
* sessions
* pujada d'arxius
* rutes i estructura de projecte

---

## ⚠️ Notes importants

* `setup.php` és un arxiu temporal (pot eliminar-se després de fer-lo servir)
* Les imatges es guarden a `/uploads`
* Quan actualitzem un contacte, s'esborra l'avatar anterior

---

## 🧠 Enfocament pedagògic

Aquest projecte està pensat per a:

```text
entendre com funciona una aplicació web real
```

No utilitza frameworks, però aplica els seus principis:

* separació de responsabilitats
* reutilització de codi
* control del fluxe

---

# 🧭 Mapa visual del fluxe de l'aplicació

## 🔄 Fluxe principal

```text
[ LOGIN ]
    ↓
procesar_login.php
    ↓
[ LISTAR CONTACTOS ]
    ↓
 ┌───────────────┬───────────────┬───────────────┐
 │               │               │               │
 ↓               ↓               ↓               ↓
VER           EDITAR         ELIMINAR        NUEVO
 │               │               │               │
 ↓               ↓               ↓               ↓
ver.php     editar.php     eliminar.php     index.php
 │               │                               │
 │               ↓                               ↓
 │         actualizar.php                  procesar.php
 │               ↓                               ↓
 └───────────────→───────────────→───────────────┘
                     ↓
                 listar.php
```

---

## 🧠 Qué esdevé a cada pas

### 🔐 Login

* Usuari introdueix credencials
* Es valida a base de dades
* Es crea sesió

---

### 📋 Llistat

* Consulta la base de dades (`SELECT`)
* Es mostren tots els contactes
* Punt central de navegació

---

### 👁️ Ver

* Rep un `id` per URL
* Consulta un únic registre
* Mostra detall

---

### ✏️ Editar / Actualitzar

* Formulari pre-omplert
* Modificació de dades (`UPDATE`)
* Posibilitat de canviar avatar

---

### ➕ Crear

* Formulari buit
* Inserció en base de dades (`INSERT`)
* Pujada d'imatge

---

### ❌ Eliminar

* Esborra registre (`DELETE`)
* Esborra també l'arxiu d'imatge

---

## 🗂️ Com encaixa l'estructura

```text
/config
    → connexió BD, constants (BASE_URL)

/includes
    → auth.php (control accés)
    → header.php / footer.php (reutilització)

/views
    → listar.php, ver.php, editar.php

/actions
    → procesar.php (crear)
    → actualizar.php (editar)
    → eliminar.php (esborrar)

/uploads
    → imatges d'usuaris
```

---

## 🔗 Relació entre carpetes

```text
views → mostren dades  
actions → modifiquen dades  
config → prepara l'entorn  
includes → reutilitza i controla l'accés 
```

---

## 🧠 Idea clau

```text
L'aplicació no és un conjunt d'arxius independents…
és un fluxe on cada part té una responsabilitat
```

---




