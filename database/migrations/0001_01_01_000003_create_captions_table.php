<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('captions', function (Blueprint $table) {
            $table->id();
            $table->text('input');   // simpan inputan user (JSON)
            $table->text('output');  // hasil caption dari AI
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('captions');
    }
};
