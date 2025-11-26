<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merge_histories', function (Blueprint $table) {
            $table->id();

            // master contact remains active; secondary is marked merged_to_id -> master
            $table->foreignId('master_contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->foreignId('secondary_contact_id')->constrained('contacts')->cascadeOnDelete();

            // who performed the merge
            $table->foreignId('merged_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            // JSON summary describing everything that changed or was preserved.
            // This MUST be stored to guarantee "no data lost" requirement.
            $table->json('summary');

            // Optional flag if merge was an automatic/dedup action vs manual
            $table->string('source', 50)->nullable()->index();

            $table->timestamps();

            $table->index(['master_contact_id', 'secondary_contact_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merge_histories');
    }
};
