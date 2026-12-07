<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyKeycloakToken;
use App\Models\CentralDBUser;
use App\Models\ClientInfo;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ClientInfoFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_flow_keeps_client_details_requirements_and_service_on_one_order(): void
    {
        Storage::fake('public');
        $category = $this->createService('Photo Editing', 'photo-editing');
        $service = $this->createService(
            'Photo Manipulation',
            'photo-manipulation',
            $category->id,
            ['Color Adjustment & Enhancement', 'Lighting & Contrast Tweaks'],
            ['Online Gallery for 180 Days', 'Digital Download'],
        );
        $this->actingAs($this->clientUser());

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee(route('services.index', ['category' => $category->id]));
        $this->get(route('services.index', ['category' => $category->id]))
            ->assertOk()
            ->assertSee(route('client-info.create', ['service' => $service->id]));

        $this->get(route('client-info.create', ['service' => $service->id]))
            ->assertOk()
            ->assertSee('Client Details')
            ->assertSee('Photo Manipulation')
            ->assertSee('Color Adjustment & Enhancement')
            ->assertSee('Online Gallery for 180 Days')
            ->assertDontSee('name="services_included[]"', false);

        $this->post(route('client-info.store'), $this->validClientInfo())
            ->assertRedirect(route('upload'));
        $this->assertDatabaseCount('client_infos', 0);
        $this->assertSame($service->id, session('order.service_id'));
        $this->assertSame(
            ['Color Adjustment & Enhancement', 'Lighting & Contrast Tweaks'],
            session('order.client_info.services_included'),
        );

        $this->get(route('upload'))
            ->assertOk()
            ->assertSee('Client details saved. Upload your files to continue.');
        $this->post(route('upload.store'), ['links' => ['https://example.test/photo.jpg']])
            ->assertRedirect(route('instructions'));

        $photoId = session('order.photos.0.id');
        $this->post(route('instructions.save'), [
            'photos' => [
                $photoId => [
                    'instructions' => 'Keep the edit natural.',
                    'level' => 'basic',
                    'color_correction' => 'Yes',
                    'formats' => ['psd'],
                    'skin_retouch' => 'No',
                ],
            ],
            'project_fields' => ['project_comments' => 'Please send final files.'],
        ])->assertRedirect(route('summary'));

        $this->post(route('summary.submit'), [])
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame($service->id, $order->service_id);
        $this->assertSame('Photo Manipulation', $order->service_name);
        $this->assertSame('Taylor Client', $order->details['client_info']['lead_name']);
        $this->assertSame(
            ['Color Adjustment & Enhancement', 'Lighting & Contrast Tweaks'],
            $order->details['requirements']['services_included'],
        );
        $this->assertSame(
            ['Online Gallery for 180 Days', 'Digital Download'],
            $order->details['requirements']['complementary_services'],
        );
        $this->assertSame('Taylor Client', $order->details['client_info']['lead_name']);
        $this->assertSame($service->id, $order->details['client_info']['service_id']);
        $this->assertCount(1, $order->details['photos']);
        $this->assertSame(
            'Keep the edit natural.',
            $order->details['instructions']['photos'][$photoId]['instructions'],
        );
        $this->get(route('orders.confirmation', $order->order_number))
            ->assertOk()
            ->assertSee('Taylor Client')
            ->assertSee('Services included')
            ->assertSee('Online Gallery for 180 Days');

        $this->assertDatabaseCount('client_infos', 0);

        $this->withoutMiddleware(VerifyKeycloakToken::class);
        $this->getJson('/api/admin/orders/'.$order->order_number)
            ->assertOk()
            ->assertJsonPath('data.order_number', $order->order_number)
            ->assertJsonPath('data.details.client_info.lead_name', 'Taylor Client')
            ->assertJsonPath('data.details.service.id', $service->id);
    }

    public function test_service_selection_api_returns_requirements_and_subcategory_navigation(): void
    {
        $category = $this->createService('Photo Editing', 'photo-editing');
        $service = $this->createService(
            'Photo Manipulation',
            'photo-manipulation',
            $category->id,
            ['Color Adjustment'],
            ['Digital Copy'],
        );

        $this->getJson('/api/services')
            ->assertOk()
            ->assertJsonPath('data.0.id', $category->id)
            ->assertJsonPath('data.0.has_sub_services', true);
        $this->getJson('/api/services?category='.$category->id)
            ->assertOk()
            ->assertJsonPath('data.0.id', $service->id);
        $this->getJson('/api/services/'.$service->id)
            ->assertOk()
            ->assertJsonPath('data.requirements.services_included.0', 'Color Adjustment')
            ->assertJsonPath('data.requirements.complementary_services.0', 'Digital Copy');
    }

    public function test_client_info_api_returns_admin_requirements_and_derives_them_from_the_service(): void
    {
        $service = $this->createService(
            'Photo Manipulation',
            'photo-manipulation',
            null,
            ['Color Adjustment'],
            ['Digital Copy'],
        );
        $this->mockKeycloakIdentity('keycloak-user-123');

        $this->getJson('/api/client-info/requirements/'.$service->id)
            ->assertOk()
            ->assertJsonPath('data.requirements.services_included.0', 'Color Adjustment')
            ->assertJsonPath('data.requirements.complementary_services.0', 'Digital Copy');

        $response = $this->postJson('/api/client-info', [
            ...$this->validClientInfo(),
            'service_id' => $service->id,
            'services_included' => ['Client-submitted fake requirement'],
        ])->assertCreated()
            ->assertJsonPath('data.service_id', $service->id)
            ->assertJsonPath('data.event_type', 'Photo Manipulation');

        $clientInfo = ClientInfo::findOrFail($response->json('data.id'));
        $this->assertSame(['Color Adjustment'], $clientInfo->services_included);
        $this->assertSame(['Digital Copy'], $clientInfo->complementary_services);
    }

    public function test_client_info_api_requires_a_keycloak_bearer_token(): void
    {
        $this->getJson('/api/client-info')->assertUnauthorized();
    }

    public function test_client_info_validation_errors_are_visible_and_do_not_create_a_record(): void
    {
        $service = $this->createService('Photo Manipulation', 'photo-manipulation');
        $this->actingAs($this->clientUser());
        $clientInfoUrl = route('client-info.create', ['service' => $service->id]);

        $this->get($clientInfoUrl)->assertOk();
        $this->followingRedirects()
            ->from($clientInfoUrl)
            ->post(route('client-info.store'), [])
            ->assertOk()
            ->assertSee('Please correct the errors below.')
            ->assertSee('required');
        $this->assertDatabaseCount('client_infos', 0);
    }

    private function createService(
        string $title,
        string $slug,
        ?int $parentId = null,
        array $features = [],
        array $complementaryServices = [],
    ): Service {
        return Service::create([
            'parent_id' => $parentId,
            'title' => $title,
            'slug' => $slug,
            'features' => $features,
            'complementary_services' => $complementaryServices,
            'is_active' => true,
        ]);
    }

    private function clientUser(): CentralDBUser
    {
        $user = new CentralDBUser;
        $user->setAttribute('id', 123);
        $user->setAttribute('provider_id', 'keycloak-user-123');

        return $user;
    }

    private function validClientInfo(): array
    {
        return [
            'lead_name' => 'Taylor Client',
            'spouse_name' => 'Alex Client',
            'capture_date' => '02-12-2026',
            'package' => 'Basic',
            'photo_link' => 'https://example.test/photo.jpg',
            'editor_note' => 'Keep original colors.',
        ];
    }

    private function mockKeycloakIdentity(string $subject): void
    {
        $this->app->bind(VerifyKeycloakToken::class, fn () => new class($subject)
        {
            public function __construct(private readonly string $subject) {}

            public function handle(Request $request, \Closure $next): Response
            {
                $request->attributes->set('keycloak_user', (object) ['sub' => $this->subject]);

                return $next($request);
            }
        });
    }
}
