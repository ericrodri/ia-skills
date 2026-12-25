<?php

/**
 * Resultados reales de los prompts de imagen (App\Support\SkillExamples),
 * hechos en Gemini el 25-12-2026.
 *
 * Reglas:
 * - El resultado sale de pegar el prompt de la ficha, rellenado, sin retocarlo
 *   después. Si algo no salió como se pedía, se dice en `note`.
 * - Las personas son inventadas con IA: nunca fotos de gente real.
 * - Imágenes en public/ejemplos: {key}-antes.webp, {key}-despues.webp (4:3) y
 *   {key}-mini.webp (cuadrada, para las tarjetas).
 *
 * kind: compare = antes y después; merge = dos fotos y el resultado;
 *       single = solo el resultado.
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
];
