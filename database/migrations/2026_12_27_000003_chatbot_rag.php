<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chatbot_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('source_type', 32)->default('upload'); // 'upload' | 'cms'
            $table->string('file_name')->nullable();
            $table->timestamps();
        });

        Schema::create('chatbot_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('chatbot_documents')->cascadeOnDelete();
            $table->unsignedInteger('chunk_index')->default(0);
            $table->longText('content');
            $table->json('embedding')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('chatbot_conversations', function (Blueprint $table) {
            $table->id();
            $table->uuid('conversation_id')->unique();
            $table->timestamps();
        });

        Schema::create('chatbot_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('chatbot_conversations')->cascadeOnDelete();
            $table->string('role', 20); // 'user' | 'assistant'
            $table->text('content');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_messages');
        Schema::dropIfExists('chatbot_conversations');
        Schema::dropIfExists('chatbot_chunks');
        Schema::dropIfExists('chatbot_documents');
    }
};
