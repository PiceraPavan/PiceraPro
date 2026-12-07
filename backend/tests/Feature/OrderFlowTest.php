<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyKeycloakToken;
use App\Models\InstructionField;
use App\Models\InstructionSetting;
use App\Models\Order;
use App\Services\GeoIpCountryLookup;
use App\Services\OrderPricingService;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('instruction_fields', function (Blueprint $table): void {
            $table->id();
            $table->string('field_key')->unique();
            $table->string('label');
            $table->string('scope')->default('photo');
            $table->string('type')->default('text');
            $table->text('description')->nullable();
            $table->json('options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('instruction_settings', function (Blueprint $table): void {
            $table->id();
            $table->json('currencies');
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->text('features')->nullable();
            $table->text('description')->nullable();
            $table->string('link')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('client_user_id')->nullable()->index();
            $table->string('client_name')->nullable();
            $table->string('client_email')->nullable();
            $table->unsignedBigInteger('service_id')->nullable()->index();
            $table->string('service_name')->nullable();
            $table->string('currency', 3);
            $table->decimal('subtotal', 12, 2);
            $table->string('rush_service')->nullable();
            $table->string('coupon_code')->nullable();
            $table->decimal('total_amount', 12, 2);
            $table->json('details');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function test_order_submission_uses_configured_per_minute_rates_and_stores_a_confirmation_snapshot(): void
    {
        $this->createInstructionSettings();
        $this->createPhotoFields();
        $geoIp = \Mockery::mock(GeoIpCountryLookup::class);
        $geoIp->shouldReceive('countryCode')->once()->andReturn('IN');
        $this->app->instance(GeoIpCountryLookup::class, $geoIp);
        $this->withSession([
            'order.photos' => [[
                'id' => 'video-file-1',
                'name' => 'clip.mp4',
                'source' => 'link',
                'url' => 'https://files.example.test/clip.mp4',
                'size' => 0,
                'mime' => 'external',
            ]],
        ]);

        $this->get(route('instructions'))
            ->assertOk()
            ->assertSee('Video editing')
            ->assertSee('₹80.00 / minute')
            ->assertDontSee('Pricing currency')
            ->assertDontSee('name="currency"', false);

        $this->post(route('instructions.save'), [
            'photos' => [
                'video-file-1' => [
                    'level' => 'video',
                    'quantities' => ['level' => 12],
                    'color_correction' => 'Yes',
                ],
            ],
            'project_fields' => ['project_comments' => 'Keep original colors.'],
        ])->assertRedirect(route('summary'));

        $this->get(route('summary'))
            ->assertOk()
            ->assertSee('₹960.00')
            ->assertSee('per minute');

        $this->post(route('summary.submit'), [
            'rush_service' => '36',
            'coupon_code' => 'WELCOME',
            'total_amount' => '1.00',
        ])->assertRedirect();

        $this->assertDatabaseCount('orders', 1);
        $order = Order::firstOrFail();
        $this->assertMatchesRegularExpression('/^PE-\d{8}-[A-Z0-9]{8}$/', $order->order_number);
        $this->assertSame('INR', $order->currency);
        $this->assertSame('960.00', $order->subtotal);
        $this->assertSame('1440.00', $order->total_amount);
        $this->assertSame('Keep original colors.', $order->details['instructions']['project']['project_comments']);
        $this->assertSame('Video editing', $order->details['instruction_fields']['level']['label']);

        $this->get(route('orders.confirmation', $order->order_number))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('clip.mp4')
            ->assertSee('₹1,440.00');

        $this->withoutMiddleware(VerifyKeycloakToken::class);
        $this->getJson('/api/admin/orders')
            ->assertOk()
            ->assertJsonPath('data.0.order_number', $order->order_number)
            ->assertJsonPath('data.0.details.photos.0.name', 'clip.mp4');
        $this->getJson('/api/admin/orders/'.$order->order_number)
            ->assertOk()
            ->assertJsonPath('data.total_amount', '1440.00');
        $this->patchJson('/api/admin/orders/'.$order->order_number.'/status', ['status' => 'in_progress'])
            ->assertOk()
            ->assertJsonPath('data.status', 'in_progress');
    }

    public function test_instruction_api_can_create_fields_and_update_currency_rates(): void
    {
        $this->createInstructionSettings();
        $this->withoutMiddleware(VerifyKeycloakToken::class);

        $field = $this->postJson('/api/admin/instructions/fields', [
            'label' => 'Video duration',
            'scope' => 'photo',
            'type' => 'number',
            'is_required' => true,
            'is_active' => true,
        ])->assertCreated()
            ->assertJsonPath('data.field_key', 'video_duration');

        $fieldId = $field->json('data.id');
        $this->getJson('/api/admin/instructions/fields/'.$fieldId)
            ->assertOk()
            ->assertJsonPath('data.label', 'Video duration');

        $this->putJson('/api/admin/instructions/fields/'.$fieldId, [
            'label' => 'Duration in minutes',
            'scope' => 'photo',
            'type' => 'number',
            'is_required' => true,
            'is_active' => false,
        ])->assertOk()
            ->assertJsonPath('data.label', 'Duration in minutes')
            ->assertJsonPath('data.is_active', false)
            ->assertJsonPath('data.field_key', 'video_duration');

        $this->putJson('/api/admin/instructions/currencies', [
            'currencies' => [
                ['code' => 'USD', 'symbol' => '$', 'exchange_rate' => 1],
                ['code' => 'INR', 'symbol' => '₹', 'exchange_rate' => 90],
            ],
        ])->assertOk()
            ->assertJsonPath('data.1.exchange_rate', 90)
            ->assertJsonPath('data.0.is_default', true)
            ->assertJsonMissingPath('data.1.countries')
            ->assertJsonMissingPath('data.1.label');

        $this->postJson('/api/admin/instructions/fields', [
            'label' => 'Service level',
            'scope' => 'photo',
            'type' => 'select',
            'options' => [[
                'code' => 'USD',
                'basic' => '$10',
                'PRO' => '$20',
                'ADVACNC' => '$50',
            ]],
        ])->assertCreated()
            ->assertJsonPath('data.options.0.label', 'Basic')
            ->assertJsonPath('data.options.0.value', 'basic')
            ->assertJsonPath('data.options.0.price_usd', 10);

        $this->deleteJson('/api/admin/instructions/fields/'.$fieldId)
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_save_choice_options_from_name_and_price_rows(): void
    {
        $this->createInstructionSettings();
        $this->withoutMiddleware(Authenticate::class);

        $this->get(route('admin.instructions.index'))
            ->assertOk()
            ->assertSee('Option name')
            ->assertSee('Add option')
            ->assertDontSee('Option value')
            ->assertDontSee('Multiplier')
            ->assertDontSee('Country codes');

        $this->post(route('admin.instructions.fields.store'), [
            'label' => 'Service tier',
            'scope' => 'photo',
            'type' => 'radio',
            'options_rows' => [
                ['label' => 'Basic', 'price_usd' => '10', 'billing_unit' => 'per_image'],
                ['label' => 'Pro', 'price_usd' => '20', 'billing_unit' => 'per_event'],
                ['label' => '', 'value' => '', 'price_usd' => '', 'billing_unit' => ''],
            ],
        ])->assertRedirect(route('admin.instructions.index'));

        $field = InstructionField::where('field_key', 'service_tier')->firstOrFail();
        $this->assertSame('Basic', $field->options[0]['label']);
        $this->assertSame('basic', $field->options[0]['value']);
        $this->assertSame('10', (string) $field->options[0]['price_usd']);
        $this->assertCount(2, $field->options);
    }

    public function test_api_option_updates_keep_existing_multiplier_behavior_when_omitted(): void
    {
        $this->createInstructionSettings();
        $field = InstructionField::create([
            'field_key' => 'output_formats',
            'label' => 'Output formats',
            'scope' => 'photo',
            'type' => 'checkbox',
            'options' => [
                ['label' => 'PSD', 'value' => 'psd', 'multiplier' => 2],
            ],
            'is_active' => true,
            'sort_order' => 1,
        ]);
        $this->withoutMiddleware(VerifyKeycloakToken::class);

        $this->putJson('/api/admin/instructions/fields/'.$field->id, [
            'label' => 'Output formats',
            'scope' => 'photo',
            'type' => 'checkbox',
            'options' => [['label' => 'PSD']],
            'is_active' => true,
        ])->assertOk()
            ->assertJsonPath('data.options.0.value', 'psd')
            ->assertJsonPath('data.options.0.multiplier', 2);
    }

    public function test_country_currency_mapping_uses_india_and_default_fallbacks(): void
    {
        $this->createInstructionSettings();

        $pricing = app(OrderPricingService::class);
        $currencies = InstructionSetting::firstOrFail()->currencies;

        $this->assertSame('INR', $pricing->currencyForCountry($currencies, 'IN')['code']);
        $this->assertSame('USD', $pricing->currencyForCountry($currencies, 'US')['code']);
        $this->assertSame('USD', $pricing->currencyForCountry($currencies, null)['code']);
    }

    public function test_missing_local_geoip_database_is_logged_and_returns_no_country(): void
    {
        config(['geoip.country_database' => base_path('missing-GeoLite2-Country.mmdb')]);
        Log::shouldReceive('warning')->once();

        $this->assertNull(app(GeoIpCountryLookup::class)->countryCode('8.8.8.8'));
    }

    public function test_crm_instruction_editor_renders_saved_configuration(): void
    {
        $this->createInstructionSettings();
        $this->createPhotoFields();
        $this->withoutMiddleware(Authenticate::class);

        $this->get(route('admin.instructions.index'))
            ->assertOk()
            ->assertSee('Instruction Settings')
            ->assertSee('Video editing')
            ->assertSee('Currencies');
    }

    private function createInstructionSettings(): void
    {
        InstructionSetting::create([
            'currencies' => [
                ['code' => 'USD', 'symbol' => 'US$', 'exchange_rate' => 1, 'is_default' => true],
                ['code' => 'INR', 'symbol' => '₹', 'exchange_rate' => 80],
            ],
        ]);
    }

    private function createPhotoFields(): void
    {
        InstructionField::create([
            'field_key' => 'level',
            'label' => 'Video editing',
            'scope' => 'photo',
            'type' => 'radio',
            'options' => [
                ['value' => 'video', 'label' => 'Video edit', 'price_usd' => 1, 'billing_unit' => 'per_minute'],
            ],
            'is_required' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);
        InstructionField::create([
            'field_key' => 'color_correction',
            'label' => 'Color correction',
            'scope' => 'photo',
            'type' => 'select',
            'options' => [
                ['value' => 'Yes', 'label' => 'Yes'],
                ['value' => 'No', 'label' => 'No'],
            ],
            'is_required' => true,
            'is_active' => true,
            'sort_order' => 2,
        ]);
        InstructionField::create([
            'field_key' => 'project_comments',
            'label' => 'Project comments',
            'scope' => 'project',
            'type' => 'textarea',
            'is_active' => true,
            'sort_order' => 1,
        ]);
    }
}
