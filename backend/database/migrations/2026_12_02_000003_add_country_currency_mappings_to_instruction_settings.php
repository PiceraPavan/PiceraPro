<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('instruction_settings')->orderBy('id')->get()->each(function (object $setting): void {
            $currencies = json_decode($setting->currencies, true);
            if (! is_array($currencies)) {
                return;
            }

            foreach ($currencies as &$currency) {
                if (! array_key_exists('countries', $currency)) {
                    $currency['countries'] = ($currency['code'] ?? null) === 'INR' ? ['IN'] : [];
                }
                if (! array_key_exists('is_default', $currency)) {
                    $currency['is_default'] = ($currency['code'] ?? null) === 'USD';
                }
            }
            unset($currency);

            DB::table('instruction_settings')
                ->where('id', $setting->id)
                ->update(['currencies' => json_encode($currencies)]);
        });
    }

    public function down(): void
    {
        DB::table('instruction_settings')->orderBy('id')->get()->each(function (object $setting): void {
            $currencies = json_decode($setting->currencies, true);
            if (! is_array($currencies)) {
                return;
            }

            foreach ($currencies as &$currency) {
                unset($currency['countries'], $currency['is_default']);
            }
            unset($currency);

            DB::table('instruction_settings')
                ->where('id', $setting->id)
                ->update(['currencies' => json_encode($currencies)]);
        });
    }
};
