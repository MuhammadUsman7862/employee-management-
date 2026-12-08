<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('designations', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100)->unique();
            $table->unsignedTinyInteger('level')->default(1); // 1 = junior ... 10 = executive
            $table->decimal('min_salary', 12, 2)->default(0);
            $table->decimal('max_salary', 12, 2)->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('level');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('designations');
    }
};
