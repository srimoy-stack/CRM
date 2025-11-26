<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->string('email', 255)->index();
            $table->boolean('is_primary')->default(false)->index();

            // Who added this email (audit)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->unique(['contact_id', 'email'], 'contact_email_unique');
        });

        // Add index specifically to accelerate searches by email
        // Laravel's ->index above is enough; add additional composite if needed.
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_emails');
    }
};
