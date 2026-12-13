<?php

namespace Tests\Feature;

use App\Mail\WelcomeMail;
use App\Models\Profession;
use App\Models\Skill;
use App\Models\User;
use App\Support\AccountActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\User as GoogleUser;
use Mockery;
use Tests\TestCase;

/**
 * Si las cuentas vuelven (App\Support\AccountActivity) y el pack de regalo al
 * crear la cuenta (App\Support\WelcomePack).
 */
class WelcomeAndActivityTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogle(string $id, string $email): void
    {
        config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);

        $user = (new GoogleUser)->setRaw(['sub' => $id, 'email' => $email, 'email_verified' => true])
            ->map(['id' => $id, 'name' => 'Ana', 'email' => $email]);

        $provider = Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')->andReturn($user);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_cuenta_un_dia_de_actividad_por_dia(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/guardadas')->assertOk();
        $this->actingAs($user)->get('/guardadas')->assertOk();
        $this->assertSame(1, $user->fresh()->seen_days);

        $this->travel(1)->days();
        $this->actingAs($user->fresh())->get('/guardadas')->assertOk();

        $user->refresh();
        $this->assertSame(2, $user->seen_days);
        $this->assertTrue($user->last_seen_at->isToday());
    }

    public function test_el_conector_con_cuenta_tambien_cuenta_como_vuelta(): void
    {
        $user = User::factory()->create();
        $token = $user->createApiToken();

        $this->postJson('/api/mcp/'.$token, ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'ping']);

        $this->assertSame(1, $user->fresh()->seen_days);
    }

    public function test_google_manda_el_pack_de_la_ultima_ficha_que_miraba(): void
    {
        Mail::fake();
        $profession = Profession::factory()->create(['name' => 'Diseño', 'slug' => 'diseno', 'is_active' => true]);
        $skill = Skill::factory()->create(['profession_id' => $profession->id]);

        $this->get(route('skills.show', $skill->slug))->assertOk();
        $this->fakeGoogle('g-1', 'ana@gmail.com');
        $this->get('/auth/google/callback')->assertRedirect();

        $user = User::firstWhere('email', 'ana@gmail.com');
        $this->assertSame('pack:diseno', $user->signup_pack);
        $this->assertNotNull($user->welcome_sent_at);
        Mail::assertSent(WelcomeMail::class, fn (WelcomeMail $m) => $m->hasTo('ana@gmail.com') && $m->pack['name'] === 'Diseño');
    }

    public function test_con_email_el_pack_llega_al_confirmarlo_y_una_sola_vez(): void
    {
        Mail::fake();
        $profession = Profession::factory()->create(['name' => 'Finanzas', 'slug' => 'finanzas', 'is_active' => true]);

        $this->get(route('professions.show', $profession->slug))->assertOk();
        $this->post('/register', $this->formGuard() + [
            'name' => 'Luis',
            'email' => 'luis@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect();

        $user = User::firstWhere('email', 'luis@example.com');
        $this->assertSame('pack:finanzas', $user->signup_pack);
        Mail::assertNotSent(WelcomeMail::class);

        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);
        $this->actingAs($user)->get($url);
        $this->actingAs($user->fresh())->get($url);

        Mail::assertSent(WelcomeMail::class, 1);
        $this->assertNotNull($user->fresh()->welcome_sent_at);
    }

    public function test_sin_saber_que_miraba_el_email_invita_a_elegir(): void
    {
        $mail = new WelcomeMail(null);

        $mail->assertSeeInHtml('Elegir mi pack');
        $mail->assertSeeInHtml(route('skills.saved'));
    }

    public function test_guardadas_ofrece_el_pack_a_la_cuenta_nueva(): void
    {
        Profession::factory()->create(['name' => 'Diseño', 'slug' => 'diseno', 'is_active' => true]);
        Profession::factory()->create(['name' => 'Finanzas', 'slug' => 'finanzas', 'is_active' => true]);
        $user = User::factory()->create(['signup_pack' => 'pack:diseno']);

        $this->actingAs($user)->get('/guardadas')
            ->assertInertia(fn ($page) => $page
                ->where('welcome.pack.name', 'Diseño')
                ->has('welcome.choices', 1)
                ->where('welcome.choices.0.name', 'Finanzas'));
    }

    public function test_una_cuenta_antigua_con_guardadas_ya_no_ve_el_regalo(): void
    {
        $user = User::factory()->create(['created_at' => now()->subMonths(2)]);
        $user->savedSkills()->attach(Skill::factory()->create()->id);

        $this->actingAs($user)->get('/guardadas')
            ->assertInertia(fn ($page) => $page->where('welcome', null));
    }

    public function test_el_informe_cuenta_las_que_vuelven(): void
    {
        User::factory()->create(['seen_days' => 3, 'last_seen_at' => now(), 'welcome_sent_at' => now()]);
        User::factory()->create(['seen_days' => 1, 'last_seen_at' => now()->subDays(20)]);
        User::factory()->create(['is_admin' => true, 'seen_days' => 5, 'last_seen_at' => now()]);

        $this->assertSame(
            ['new' => 2, 'returned' => 1, 'welcomed' => 1, 'active' => 1, 'using' => 0, 'withData' => 0],
            AccountActivity::report(now()->subDays(6)->toDateString(), now()->toDateString()),
        );
    }
}
