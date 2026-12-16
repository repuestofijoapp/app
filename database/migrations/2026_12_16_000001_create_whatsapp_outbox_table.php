<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('whatsapp_outbox')) {
            Schema::create('whatsapp_outbox', function (Blueprint $table) {
                $table->id();
                $table->string('phone', 64)->index();
                $table->text('message');
                $table->string('type', 20)->default('text'); // text | image | file
                $table->json('payload')->nullable();
                $table->string('status', 20)->default('pending')->index(); // pending | processing | sent | failed
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->text('error_message')->nullable();
                $table->string('external_id', 120)->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_outbox');
    }
};
