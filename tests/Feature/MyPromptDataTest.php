<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use App\Support\AccountActivity;
use App\Support\MyPromptData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Fase 2 de las cuentas (App\Support\MyPromptData): historial de prompts
 * usados y «Mis datos» para rellenar los huecos solos.
 */
class MyPromptDataTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36';

    private function press(array $data)
    {
        return $this->withHeaders(['User-Agent' => self::BROWSER])->post(route('analytics.action'), $data);
    }

    public function test_copiar_con_cuenta_lo_apunta_en_su_historial(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create();

        $this->actingAs($user);
        $this->press(['s' => $skill->slug, 'a' => 'copiar'])->assertNoContent();
        $this->press(['s' => $skill->slug, 'a' => 'abrir_chatgpt'])->assertNoContent();
        // Rellenar no es usar el prompt.
        $this->press(['s' => $skill->slug, 'a' => 'rellenar'])->assertNoContent();

        $row = DB::table('skill_uses')->where('user_id', $user->id)->first();
        $this->assertSame(2, (int) $row->uses);
        $this->assertNotNull($row->last_used_at);
    }

    public function test_sin_cuenta_no_se_apunta_nada_y_los_admins_tienen_historial_sin_contar_en_estadisticas(): void
    {
        $skill = Skill::factory()->create();

        $this->press(['s' => $skill->slug, 'a' => 'copiar'])->assertNoContent();
        $this->assertSame(0, DB::table('skill_uses')->count());

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->press(['s' => $skill->slug, 'a' => 'copiar']);

        $this->assertSame(1, DB::table('skill_uses')->where('user_id', $admin->id)->count());
        // La copia anónima sí cuenta en las estadísticas; la del admin, no.
        $this->assertSame(1, (int) DB::table('skill_actions')->where('action', 'copiar')->value('hits'));
    }

    public function test_guarda_sus_datos_y_la_ficha_los_recibe(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create(['prompt_content' => "Tipo de empresa: [tipo de empresa]\nObjetivo: [objetivo]"]);

        $this->actingAs($user)->putJson(route('my-data.update'), [
            'skill' => $skill->slug,
            'fields' => ['tipo de empresa' => 'Clínica dental'],
            'values' => ['tipo de empresa' => 'Clínica dental', 'objetivo' => 'Más citas'],
        ])->assertNoContent();

        $this->get(route('skills.show', $skill->slug))->assertInertia(fn ($page) => $page
            ->where('myData.fields.tipo de empresa', 'Clínica dental')
            ->where('myData.values.objetivo', 'Más citas'));

        // Otra ficha recibe los datos compartidos, sin valores propios.
        $other = Skill::factory()->create();
        $this->get(route('skills.show', $other->slug))->assertInertia(fn ($page) => $page
            ->where('myData.fields.tipo de empresa', 'Clínica dental')
            ->where('myData.values', []));
    }

    public function test_un_valor_vacio_borra_el_dato_y_se_mezclan_con_los_anteriores(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson(route('my-data.update'), ['fields' => ['sector' => 'Salud', 'empresa' => 'Dental Sol'], 'values' => []]);
        $this->putJson(route('my-data.update'), ['fields' => ['sector' => '', 'país' => 'España'], 'values' => []]);

        $this->assertSame(['empresa' => 'Dental Sol', 'país' => 'España'], $user->fresh()->prompt_data);
    }

    public function test_recorta_lo_que_no_es_texto_y_lo_demasiado_largo(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->putJson(route('my-data.update'), [
            'fields' => ['sector' => str_repeat('a', 5000), 'lista' => ['x'], 'num' => 5],
            'values' => [],
        ])->assertNoContent();

        $data = $user->fresh()->prompt_data;
        $this->assertSame(['sector'], array_keys($data));
        $this->assertSame(MyPromptData::MAX_VALUE, mb_strlen($data['sector']));
    }

    public function test_no_se_guardan_valores_de_fichas_ajenas_no_publicadas(): void
    {
        $user = User::factory()->create();
        $private = Skill::factory()->create(['status' => 'private']);

        $this->actingAs($user)->putJson(route('my-data.update'), [
            'skill' => $private->slug,
            'fields' => [],
            'values' => ['dato' => 'secreto'],
        ])->assertNoContent();

        $this->assertSame(0, DB::table('skill_uses')->count());
    }

    public function test_sin_cuenta_no_se_puede_guardar(): void
    {
        $this->putJson(route('my-data.update'), ['fields' => ['sector' => 'Salud'], 'values' => []])->assertUnauthorized();
    }

    public function test_guardadas_muestra_el_historial_con_sus_datos_y_se_pueden_borrar(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create(['title' => 'Prompt para un logo', 'prompt_content' => 'Marca: [marca]']);

        $this->actingAs($user);
        $this->press(['s' => $skill->slug, 'a' => 'copiar']);
        $this->putJson(route('my-data.update'), ['skill' => $skill->slug, 'fields' => ['empresa' => 'Sol'], 'values' => ['marca' => 'Sol']]);

        $this->get(route('skills.saved'))->assertInertia(fn ($page) => $page
            ->has('recent', 1)
            ->where('recent.0.slug', $skill->slug)
            ->where('recent.0.values.marca', 'Sol')
            ->where('recent.0.uses', 1)
            ->where('myDataCount', 2));

        $this->delete(route('my-data.destroy'))->assertRedirect();

        $this->assertNull($user->fresh()->prompt_data);
        $this->assertNull(DB::table('skill_uses')->value('values'));
        // El historial se queda.
        $this->assertSame(1, DB::table('skill_uses')->count());
    }

    public function test_el_informe_de_cuentas_cuenta_quien_usa_prompts_y_quien_tiene_datos(): void
    {
        $skill = Skill::factory()->create();
        $user = User::factory()->create(['prompt_data' => ['sector' => 'Salud']]);
        $admin = User::factory()->create(['is_admin' => true]);
        MyPromptData::recordUse($user, $skill->id);
        MyPromptData::recordUse($admin, $skill->id);

        $report = AccountActivity::report(now()->subDays(6)->toDateString(), now()->toDateString());

        $this->assertSame(1, $report['using']);
        $this->assertSame(1, $report['withData']);
    }

    public function test_sus_datos_no_viajan_en_las_props_compartidas(): void
    {
        $user = User::factory()->create(['prompt_data' => ['sector' => 'Salud']]);

        $this->assertArrayNotHasKey('prompt_data', $user->toArray());

        $this->actingAs($user)->get(route('skills.saved'))->assertInertia(fn ($page) => $page->missing('auth.user.prompt_data'));
    }
}
