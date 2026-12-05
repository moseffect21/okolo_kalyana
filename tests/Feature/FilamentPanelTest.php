<?php

namespace Tests\Feature;

use App\Filament\Resources\BrandResource\Pages\CreateBrand;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\TeamResource\Pages\EditTeam;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Models\team;
use App\Filament\Support\VoyagerFile;
use App\Models\Brand;
use App\Models\products;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase as ApplicationTestCase;

class FilamentPanelTest extends ApplicationTestCase
{
    public function test_panel_login_voyager_and_site_stay_separated(): void
    {
        $this->get('/panel/login')->assertOk();
        $this->get('/panel')->assertRedirect('/panel/login');
        $this->get('/admin/login')->assertOk();
        $this->get('/')->assertOk();
        $this->get('/api/v1/main')->assertOk();

        $catchAll = collect(Route::getRoutes())->first(fn ($route) => $route->getName() === 'react');
        $pattern = '#'.$catchAll->wheres['path'].'#';
        $this->assertSame(0, preg_match($pattern, 'admin'));
        $this->assertSame(0, preg_match($pattern, 'admin/login'));
        $this->assertSame(0, preg_match($pattern, 'panel'));
        $this->assertSame(0, preg_match($pattern, 'panel/brands'));
        $this->assertSame(0, preg_match($pattern, 'livewire/update'));
        $this->assertSame(1, preg_match($pattern, 'catalog'));
        $this->assertSame(1, preg_match($pattern, ''));

        $admin = User::query()->where('role_id', 1)->whereNull('vk_id')->whereNull('fb_id')->whereNull('google_id')->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->canAccessPanel(Filament::getPanel('admin')));

        $admin->vk_id = 'social-probe';
        $this->assertFalse($admin->canAccessPanel(Filament::getPanel('admin')));

        $this->actingAs($admin->fresh());
        $this->get('/panel')->assertOk();

        $indexUris = collect(Route::getRoutes())
            ->filter(fn ($route) => str_ends_with((string) $route->getName(), '.index') && str_starts_with((string) $route->getName(), 'filament.admin.resources.'))
            ->map(fn ($route) => '/'.$route->uri())
            ->values();

        $this->assertGreaterThan(15, $indexUris->count());

        foreach ($indexUris as $uri) {
            $this->get($uri)->assertOk();
        }

        $this->get('/panel/tobacco-fillers/create')->assertOk();

        $commentId = \App\Models\comments::query()->value('id');
        if ($commentId) {
            $this->get('/panel/comments/'.$commentId)->assertOk();
        }
    }

    public function test_brand_create_and_product_images_keep_voyager_format(): void
    {
        $admin = User::query()->where('role_id', 1)->first();
        $this->actingAs($admin);

        $slug = 'filament-probe-'.uniqid();

        Livewire::test(CreateBrand::class)
            ->fillForm([
                'name' => 'Filament probe',
                'slug' => $slug,
                'description' => '<p>Описание</p>',
                'content' => '<p>Текст</p>',
                'video_url' => 'https://example.com/video',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $brand = Brand::query()->where('slug', $slug)->first();
        $this->assertNotNull($brand);
        $this->assertSame('<p>Текст</p>', $brand->content);
        $brand->delete();

        $product = products::query()->whereNotNull('images')->first();
        $this->assertNotNull($product);
        $before = $product->getRawOriginal('images');
        $updatedAt = $product->updated_at;

        Livewire::test(EditProduct::class, ['record' => $product->getKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $product->refresh();
        $this->assertSame($before, $product->getRawOriginal('images'));
        $this->assertSame(
            $before,
            VoyagerFile::encodeList(VoyagerFile::decodeList($before))
        );

        $product->updated_at = $updatedAt;
        $product->saveQuietly();
    }

    public function test_user_role_is_not_mass_assigned(): void
    {
        $admin = User::query()->where('role_id', 1)->first();
        $this->actingAs($admin);

        $email = 'filament-probe-'.uniqid().'@example.com';

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Probe',
                'nickname' => 'probe'.random_int(1000, 9999),
                'email' => $email,
                'role_id' => 2,
                'password' => 'secret-pass',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::query()->where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertSame(2, (int) $user->role_id);
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('admin')));
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('secret-pass', $user->password));
        $user->delete();
    }

    public function test_image_upload_is_stored_in_voyager_path(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('role_id', 1)->whereNull('vk_id')->whereNull('fb_id')->whereNull('google_id')->first();
        $this->actingAs($admin);

        $slug = 'filament-photo-'.uniqid();

        Livewire::test(CreateBrand::class)
            ->fillForm([
                'name' => 'Filament photo',
                'slug' => $slug,
                'description' => '<p>Описание</p>',
                'content' => '<p>Текст</p>',
                'video_url' => 'https://example.com/video',
            ])
            ->set('data.photo', UploadedFile::fake()->image('photo.png', 40, 40))
            ->call('create')
            ->assertHasNoFormErrors();

        $brand = Brand::query()->where('slug', $slug)->first();
        $this->assertNotNull($brand);
        $this->assertMatchesRegularExpression('#^brands/[A-Za-z]+[0-9]{4}/[A-Za-z0-9]{20}\.png$#', (string) $brand->photo);
        Storage::disk('public')->assertExists($brand->photo);

        Storage::disk('public')->delete($brand->photo);
        $brand->delete();
    }

    public function test_stored_image_preview_uses_the_current_origin(): void
    {
        $admin = User::query()->where('role_id', 1)->whereNull('vk_id')->whereNull('fb_id')->whereNull('google_id')->first();
        $this->actingAs($admin);

        $team = team::query()->find(1);
        $this->assertNotNull($team);
        $this->assertNotSame('', (string) $team->getRawOriginal('photo'));

        $files = Livewire::test(EditTeam::class, ['record' => $team->getKey()])
            ->instance()
            ->getFormUploadedFiles('data.photo');

        $urls = collect($files)->pluck('url')->filter()->values();
        $this->assertNotEmpty($urls);
        foreach ($urls as $url) {
            $this->assertStringStartsWith('/storage/', $url);
            $this->assertStringNotContainsString('localhost', $url);
        }
    }
}
