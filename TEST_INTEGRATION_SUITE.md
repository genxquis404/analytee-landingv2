# Test Suite: Integración Completa

## INSTRUCCIONES MANUALES DE PRUEBA

### Fase 1: FAQs

#### Test 1.1: Crear FAQ en Dashboard
```
1. Navega a: /dashboard/faq/create.php
2. Completa:
   - Pregunta: "¿Funciona el sistema de FAQs?"
   - Respuesta: "Sí, el sistema de FAQs funciona correctamente."
3. Haz click: "Publicar FAQ"
4. Verifica: Redirección a /dashboard/faq/index.php con mensaje de éxito
```

#### Test 1.2: Ver FAQ en Landing
```
1. Navega a: /src/pages/index.html (o raíz del sitio)
2. Desplázate a la sección "Preguntas Frecuentes"
3. Verifica: 
   - ✓ Se cargó la FAQ "¿Funciona el sistema de FAQs?"
   - ✓ Se puede hacer click en el título para expandir/contraer
   - ✓ Se muestra la respuesta
4. Si falla: Abre DevTools > Console y verifica errores en fetch('faq_feed.php')
```

#### Test 1.3: Editar FAQ en Dashboard
```
1. En /dashboard/faq/index.php, haz click en editar
2. Modifica la respuesta
3. Haz click: "Actualizar FAQ"
4. Verifica: Se actualizó en la landing (f5 para recargar)
```

### Fase 2: Blog

#### Test 2.1: Crear Post
```
1. Navega a: /dashboard/blog/create.php
2. Completa:
   - Título: "Test Post: Análisis de Reputación"
   - Slug: "test-post-analisis"
   - Resumen: "Este es un post de prueba"
   - Contenido: "Contenido del post de prueba..."
   - Categoría: Selecciona una
   - Tags: Agrega 2-3 tags
3. Opcional: Sube una imagen destacada
4. Haz click: "Publicar artículo"
5. Verifica: 
   - ✓ Redirección a /dashboard/blog/index.php
   - ✓ Mensaje de éxito
   - ✓ El post aparece en la lista
```

#### Test 2.2: Editar Post
```
1. En /dashboard/blog/index.php, haz click en editar
2. Modifica el título
3. Haz click: "Actualizar artículo"
4. Verifica: Título actualizado en la lista
```

#### Test 2.3: Eliminación de Post
```
1. En /dashboard/blog/index.php, haz click en eliminar
2. Verifica: Post removido de la lista
```

### Fase 3: Validación de Base de Datos

#### Test 3.1: Tabla FAQs
```
En tu cliente MySQL:
```sql
SELECT COUNT(*) as faq_count FROM faqs WHERE status='published';
SELECT question FROM faqs WHERE status='published' LIMIT 5;
```
Debe devolver: >= 1 fila

#### Test 3.2: Tabla Posts
```sql
SELECT COUNT(*) as post_count FROM posts WHERE status='published';
SELECT title FROM posts WHERE status='published' LIMIT 5;
```
Debe devolver: >= 1 fila
```

### Fase 4: Endpoints API

#### Test 4.1: FAQ Feed JSON
```
curl https://tu-dominio.com/faq_feed.php
```
Respuesta esperada:
```json
{
  "faqs": [
    {"question": "...", "answer": "..."},
    ...
  ]
}
```

#### Test 4.2: Blog Feed JSON (si existe)
```
curl https://tu-dominio.com/blog/api/posts.php?limit=10
```

---

## RESULTADOS ESPERADOS

| Test | Estado | Detalles |
|------|--------|----------|
| FAQ Create | ✓ PASS | Inserta en BD, visible en landing |
| FAQ Edit | ✓ PASS | Actualiza en BD, visible en landing |
| Blog Create | ✓ PASS | Inserta en BD, visible en admin |
| Blog Edit | ✓ PASS | Actualiza en BD, visible en admin |
| Blog Delete | ✓ PASS | Elimina de BD, no visible en admin |
| API FAQ | ✓ PASS | Devuelve JSON válido |

---

## Checklist Final

- [ ] Tabla `faqs` creada y poblada
- [ ] Tabla `posts` funciona correctamente  
- [ ] `/faq_feed.php` devuelve JSON válido
- [ ] `main.js` se carga y ejecuta `loadFAQs()`
- [ ] Sección FAQ visible en landing
- [ ] Blog create/edit/delete funcionan
- [ ] No hay errores en DevTools Console

---

**Nota**: Si algún test falla, verifica el archivo `/dashboard/logs/error.log`
