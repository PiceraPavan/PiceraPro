<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyKeycloakToken;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminServiceApiTest extends TestCase
{
    private array $uploadedImages = [];

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('features')->nullable();
            $table->json('complementary_services')->nullable();
            $table->text('description')->nullable();
            $table->string('link')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        foreach ($this->uploadedImages as $image) {
            $path = public_path('uploads/services/'.$image);

            if (is_file($path)) {
                unlink($path);
            }
        }

        parent::tearDown();
    }

    public function test_admin_service_api_rejects_requests_without_a_keycloak_token(): void
    {
        $this->getJson('/api/admin/services')
            ->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Access token is required.',
            ]);
    }

    public function test_admin_service_api_supports_crud_operations(): void
    {
        $this->withoutMiddleware(VerifyKeycloakToken::class);

        $created = $this->post('/api/admin/services', [
            'title' => 'Portrait Editing',
            'image' => UploadedFile::fake()->image('portrait.jpg'),
            'features' => ['Skin retouching', 'Color correction'],
            'complementary_services' => ['Digital copy', 'Priority support'],
            'description' => 'Portrait editing for photographers.',
            'link' => '/portrait-editing',
            'sort_order' => 3,
            'is_active' => true,
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.slug', 'portrait-editing')
            ->assertJsonPath('data.features.0', 'Skin retouching')
            ->assertJsonPath('data.requirements.complementary_services.0', 'Digital copy');

        $serviceId = $created->json('data.id');
        $this->uploadedImages[] = $created->json('data.image');

        $child = $this->post('/api/admin/services', [
            'title' => 'Wedding Retouching',
            'image' => UploadedFile::fake()->image('retouching.jpg'),
            'parent_id' => $serviceId,
            'sort_order' => 4,
            'is_active' => true,
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('data.parent_id', $serviceId)
            ->assertJsonPath('data.category', 'Portrait Editing');
        $this->uploadedImages[] = $child->json('data.image');
        $childId = $child->json('data.id');

        $grandchild = $this->post('/api/admin/services', [
            'title' => 'Wedding Product Retouching',
            'image' => UploadedFile::fake()->image('product-retouching.jpg'),
            'parent_id' => $childId,
            'sort_order' => 5,
            'is_active' => true,
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('data.parent_id', $childId)
            ->assertJsonPath('data.category', 'Wedding Retouching');
        $this->uploadedImages[] = $grandchild->json('data.image');

        $this->getJson('/api/admin/services')
            ->assertOk()
            ->assertJsonPath('data.0.sub_services.0.title', 'Wedding Retouching')
            ->assertJsonPath('data.0.sub_services.0.sub_services.0.title', 'Wedding Product Retouching');

        $this->getJson('/api/admin/services')
            ->assertOk()
            ->assertJsonPath('data.0.id', $serviceId);

        $this->getJson('/api/admin/services/'.$serviceId)
            ->assertOk()
            ->assertJsonPath('data.title', 'Portrait Editing')
            ->assertJsonPath('data.sub_services.0.sub_services.0.title', 'Wedding Product Retouching');

        $this->patchJson('/api/admin/services/'.$serviceId, [
            'parent_id' => $childId,
        ])->assertUnprocessable();

        $this->patchJson('/api/admin/services/'.$serviceId, [
            'features' => ['Color correction'],
            'is_active' => false,
        ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Portrait Editing')
            ->assertJsonPath('data.is_active', false)
            ->assertJsonPath('data.sort_order', 3)
            ->assertJsonPath('data.features', ['Color correction'])
            ->assertJsonPath('data.requirements.complementary_services', ['Digital copy', 'Priority support']);

        $this->deleteJson('/api/admin/services/'.$serviceId)
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('services', ['id' => $serviceId]);
    }

    public function test_service_page_navigates_from_a_category_to_its_sub_services(): void
    {
        $categoryId = DB::table('services')->insertGetId([
            'title' => 'Photo Editing',
            'slug' => 'photo-editing-category',
            'features' => '[]',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $subServiceId = DB::table('services')->insertGetId([
            'parent_id' => $categoryId,
            'title' => 'Wedding Retouching',
            'slug' => 'wedding-retouching-category',
            'features' => '[]',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $nestedServiceId = DB::table('services')->insertGetId([
            'parent_id' => $subServiceId,
            'title' => 'Wedding Product Retouching',
            'slug' => 'wedding-product-retouching',
            'features' => '[]',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('Photo Editing (view sub-services)');

        $this->get(route('services.index', ['category' => $categoryId]))
            ->assertOk()
            ->assertSee('Wedding Retouching')
            ->assertSee(route('services.index', ['category' => $subServiceId]));

        $this->get(route('services.index', ['category' => $subServiceId]))
            ->assertOk()
            ->assertSee('Wedding Product Retouching')
            ->assertSee(route('client-info.create', ['service' => $nestedServiceId]));
    }

    public function test_admin_service_form_can_select_any_existing_parent_category(): void
    {
        $parentId = DB::table('services')->insertGetId([
            'title' => 'Photo Editing',
            'slug' => 'photo-editing-admin',
            'features' => '[]',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $childId = DB::table('services')->insertGetId([
            'parent_id' => $parentId,
            'title' => 'Wedding Editing',
            'slug' => 'wedding-editing-admin',
            'features' => '[]',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->withoutMiddleware(Authenticate::class);

        $this->get(route('admin.services.create', ['parent_id' => $childId]))
            ->assertOk()
            ->assertSee('Photo Editing / Wedding Editing')
            ->assertSee('Choose any existing category')
            ->assertSee('Services included / requirements')
            ->assertSee('Complementary services');
    }
}
