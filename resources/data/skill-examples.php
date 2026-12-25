<?php

/**
 * Resultados reales de los prompts (App\Support\SkillExamples), hechos en
 * Gemini y Claude el 25-12-2026.
 *
 * Reglas:
 * - El resultado sale de pegar el prompt de la ficha, rellenado, sin retocarlo
 *   después. Si algo no salió como se pedía, se dice en `note`.
 * - Las personas son inventadas con IA: nunca fotos de gente real.
 * - Imágenes en public/ejemplos: {key}-antes.webp, {key}-despues.webp (4:3) y
 *   {key}-mini.webp (cuadrada, para las tarjetas).
 *
 * kind: compare = antes y después; merge = dos fotos y el resultado;
 *       pair = una foto y el resultado, uno al lado del otro; single = solo el
 *       resultado. Sin kind, la ficha solo lleva texto.
 * made: de dónde sale la imagen, si no vale la frase de siempre.
 * text: respuesta escrita, en resources/data/examples/{key}.md. Se copia tal
 *       cual: lo que se quita se marca con […]. `input` cuenta los datos que
 *       dimos y `note`, lo que hay que saber antes de fiarse.
 */
return [
    'como-pedirle-a-chatgpt-que-mejore-la-calidad-de-una-imagen-y-la-amplie-a-alta-resolucion' => [
        'key' => 'mejorar-calidad',
        'kind' => 'compare',
        'label' => 'Mejorar la calidad de una foto',
        'before' => 'Foto borrosa y pixelada de una mujer amasando pan en su cocina',
        'after' => 'La misma foto nítida: se distinguen las gafas, los tarros del estante y la masa',
        'note' => 'La foto de partida es muy mala a propósito. Lo que no se veía, como el estampado de la camiseta o los tarros, lo ha imaginado la IA.',
    ],
    'prompt-para-que-gemini-no-cambie-la-cara-al-editar-una-foto' => [
        'key' => 'cambiar-fondo',
        'kind' => 'compare',
        'label' => 'Cambiar el fondo sin cambiar la cara',
        'before' => 'Autorretrato de un hombre con camiseta verde en una calle con coches aparcados',
        'after' => 'El mismo hombre, con la misma cara y la misma postura, en una playa al atardecer',
        'note' => 'La cara se mantiene. La luz de la cara, en cambio, sigue siendo la de un día nublado: si quieres que encaje con el atardecer, pídelo en otro mensaje.',
    ],
    'prompt-para-quitar-personas-u-objetos-de-una-foto-con-chatgpt-o-gemini' => [
        'key' => 'quitar-personas',
        'kind' => 'compare',
        'label' => 'Quitar a la gente del fondo',
        'before' => 'Pareja en la plaza de un pueblo con tres turistas y una papelera alrededor',
        'after' => 'La misma pareja en la plaza vacía, sin turistas ni papelera',
        'note' => 'Lo que tapaban los turistas es inventado: la puerta entera y la maceta de la derecha son una suposición de la IA.',
    ],
    'prompt-para-unir-a-dos-personas-en-una-foto-con-ia' => [
        'key' => 'unir-personas',
        'kind' => 'merge',
        'label' => 'Unir a dos personas en una foto',
        'inputs' => ['Un hombre con camiseta verde en la calle', 'Una mujer con jersey granate en el sofá de su salón'],
        'after' => 'El hombre y la mujer juntos en un parque, él con el brazo sobre los hombros de ella',
        'note' => 'Salió a la primera con dos fotos de frente, nítidas y con una luz parecida. Con fotos pequeñas o de perfil cuesta más.',
    ],
    'prompt-para-restaurar-fotos-antiguas-o-danadas-con-chatgpt-o-gemini' => [
        'key' => 'restaurar-foto',
        'kind' => 'compare',
        'label' => 'Restaurar una foto antigua',
        'before' => 'Foto antigua amarillenta de un matrimonio en un banco, con arañazos, un pliegue y dos esquinas rotas',
        'after' => 'La misma foto en blanco y negro, limpia y sin arañazos ni pliegues',
        'note' => 'La foto antigua y sus daños están hechos para la prueba. Las esquinas rotas las ha completado la IA por su cuenta.',
    ],
    'prompt-para-hacer-dibujos-para-colorear-con-ia-y-listos-para-a4' => [
        'key' => 'dibujo-colorear',
        'kind' => 'single',
        'label' => 'Un dibujo para colorear',
        'after' => 'Dibujo para colorear de un dinosaurio con gorra que juega con una pelota en la playa',
        'size' => [832, 1176],
        'note' => 'Pedimos «sin marco» y lo puso igualmente. Se arregla escribiendo después: «Quita el marco y no cambies nada más».',
    ],

    // Fichas más visitadas (25-12-2026).
    'prompt-para-vectorizar-un-logo-o-dibujo-con-ia-limpiar-la-imagen-y-pasarla-a-vector' => [
        'key' => 'vectorizar-logo',
        'kind' => 'pair',
        'label' => 'Limpiar un logo para vectorizarlo',
        'inputs' => ['Foto de un logo dibujado con rotulador en un papel arrugado: una espiga dentro de un sol y las palabras Horno Alba'],
        'after' => 'El mismo logo recto y limpio sobre fondo blanco, en azul marino y naranja',
        'size' => [800, 800],
        'made' => 'El paso 1 de este prompt, hecho en Gemini y sin retoques. La panadería es inventada.',
        'note' => 'Todavía no es un vector: es una imagen limpia, lista para el paso 2. Pedimos trazos uniformes y mantuvo el doble trazo del dibujo.',
    ],
    'prompt-para-crear-una-pagina-web-con-ia-que-no-parezca-de-ia' => [
        'key' => 'pagina-web',
        'kind' => 'single',
        'label' => 'La web de un carpintero',
        'after' => 'Página web de un taller de carpintería: título «Mándame una foto del hueco» y el dibujo a lápiz del hueco de una escalera con sus medidas',
        'made' => 'Lo primero que se ve de la página que escribió Claude con este prompt, sin retoques. El taller es inventado.',
        'note' => 'Lo subrayado en rojo son datos que no le dimos: dejó el hueco en vez de inventárselos.',
    ],
    'prompt-para-fotos-con-familiares-fallecidos-como-homenaje' => [
        'key' => 'homenaje',
        'kind' => 'merge',
        'label' => 'Una foto con quien ya no está',
        'inputs' => ['Un hombre mayor con jersey beis', 'Una mujer con jersey granate en el sofá de su salón'],
        'after' => 'Los dos sentados juntos en un patio con macetas',
        'note' => 'Salió a la primera con dos fotos nítidas y de frente. Si la tuya es antigua o está dañada, restáurala antes.',
    ],
    'prompt-para-hacer-una-frutinovela-con-ia-guion-y-escenas' => [
        'key' => 'frutinovela',
        'kind' => 'single',
        'label' => 'Una frutinovela: la boda interrumpida',
        'after' => 'Una lima con abanico interrumpe la boda de una fresa con velo y un melocotón con pajarita, mientras una mandarina con gafas y pañuelo los mira',
        'made' => 'La escena 1 del guion que está debajo del prompt. Se la pedimos a Gemini en el mismo chat y no la hemos retocado.',
        'note' => 'El plátano que hace de juez salió sin cara. El vídeo no lo hemos generado.',
        'text' => [
            'tool' => 'Gemini',
            'input' => 'vídeo de 30 segundos para redes, en un frutero de cocina, con una boda interrumpida y en 3D de animación.',
            'note' => 'Faltan los prompts de imagen y de vídeo de cada escena y las notas de montaje, que también escribió. En uno de ellos mencionó un estudio de animación conocido, aunque el prompt no quiere nada reconocible: si te pasa, bórralo.',
        ],
    ],
    'prompt-para-hacer-planos-de-casas-con-ia-distribucion-y-croquis' => [
        'key' => 'plano-casa',
        'kind' => 'single',
        'label' => 'La distribución de un piso de 85 m²',
        'after' => 'Croquis en blanco y negro de un piso con tres dormitorios, dos baños junto a las bajantes y cocina abierta al salón',
        'size' => [960, 815],
        'made' => 'El croquis de la propuesta 1, hecho en Gemini con el punto 5 de este prompt y sin retoques.',
        'note' => 'No está a escala. Y le puso ventana a un baño que en la tabla no la tiene: la tabla y el dibujo se revisan por separado.',
        'text' => [
            'tool' => 'Gemini',
            'input' => 'piso rectangular de 85 m² útiles, tres dormitorios, dos baños y cocina abierta; la entrada al norte y las bajantes al este; una pareja con dos niños y uno teletrabaja.',
            'note' => 'Es la primera de las tres propuestas que dio. La suma de la tabla es correcta, pero ninguna medida sirve para una obra sin que la revise un técnico.',
        ],
    ],
    'prompt-para-hacer-una-caricatura-a-partir-de-una-foto-con-chatgpt' => [
        'key' => 'caricatura',
        'kind' => 'pair',
        'label' => 'Una caricatura a partir de una foto',
        'inputs' => ['Autorretrato de un hombre con camiseta verde en la calle'],
        'after' => 'Caricatura a lápiz del mismo hombre, con la cabeza grande, tocando la guitarra en un taburete',
        'size' => [800, 1000],
        'note' => 'Le puso una firma que nadie le pidió, abajo a la derecha. Si te sale, pídele que la quite sin cambiar nada más.',
    ],
    'prompt-para-ponerte-traje-o-ropa-formal-en-tu-foto-con-ia-para-el-cv-linkedin-o-una-boda' => [
        'key' => 'ropa-formal',
        'kind' => 'compare',
        'label' => 'Ponerse traje para el currículum',
        'before' => 'Autorretrato de un hombre con camiseta verde en una calle con coches aparcados',
        'after' => 'El mismo hombre con americana azul marino y camisa blanca sobre un fondo gris de estudio',
        'note' => 'La cara se mantiene, pero también el brazo estirado del selfi. Para un currículum, parte de una foto que te haya hecho otra persona.',
    ],
    'prompt-para-crear-sprites-en-pixel-art-para-tu-juego-con-chatgpt' => [
        'key' => 'pixel-art',
        'kind' => 'single',
        'label' => 'Un personaje en pixel art',
        'after' => 'Zorro en pixel art con bufanda amarilla y mochila marrón sobre fondo verde, con la paleta de colores debajo',
        'size' => [800, 800],
        'note' => 'Pedimos 32×32 píxeles y lo dibujó con unos 90 de alto: antes de usarlo en un juego hay que reducirlo o redibujarlo.',
    ],
    'prompt-para-colorear-una-foto-en-blanco-y-negro-de-forma-realista' => [
        'key' => 'colorear-foto',
        'kind' => 'compare',
        'label' => 'Colorear una foto antigua',
        'before' => 'Foto en blanco y negro de un matrimonio sentado en un banco a la puerta de su casa',
        'after' => 'La misma foto en color: pared blanca, geranios rojos y vestido oscuro de flores',
        'note' => 'Le dijimos que el vestido era azul oscuro y lo dejó casi gris. Los geranios rojos los ha elegido la IA: nadie sabe si eran así.',
    ],

    // Solo texto.
    'valoracion-automatica-de-propiedades-con-ia' => [
        'key' => 'tasacion',
        'label' => 'La valoración de un piso de 85 m²',
        'text' => [
            'tool' => 'Claude',
            'input' => 'un piso de 85 m² en una segunda planta, de 1990, con ascensor y sin garaje, y seis comparables con su precio de oferta.',
            'note' => 'Hemos repasado las cuentas y cuadran. Es una orientación con precios de anuncio: para una hipoteca o una herencia hace falta la tasación de un profesional.',
        ],
    ],
    'prompt-para-que-chatgpt-sea-critico-y-brutalmente-honesto' => [
        'key' => 'sin-adular',
        'label' => 'La crítica a un plan de negocio',
        'text' => [
            'tool' => 'Gemini',
            'input' => 'el plan de abrir una cafetería de especialidad con 25.000 € de ahorros en una ciudad de 60.000 habitantes, con dureza alta.',
            'note' => 'Fíjate en la primera fila: llama «hecho» a lo que cuesta abrir una cafetería, sin decir de dónde lo saca. Pídele la fuente antes de decidir nada.',
        ],
    ],
    'prompt-para-hacer-un-triptico-o-folleto-de-tu-negocio-con-chatgpt' => [
        'key' => 'triptico',
        'label' => 'El tríptico de una clínica de fisioterapia',
        'text' => [
            'tool' => 'Gemini',
            'input' => 'una clínica de fisioterapia con sus precios, su horario y sus colores, y un ejemplo de lo que la diferencia.',
            'note' => 'Lo de «en cada cita sin prisas» no estaba en nuestros datos: lo añadió Gemini. Antes de imprimir, comprueba que cumples todo lo que promete. Faltan las indicaciones de diseño, que también dio.',
        ],
    ],
    'prompt-para-un-mensaje-de-cumpleanos-personalizado-con-chatgpt' => [
        'key' => 'cumpleanos',
        'label' => 'El mensaje para una hermana que cumple 40',
        'text' => [
            'tool' => 'Gemini',
            'input' => 'una hermana que cumple 40, un pinchazo en Teruel que acabó en cena con el mecánico, que siempre llega tarde y que se coja vacaciones.',
            'note' => 'Lo útil está debajo de cada versión: qué detalles son tuyos y cuáles ha puesto la IA. Quita los segundos si no suenan a ti.',
        ],
    ],
    'revisor-de-contratos-comerciales-detecta-riesgos-y-propone-redacciones-alternativas' => [
        'key' => 'contrato',
        'label' => 'La revisión de un contrato de software',
        'text' => [
            'tool' => 'Claude',
            'input' => 'un contrato de software de nueve cláusulas, 36 meses y 14.400 € al año, visto desde el cliente y con la ley española.',
            'note' => 'Los artículos los cita de memoria: que un abogado los compruebe antes de usarlos. Hemos quitado el análisis de las demás cláusulas, las que faltan y el resumen para dirección.',
        ],
    ],
    'optimizador-de-queries-sql-lentas-con-plan-de-ejecucion' => [
        'key' => 'sql-lenta',
        'label' => 'Una consulta de 708 ms a 93 ms',
        'text' => [
            'tool' => 'Claude',
            'input' => 'una consulta sobre 2.000.000 de pedidos de prueba en PostgreSQL 16, con su plan de ejecución real.',
            'note' => 'Lo hemos probado: con el índice, las estadísticas y la consulta nueva, la misma base de datos pasó de 708 a 93 ms y devolvió las mismas 20 filas.',
        ],
    ],
];
