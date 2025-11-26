<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id(); // bigIncrements
            $table->string('name', 255)->index();
            $table->string('primary_email', 255)->nullable()->index();
            $table->string('primary_phone', 50)->nullable()->index();
            $table->enum('gender', ['male','female','other'])->nullable()->index();

            // Mark merged contacts -> points to master contact (self FK)
            $table->foreignId('merged_to_id')
                ->nullable()
                ->constrained('contacts')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            // Active flag (soft business logic)
            $table->boolean('is_active')->default(true)->index();

            // Optional audit fields (who created/updated)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes(); // preserves record for audit
        });

        // Add a fulltext index on name and primary_email for faster search (MySQL 5.6+ / MariaDB)
        // If your DB doesn't support fulltext on InnoDB, skip or convert accordingly.
        // DB::statement('ALTER TABLE contacts ADD FULLTEXT fulltext_name_email (name, primary_email)');
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            // drop foreign keys if exist — Laravel handles on drop
        });
        Schema::dropIfExists('contacts');
    }
};
