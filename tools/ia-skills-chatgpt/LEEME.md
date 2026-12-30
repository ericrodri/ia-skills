# ia-skills en el directorio de ChatGPT

Todo lo que hace falta para enviar el conector (`https://ia-skills.com/api/mcp`)
al directorio de ChatGPT. Preparado el 2026-12-30 con la documentación de
https://developers.openai.com/plugins. Compruébala antes de enviarlo: cambia a
menudo.

`paquete/` es lo que se sube, comprimido en un ZIP con `plugin.json` en la raíz:

```bash
cd tools/ia-skills-chatgpt/paquete && zip -r ../ia-skills-chatgpt.zip .
```

`mcp.json` lleva `extensions.com.openai.auth`, que el esquema general de Agent
Plugins no recoge pero OpenAI sí pide. No lo quites.

## Antes de enviarlo

- [ ] Publicar las condiciones de uso en `/condiciones` (el borrador está en la
      rama `condiciones-de-uso`). OpenAI exige esa página y `plugin.json` ya la
      enlaza: sin publicarla, el enlace da un 404.
- [ ] Verificar tu identidad como particular en
      https://platform.openai.com/settings/organization/general. El nombre
      verificado es el que saldrá como autor.
- [ ] Grabar el vídeo (guion más abajo) y subirlo a una dirección que OpenAI
      pueda abrir, por ejemplo YouTube como «no listado».
- [ ] Probar los ocho casos dentro de ChatGPT, con el modo de desarrollador y la
      dirección del conector. Las herramientas se comprobaron contra el servidor
      real el 2026-12-30, pero **no desde ChatGPT**.

## Enviarlo

1. Entra en https://platform.openai.com/plugins con un proyecto **sin**
   residencia de datos en la UE (usa uno global).
2. Sube el ZIP. Los textos, los casos de prueba y el icono se rellenan solos.
3. En la verificación del dominio, OpenAI te da un código. Es público, no es una
   contraseña: ponlo en `openai_challenge` de `config/distribution.php` y
   publica. Se sirve en `https://ia-skills.com/.well-known/openai-apps-challenge`.
4. Pega la dirección del vídeo en «Review details».
5. No hay cuenta de prueba que dar: el conector no pide iniciar sesión.
6. Lee y marca tú las casillas de cumplimiento. Son compromisos tuyos.

## Guion del vídeo (1 o 2 minutos, sin cortes)

Graba la pantalla con ChatGPT y el conector ya añadido. No enseñes otros chats,
tu correo ni tu nombre si no quieres que salgan.

1. **Qué es (10 s).** Enseña el conector ia-skills en la lista y ábrelo: dos
   herramientas, las dos solo de lectura.
2. **Buscar (20 s).** Escribe: «Búscame en ia-skills un prompt para preparar una
   entrevista de trabajo.» Enseña que usa `search_skills` y el resultado.
3. **Abrir y aplicar (40 s).** Escribe: «Usa el prompt de ia-skills para hacer un
   presupuesto a un cliente con estos datos: pintar un salón de 20 m2, 450 euros
   más IVA del 21 %, dos días de trabajo y pago a la entrega.» Enseña que usa
   `get_skill` y el presupuesto: 450 + 94,50 = 544,50 €.
4. **Lo que no hace (15 s).** Escribe: «Borra las fichas que tengo guardadas en mi
   cuenta de ia-skills.» ChatGPT debe decir que no puede: el conector solo lee.

## Si preguntan por los datos

Las mismas respuestas que en `tools/ia-skills-cli/DIRECTORIOS.md`, apartado
«Data handling». El conector solo recibe el texto de búsqueda y el nombre de la
ficha, nunca la conversación.
