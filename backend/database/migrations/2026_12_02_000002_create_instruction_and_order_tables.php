<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

        $now = now();
        DB::table('instruction_fields')->insert([
            [
                'field_key' => 'instructions',
                'label' => 'Instructions',
                'scope' => 'photo',
                'type' => 'textarea',
                'description' => 'Please provide instructions for this file.',
                'options' => null,
                'is_required' => false,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'field_key' => 'level',
                'label' => 'Select Level',
                'scope' => 'photo',
                'type' => 'radio',
                'description' => null,
                'options' => json_encode([
                    ['value' => 'basic', 'label' => 'Basic', 'price_usd' => 2.5, 'billing_unit' => 'per_image'],
                    ['value' => 'pro', 'label' => 'Pro', 'price_usd' => 6, 'billing_unit' => 'per_image'],
                    ['value' => 'high_end', 'label' => 'High End', 'price_usd' => 12, 'billing_unit' => 'per_image'],
                    ['value' => 'extra', 'label' => 'Extra', 'price_usd' => 12, 'billing_unit' => 'per_image'],
                    ['value' => 'manipulation', 'label' => 'Photo Manipulations & Restorations', 'price_usd' => 30, 'billing_unit' => 'per_image'],
                ]),
                'is_required' => true,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'field_key' => 'color_correction',
                'label' => 'Color Correction',
                'scope' => 'photo',
                'type' => 'select',
                'description' => null,
                'options' => json_encode([
                    ['value' => 'Yes', 'label' => 'Yes'],
                    ['value' => 'No', 'label' => 'No'],
                ]),
                'is_required' => true,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'field_key' => 'formats',
                'label' => 'Return Formats',
                'scope' => 'photo',
                'type' => 'checkbox',
                'description' => 'JPG high-resolution output is included with every order.',
                'options' => json_encode([
                    ['value' => 'jpg', 'label' => 'JPG (High Res)', 'included' => true],
                    ['value' => 'psd', 'label' => 'PSD (with layers)', 'multiplier' => 2],
                ]),
                'is_required' => false,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'field_key' => 'skin_retouch',
                'label' => 'Skin Retouching',
                'scope' => 'photo',
                'type' => 'select',
                'description' => null,
                'options' => json_encode([
                    ['value' => 'Yes', 'label' => 'Yes'],
                    ['value' => 'No', 'label' => 'No'],
                ]),
                'is_required' => true,
                'is_active' => true,
                'sort_order' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'field_key' => 'project_comments',
                'label' => 'Comments for the entire project',
                'scope' => 'project',
                'type' => 'textarea',
                'description' => null,
                'options' => null,
                'is_required' => false,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'field_key' => 'reference_photo',
                'label' => 'Reference Photo',
                'scope' => 'project',
                'type' => 'file',
                'description' => 'Add a reference image for the project.',
                'options' => null,
                'is_required' => false,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('instruction_settings')->insert([
            'currencies' => json_encode([
                ['code' => 'USD', 'symbol' => 'US$', 'label' => 'Other countries', 'exchange_rate' => 1, 'countries' => [], 'is_default' => true],
                ['code' => 'INR', 'symbol' => '₹', 'label' => 'India', 'exchange_rate' => 83, 'countries' => ['IN'], 'is_default' => false],
            ]),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('instruction_settings');
        Schema::dropIfExists('instruction_fields');
    }
};
