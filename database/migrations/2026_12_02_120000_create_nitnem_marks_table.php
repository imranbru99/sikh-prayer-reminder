<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nitnem_marks', function (Blueprint $table) {
            $table->id();
            $table->string('bani_label');
            $table->date('kept_on')->nullable();
            $table->string('bani_name');
            $table->boolean('finished')->default(false);
            $table->string('place_name');
            $table->unsignedInteger('minutes')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nitnem_marks');
    }
};
