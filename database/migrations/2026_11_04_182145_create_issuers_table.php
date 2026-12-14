<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issuers', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->enum('type', [
                'Condes de Portucale',
                'Reis de Portugal',
                'Nobreza',
                'Clero',
                'Ordens Militares',
            ])->default('Reis de Portugal');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issuers');
    }
};
