<?php

namespace Database\Seeders;

use App\Models\InstructionField;
use App\Models\InstructionSetting;
use Illuminate\Database\Seeder;

class InstructionSeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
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
            ],
            [
                'field_key' => 'level',
                'label' => 'Select Level',
                'scope' => 'photo',
                'type' => 'radio',
                'description' => null,
                'options' => [
                    ['value' => 'basic', 'label' => 'Basic', 'price_usd' => 2.50, 'billing_unit' => 'per_image'],
                    ['value' => 'pro', 'label' => 'Pro', 'price_usd' => 6.00, 'billing_unit' => 'per_image'],
                    ['value' => 'high_end', 'label' => 'High End', 'price_usd' => 12.00, 'billing_unit' => 'per_image'],
                    ['value' => 'extra', 'label' => 'Extra', 'price_usd' => 12.00, 'billing_unit' => 'per_image'],
                    ['value' => 'manipulation', 'label' => 'Photo Manipulations & Restorations', 'price_usd' => 30.00, 'billing_unit' => 'per_image'],
                ],
                'is_required' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'field_key' => 'color_correction',
                'label' => 'Color Correction',
                'scope' => 'photo',
                'type' => 'select',
                'description' => null,
                'options' => [
                    ['value' => 'Yes', 'label' => 'Yes'],
                    ['value' => 'No', 'label' => 'No'],
                ],
                'is_required' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'field_key' => 'formats',
                'label' => 'Return Formats',
                'scope' => 'photo',
                'type' => 'checkbox',
                'description' => 'JPG high-resolution output is included with every order.',
                'options' => [
                    ['value' => 'jpg', 'label' => 'JPG (High Res)', 'included' => true],
                    ['value' => 'psd', 'label' => 'PSD (with layers)', 'multiplier' => 2],
                ],
                'is_required' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'field_key' => 'skin_retouch',
                'label' => 'Skin Retouching',
                'scope' => 'photo',
                'type' => 'select',
                'description' => null,
                'options' => [
                    ['value' => 'Yes', 'label' => 'Yes'],
                    ['value' => 'No', 'label' => 'No'],
                ],
                'is_required' => true,
                'is_active' => true,
                'sort_order' => 5,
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
            ],
        ];

        foreach ($fields as $field) {
            InstructionField::firstOrCreate(
                ['field_key' => $field['field_key']],
                $field,
            );
        }

        InstructionSetting::firstOrCreate([], [
            'currencies' => [
                ['code' => 'USD', 'symbol' => 'US$', 'label' => 'Other countries', 'exchange_rate' => 1, 'countries' => [], 'is_default' => true],
                ['code' => 'INR', 'symbol' => '₹', 'label' => 'India', 'exchange_rate' => 83, 'countries' => ['IN'], 'is_default' => false],
            ],
        ]);
    }
}
