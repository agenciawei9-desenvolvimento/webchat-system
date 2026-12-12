<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flow_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flow_step_id')->constrained('flow_steps')->cascadeOnDelete();
            $table->string('label');
            $table->foreignId('next_step_id')->nullable()->constrained('flow_steps')->nullOnDelete();
            $table->text('result_message')->nullable(); // optional message shown when this option is chosen
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('flow_options'); }
};
