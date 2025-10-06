<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('admin__employees', function (Blueprint $table) {
            $table->id();
            $table->string('a_e_id')->unique();
            $table->string('name');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('password');
            $table->enum('position', ['admin', 'employee']);
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin__employees');
    }
};