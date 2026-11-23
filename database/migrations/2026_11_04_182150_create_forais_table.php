<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('forals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('created_user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('edited_user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade');
            $table->foreignId('issuer_id')
                ->constrained('issuers')
                ->cascadeOnDelete();
            $table->foreignId('locality_id')
                ->constrained('localities')
                ->cascadeOnDelete();

            $table->string('source')->nullable();
            $table->integer('volume')->nullable();
            $table->integer('item')->nullable();
            $table->integer('page')->nullable();
            $table->string('title')->nullable();
            $table->string('date')->nullable();
            $table->integer('year')->nullable();
            $table->text('handwritten_source')->nullable();
            $table->text('summary')->nullable();
            $table->longText('transcription')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forals');
    }
};
