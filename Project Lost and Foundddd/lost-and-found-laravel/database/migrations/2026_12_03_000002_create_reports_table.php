<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->index(); // LOST / FOUND
            $table->string('reporter_name');
            $table->string('npm', 40)->index();
            $table->string('whatsapp', 25);
            $table->string('photo_path');
            $table->text('description');
            $table->string('location');
            $table->date('occurred_at')->nullable();
            $table->string('status', 20)->default('OPENED')->index();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('expires_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
