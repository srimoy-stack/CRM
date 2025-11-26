<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_field_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150); // human readable
            $table->string('key', 150)->unique(); // machine key, slug style
            $table->string('field_type', 50)->default('text'); // text, number, date, select, file, etc.
            $table->json('metadata')->nullable(); // options, validation rules, select choices, placeholder etc.
            $table->boolean('is_required')->default(false);
            $table->boolean('is_visible')->default(true);

            // Admin/audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });

        // Index metadata if you will query JSON - left off for now as it's rarely needed.
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_field_definitions');
    }
};
