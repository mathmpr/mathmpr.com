<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profiles_have_a_stable_identity_and_localized_metadata(): void
    {
        foreach (['pt', 'en', 'es'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk();
            $response->assertSee('https://mathmpr.com/'.$locale, false)
                ->assertSee('https://mathmpr.com/#person', false)
                ->assertSee('https://dolomiti.dev/#organization', false)
                ->assertSee('https://entryhub.app/', false)
                ->assertSee('Ortisei')
                ->assertSee('Matheus Prado Rodrigues');
            $this->assertEquals(1, preg_match_all('/<h1\b/', $response->getContent()));
            $this->assertStringContainsString('<html lang="'.$locale.'">', $response->getContent());
        }
    }

    public function test_root_redirect_is_permanent_and_unknown_pages_are_not_indexable(): void
    {
        $this->get('/')->assertStatus(301)->assertRedirect('/pt');
        $this->get('/pt/does-not-exist')->assertNotFound()->assertSee('noindex', false);
        $this->get('/pt/path/does-not-exist')->assertNotFound()->assertSee('noindex', false);
    }

    public function test_sitemap_and_article_only_advertise_complete_existing_translations(): void
    {
        DB::table('users')->insert(['id' => 1, 'name' => 'Matheus', 'email' => 'test@example.test', 'password' => 'test']);
        DB::table('nodes')->insert(['id' => 1, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()]);
        foreach (['pt' => ['artigo-real', 'Artigo real', 'Texto **publicado**. <script>alert(1)</script><img src="/safe.jpg" onerror="alert(2)">'], 'en' => ['real-article', 'Real article', 'Published **text**.'], 'es' => ['incompleto', '', '']] as $lang => $values) {
            foreach (array_combine(['slug', 'title', 'content'], $values) as $field => $value) {
                DB::table('translates')->insert(['object_id' => 1, 'object_class' => 'App/Models/Node', 'field' => $field, 'lang' => $lang, 'value' => $value]);
            }
        }
        $sitemap = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemap->assertSee('https://mathmpr.com/pt/artigo-real', false)->assertSee('https://mathmpr.com/en/real-article', false)->assertDontSee('incompleto');
        $xml = simplexml_load_string($sitemap->getContent());
        $this->assertNotFalse($xml);
        $this->get('/pt/artigo-real')->assertOk()->assertSee('BlogPosting', false)->assertSee('https://mathmpr.com/#person', false)->assertSee('<strong>publicado</strong>', false)->assertDontSee('hreflang="es"', false)->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('onerror=', false);
        $this->get('/es/incompleto')->assertNotFound();
        $this->get('/pt/deep')->assertOk()->assertSee('Artigo real');
    }

    public function test_browser_theme_preference_survives_navigation(): void
    {
        $this->withUnencryptedCookie('skin', 'dark')->get('/pt')
            ->assertOk()->assertSee('class="dark antialiased"', false)->assertSee('aria-pressed="true"', false);
    }

    public function test_redirects_do_not_trust_a_forwarded_host(): void
    {
        $this->withHeaders(['X-Forwarded-Host' => 'untrusted.example', 'X-Forwarded-Proto' => 'https'])
            ->get('/')->assertStatus(301)->assertHeader('Location', '/pt');
    }

    public function test_archive_pages_are_discoverable_and_do_not_include_incomplete_translations(): void
    {
        DB::table('users')->insert(['id' => 1, 'name' => 'Matheus', 'email' => 'test@example.test', 'password' => 'test']);
        for ($id = 1; $id <= 16; $id++) {
            DB::table('nodes')->insert(['id' => $id, 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()]);
            foreach (['slug' => 'post-'.$id, 'title' => 'Post '.$id, 'content' => $id === 16 ? '' : 'Published text'] as $field => $value) {
                DB::table('translates')->insert(['object_id' => $id, 'object_class' => 'App/Models/Node', 'field' => $field, 'lang' => 'pt', 'value' => $value]);
            }
        }
        $this->get('/pt/deep')->assertOk()->assertSee('page=2', false)->assertDontSee('Post 16');
        $this->get('/pt/deep?page=2')->assertOk()->assertSee('https://mathmpr.com/pt/deep?page=2', false)->assertSee('Post 1')->assertDontSee('hreflang="en"', false);
        $this->get('/pt/deep?page=3')->assertNotFound();
        $this->get('/pt/post-15')->assertOk()->assertDontSee('post-16', false);
    }

    public function test_login_is_not_indexable(): void
    {
        $this->get('/pt/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }
}
