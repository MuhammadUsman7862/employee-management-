<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();

            // CASCADE: documents are deleted when the employee row is permanently deleted.
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();

            $table->enum('document_type', [
                'cnic', 'passport', 'resume', 'contract', 'degree', 'certificate', 'other',
            ]);
            $table->string('title', 150);
            $table->string('file_path')->unique();
            $table->string('original_name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size'); // bytes
            $table->date('issued_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['employee_id', 'document_type']);
            $table->index('expiry_date');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_documents');
    }
};
