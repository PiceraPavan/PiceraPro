<?php

namespace Tests\Feature;

use App\Models\InstructionField;
use App\Models\InstructionSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstructionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_loads_instruction_defaults_and_preserves_admin_edits(): void
    {
        InstructionField::query()->delete();
        InstructionSetting::query()->delete();

        $this->seed();

        $this->assertDatabaseCount('instruction_fields', 7);
        $this->assertDatabaseCount('instruction_settings', 1);

        $level = InstructionField::where('field_key', 'level')->firstOrFail();
        $this->assertSame(
            ['Basic', 'Pro', 'High End', 'Extra', 'Photo Manipulations & Restorations'],
            array_column($level->options, 'label'),
        );
        $this->assertSame(
            [2.5, 6.0, 12.0, 12.0, 30.0],
            array_map('floatval', array_column($level->options, 'price_usd')),
        );
        $this->assertSame('per_image', $level->options[0]['billing_unit']);

        $formats = InstructionField::where('field_key', 'formats')->firstOrFail();
        $this->assertSame('JPG (High Res)', $formats->options[0]['label']);
        $this->assertTrue($formats->options[0]['included']);
        $this->assertSame('PSD (with layers)', $formats->options[1]['label']);
        $this->assertSame(2, $formats->options[1]['multiplier']);

        $level->update(['label' => 'Custom service levels']);
        $this->seed();

        $this->assertDatabaseCount('instruction_fields', 7);
        $this->assertSame('Custom service levels', $level->fresh()->label);
    }
}
