<?php

namespace Tests\Feature;

use App\Filament\Resources\TaplinkCategoryResource\Pages\CreateTaplinkCategory;
use App\Filament\Resources\TaplinkCategoryResource\Pages\ListTaplinkCategories;
use App\Models\Taplink;
use App\Models\TaplinkCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class TaplinkProjectsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_projects_stay_isolated_in_the_public_api(): void
    {
        $existingIds = TaplinkCategory::query()->pluck('id');

        TaplinkCategory::query()
            ->whereIn('id', $existingIds)
            ->each(function (TaplinkCategory $category) {
                $this->assertSame(TaplinkCategory::PROJECT_OKOLOKALYANA, $category->project);
            });

        $legacyId = DB::table('taplink_categories')->insertGetId([
            'name' => 'legacy-okolokalyana-'.uniqid(),
            'order' => 10,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame(
            TaplinkCategory::PROJECT_OKOLOKALYANA,
            TaplinkCategory::query()->findOrFail($legacyId)->project
        );

        $nosachev = TaplinkCategory::query()->create([
            'name' => 'nosachev-'.uniqid(),
            'order' => 20,
            'project' => TaplinkCategory::PROJECT_NOSACHEV,
        ]);

        Taplink::query()->create([
            'category_id' => $nosachev->id,
            'name' => 'Nosachev site',
            'url' => 'https://nosachev.online',
            'type' => 'browser',
        ]);

        $plain = $this->categoryIds('/api/v1/taplinks');
        $okolokalyana = $this->categoryIds('/api/v1/taplinks?project=okolokalyana');
        $nosachevIds = $this->categoryIds('/api/v1/taplinks?project=nosachev');

        $this->assertEquals($plain, $okolokalyana);
        $this->assertTrue($plain->contains($legacyId));
        $this->assertFalse($plain->contains($nosachev->id));
        $this->assertFalse($okolokalyana->contains($nosachev->id));
        $this->assertTrue($nosachevIds->contains($nosachev->id));
        $this->assertFalse($nosachevIds->contains($legacyId));

        $existingIds->each(function ($id) use ($nosachevIds) {
            $this->assertFalse($nosachevIds->contains($id));
        });

        $nosachevPayload = collect($this->getJson('/api/v1/taplinks?project=nosachev')->json())
            ->firstWhere('id', $nosachev->id);

        $this->assertSame('Nosachev site', $nosachevPayload['links'][0]['name']);

        $this->getJson('/api/v1/taplinks?project=other')->assertStatus(422);
        $this->getJson('/api/v1/taplinks?project=')->assertStatus(422);
    }

    public function test_admin_can_create_a_nosachev_category(): void
    {
        $admin = User::query()->where('role_id', 1)->whereNull('vk_id')->first();
        $this->assertNotNull($admin);
        $this->actingAs($admin);

        $name = 'nosachev-admin-'.uniqid();

        Livewire::test(CreateTaplinkCategory::class)
            ->assertFormSet([
                'project' => TaplinkCategory::PROJECT_OKOLOKALYANA,
            ])
            ->fillForm([
                'name' => $name,
                'order' => 30,
                'project' => TaplinkCategory::PROJECT_NOSACHEV,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $category = TaplinkCategory::query()->where('name', $name)->first();
        $this->assertNotNull($category);
        $this->assertSame(TaplinkCategory::PROJECT_NOSACHEV, $category->project);

        Livewire::test(ListTaplinkCategories::class)
            ->assertCanSeeTableRecords([$category])
            ->assertSee('nosachev.online')
            ->filterTable('project', TaplinkCategory::PROJECT_NOSACHEV)
            ->assertCanSeeTableRecords([$category]);
    }

    private function categoryIds(string $uri)
    {
        $response = $this->getJson($uri);
        $response->assertOk();

        return collect($response->json())->pluck('id')->sort()->values();
    }
}
