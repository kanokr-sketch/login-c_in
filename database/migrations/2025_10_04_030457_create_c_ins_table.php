<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('c_in', function (Blueprint $table) {
            $table->id(); // auto increment primary key
            $table->string('a_e_id'); // รหัสพนักงาน
            $table->timestamp('check_in')->nullable();
            $table->timestamp('check_out')->nullable();
            $table->decimal('work_hours', 5, 2)->nullable(); // จำนวนชั่วโมงทำงาน
            $table->timestamps(); // created_at / updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('c_in');
    }
};
