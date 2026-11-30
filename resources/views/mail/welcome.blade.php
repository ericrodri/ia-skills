<x-mail::message>
# Tu cuenta ya está lista

@if($packUrl)
Como regalo de bienvenida, aquí tienes {{ $packTitle }}, con el prompt completo de cada una. Desde la página puedes guardarlas como PDF.

<x-mail::button :url="$packUrl">
Abrir el pack
</x-mail::button>

El enlace funciona durante {{ $days }} días. Si prefieres el de otra profesión, [elígelo aquí]({{ $chooseUrl }}).
@else
Como regalo de bienvenida, llévate las 20 skills de IA más votadas de tu profesión, con el prompt completo de cada una.

<x-mail::button :url="$chooseUrl">
Elegir mi pack
</x-mail::button>
@endif

Con la cuenta puedes guardar las fichas que más uses y tenerlas a mano. Si usas Claude, [conecta ia-skills]({{ $mcpUrl }}) y pídeselas sin salir de la conversación.

Un saludo,<br>
El equipo de ia-skills
</x-mail::message>
