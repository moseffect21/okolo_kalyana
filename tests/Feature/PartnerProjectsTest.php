<?php

namespace Tests\Feature;

use App\Filament\Resources\PartnerResource\Pages\CreatePartner;
use App\Filament\Resources\PartnerResource\Pages\ListPartners;
use App\Models\partners;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PartnerProjectsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_projects_stay_isolated_in_the_public_api(): void
    {
        $existingIds = partners::query()->pluck('id');

        partners::query()
            ->whereIn('id', $existingIds)
            ->each(function (partners $partner) {
                $this->assertSame(partners::PROJECT_OKOLOKALYANA, $partner->project);
                $this->assertNull($partner->url);
            });

        $legacySlug = 'legacy-okolokalyana-'.uniqid();
        $legacyId = DB::table('partners')->insertGetId([
            'name' => $legacySlug,
            'photo' => 'partners/legacy.jpg',
            'short_desc' => 'legacy',
            'description' => 'legacy',
            'show_main' => 1,
            'slug' => $legacySlug,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $legacy = partners::query()->findOrFail($legacyId);
        $this->assertSame(partners::PROJECT_OKOLOKALYANA, $legacy->project);
        $this->assertNull($legacy->url);

        $nosachevSlug = 'nosachev-'.uniqid();
        $nosachev = partners::query()->create([
            'name' => $nosachevSlug,
            'photo' => 'partners/nosachev.jpg',
            'short_desc' => 'nosachev',
            'description' => 'nosachev',
            'show_main' => 1,
            'slug' => $nosachevSlug,
            'project' => partners::PROJECT_NOSACHEV,
            'url' => 'https://nosachev.online',
        ]);

        $linkedSlug = 'linked-okolokalyana-'.uniqid();
        $linked = partners::query()->create([
            'name' => $linkedSlug,
            'photo' => 'partners/linked.jpg',
            'short_desc' => 'linked',
            'description' => 'linked',
            'show_main' => 1,
            'slug' => $linkedSlug,
            'project' => partners::PROJECT_OKOLOKALYANA,
            'url' => 'https://okolokalyana.ru/partner',
        ]);

        $plain = $this->partnerIds('/api/v1/partners');
        $okolokalyana = $this->partnerIds('/api/v1/partners?project=okolokalyana');
        $nosachevIds = $this->partnerIds('/api/v1/partners?project=nosachev');

        $this->assertEquals($plain, $okolokalyana);
        $this->assertTrue($plain->contains($legacyId));
        $this->assertTrue($plain->contains($linked->id));
        $this->assertFalse($plain->contains($nosachev->id));
        $this->assertFalse($okolokalyana->contains($nosachev->id));
        $this->assertTrue($nosachevIds->contains($nosachev->id));
        $this->assertFalse($nosachevIds->contains($legacyId));
        $this->assertFalse($nosachevIds->contains($linked->id));

        $existingIds->each(function ($id) use ($nosachevIds) {
            $this->assertFalse($nosachevIds->contains($id));
        });

        $listed = collect($this->getJson('/api/v1/partners?project=okolokalyana')->json())
            ->firstWhere('id', $linked->id);
        $this->assertSame('https://okolokalyana.ru/partner', $listed['url']);

        $nosachevListed = collect($this->getJson('/api/v1/partners?project=nosachev')->json())
            ->firstWhere('id', $nosachev->id);
        $this->assertSame('https://nosachev.online', $nosachevListed['url']);

        $this->getJson('/api/v1/partners/'.$nosachevSlug)->assertStatus(404);
        $this->getJson('/api/v1/partners/'.$nosachevSlug.'?project=okolokalyana')->assertStatus(404);
        $this->getJson('/api/v1/partners/'.$nosachev->id)->assertStatus(404);
        $this->getJson('/api/v1/partners/'.$nosachev->id.'?project=okolokalyana')->assertStatus(404);
        $this->getJson('/api/v1/partners/'.$legacySlug.'?project=nosachev')->assertStatus(404);
        $this->getJson('/api/v1/partners/'.$legacyId.'?project=nosachev')->assertStatus(404);

        $this->getJson('/api/v1/partners/'.$nosachevSlug.'?project=nosachev')
            ->assertOk()
            ->assertJsonPath('url', 'https://nosachev.online');
        $this->getJson('/api/v1/partners/'.$nosachev->id.'?project=nosachev')
            ->assertOk()
            ->assertJsonPath('slug', $nosachevSlug);

        $this->getJson('/api/v1/partners/'.$linkedSlug)
            ->assertOk()
            ->assertJsonPath('url', 'https://okolokalyana.ru/partner');

        $main = collect($this->getJson('/api/v1/main')->json('partners'));
        $this->assertFalse($main->pluck('id')->contains($nosachev->id));
        $this->assertSame(
            'https://okolokalyana.ru/partner',
            $main->firstWhere('id', $linked->id)['url']
        );
        $this->assertNull($main->firstWhere('id', $legacyId)['url']);

        $mainWithForeignProject = collect($this->getJson('/api/v1/main?project=nosachev')->json('partners'));
        $this->assertFalse($mainWithForeignProject->pluck('id')->contains($nosachev->id));
        $this->assertTrue($mainWithForeignProject->pluck('id')->contains($linked->id));

        $this->getJson('/api/v1/partners?project=other')->assertStatus(422);
        $this->getJson('/api/v1/partners?project=')->assertStatus(422);
        $this->getJson('/api/v1/partners/'.$nosachevSlug.'?project=other')->assertStatus(422);
    }

    public function test_admin_can_create_a_nosachev_partner_without_a_url(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('role_id', 1)->whereNull('vk_id')->first();
        $this->assertNotNull($admin);
        $this->actingAs($admin);

        $name = 'nosachev-admin-'.uniqid();
        $slug = 'nosachev-admin-slug-'.uniqid();

        Livewire::test(CreatePartner::class)
            ->assertFormSet([
                'project' => partners::PROJECT_OKOLOKALYANA,
            ])
            ->fillForm([
                'name' => $name,
                'slug' => $slug,
                'short_desc' => 'Кратко',
                'description' => '<p>Описание</p>',
                'project' => partners::PROJECT_NOSACHEV,
                'url' => '',
                'show_main' => false,
            ])
            ->set('data.photo', UploadedFile::fake()->image('photo.png', 40, 40))
            ->call('create')
            ->assertHasNoFormErrors();

        $partner = partners::query()->where('slug', $slug)->first();
        $this->assertNotNull($partner);
        $this->assertSame(partners::PROJECT_NOSACHEV, $partner->project);
        $this->assertNull($partner->url);

        $linkedName = 'nosachev-link-'.uniqid();
        $linkedSlug = 'nosachev-link-slug-'.uniqid();

        Livewire::test(CreatePartner::class)
            ->fillForm([
                'name' => $linkedName,
                'slug' => $linkedSlug,
                'short_desc' => 'Кратко',
                'description' => '<p>Описание</p>',
                'project' => partners::PROJECT_NOSACHEV,
                'url' => 'https://example.com/partner',
                'show_main' => false,
            ])
            ->set('data.photo', UploadedFile::fake()->image('photo.png', 40, 40))
            ->call('create')
            ->assertHasNoFormErrors();

        $linked = partners::query()->where('slug', $linkedSlug)->first();
        $this->assertNotNull($linked);
        $this->assertSame('https://example.com/partner', $linked->url);

        Livewire::test(ListPartners::class)
            ->assertCanSeeTableRecords([$partner, $linked])
            ->assertSee('nosachev.online')
            ->assertSee('https://example.com/partner')
            ->filterTable('project', partners::PROJECT_NOSACHEV)
            ->assertCanSeeTableRecords([$partner, $linked]);

        $this->assertFalse(
            $this->partnerIds('/api/v1/partners')->contains($partner->id)
        );
    }

    private function partnerIds(string $uri)
    {
        $response = $this->getJson($uri);
        $response->assertOk();

        return collect($response->json())->pluck('id')->sort()->values();
    }
}
