# Cambios: Blog Preview & Publish Buttons

## Archivos Modificados

### 1. dashboard/blog/create.php
- Agregado botón "Preview" entre "Guardar borrador" y "Publicar artículo"
- Botón Preview: name="submit" value="preview"
- Estilo: border-secondary, icono eye

### 2. dashboard/blog/edit.php
- Agregado botón "Preview" entre "Guardar Borrador" y "Actualizar"
- Cambio de name="action" a name="submit" (consistencia con create.php)
- Cambio de value="save_draft" a value="draft" (consistencia)
- Botón Preview: name="submit" value="preview"
- Estilo: bg-blue-100, text-blue-700

### 3. dashboard/blog/store.php
- Agregado manejo para action === 'preview'
- Si preview: guarda datos en $_SESSION['preview_data'] y redirige a preview.php
- NO escribe en BD durante preview
- Lógica publish/draft permanece igual

### 4. dashboard/blog/update.php
- Agregado manejo para action === 'preview'
- Si preview: guarda datos en $_SESSION['preview_data'] (incluye post_id) y redirige a preview.php
- NO modifica BD durante preview
- Lógica publish/draft permanece igual

## Archivos Creados

### 5. dashboard/blog/preview.php
- Nueva página de previsualización
- Recibe datos de $_SESSION['preview_data']
- Renderiza: título, descripción, contenido, categoría, tags
- NO modifica BD
- Botones:
  - "Volver a Editar" → regresa al formulario
  - "Publicar Ahora" → envía formulario con submit=publish
- Limpia session al completar

## Flujos

### Create → Preview
1. Usuario llena formulario
2. Haz click "Preview"
3. POST a store.php con submit=preview
4. store.php guarda datos en session
5. Redirige a preview.php
6. preview.php renderiza sin guardar BD
7. Usuario ve botón "Publicar Ahora"
8. Al hacer click, envía form con submit=publish
9. POST a store.php con submit=publish
10. store.php guarda en BD (status=published)

### Edit → Preview
1. Usuario edita formulario existente
2. Haz click "Preview"
3. POST a update.php con submit=preview
4. update.php guarda datos en session (incluye post_id)
5. Redirige a preview.php
6. preview.php renderiza sin modificar BD
7. Usuario ve botón "Publicar Ahora"
8. Al hacer click, envía form con submit=publish
9. POST a update.php con submit=publish
10. update.php actualiza en BD (status=published)

## Valores de submit

- draft: Guardar como borrador
- preview: Abrir vista previa (sin guardar)
- publish: Publicar/Actualizar con status=published

## Notas Técnicas

- form HTML en preview.php es hidden y se envía via JS
- $_SESSION['preview_data'] se limpia al salir de preview.php
- Validaciones de title/content se hacen en store.php/update.php antes de preview
- Categoría y tags se cargan desde BD en preview.php
