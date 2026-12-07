<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('client_infos', function (Blueprint $table) {
            $table->id();

            // Client Details
            $table->string('lead_name');
            $table->string('spouse_name')->nullable();
            $table->string('event_type');

            // Scheduling
            $table->date('capture_date');

            // Package
            $table->string('package');

            // Photos
            $table->string('photo_path')->nullable();
            $table->text('photo_link')->nullable();

            // Notes
            $table->text('editor_note')->nullable();

            // NEW: Services Included (multiple values → JSON array)
            $table->json('services_included')->nullable();

            // NEW: Complementary Services (multiple values → JSON array)
            $table->json('complementary_services')->nullable();

         
            $table->string('keycloak_user_id')->nullable()->index();

            $table->timestamps();
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_infos');
    }
};