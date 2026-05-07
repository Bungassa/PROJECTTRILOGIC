<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $group) {
            $group->id();
            $group->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $group->string('activity');
            $group->string('url');
            $group->string('method');
            $group->string('ip_address')->nullable();
            $group->string('user_agent')->nullable();
            $group->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
