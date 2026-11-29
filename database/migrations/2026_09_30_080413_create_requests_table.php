<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the table that stores submitted service requests.
     */
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            // Snapshot requester details so the record survives later profile edits.
            $table->string('requester_name', 100);
            $table->string('requester_email', 255);
            $table->string('item_name', 150);
            $table->unsignedInteger('quantity');
            $table->text('purpose');
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Remove the table when this migration is rolled back.
        Schema::dropIfExists('requests');
    }
};
