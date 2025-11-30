---
name: PromptMasterFix
description: Reparar sistema de guardado de prompts largos ORM+CX
invokable: true
---

Acciones necesarias:

- Revisar la vista del formulario del Prompt Maestro.
- Asegurar que el <textarea> no tenga restricciones maxlength.
- Evitar funciones que destruyan contenido: strip_tags, substr, htmlspecialchars innecesarios.
- Revisar el script save_prompt.php.
- Guardar el texto completo sin recortes.

No modifiques estilos visuales.
