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
        Schema::create('task_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('color')->default('gray');
            $table->integer('order')->default(0);
            $table->boolean('is_default')->default(false); // For "Todo"
            $table->boolean('is_done')->default(false); // For "Done" behavior
            $table->timestamps();
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('status_id')->nullable()->constrained('task_statuses')->nullOnDelete();
            $table->integer('order')->default(0);
            $table->integer('time_estimate')->nullable(); // In minutes
            $table->integer('time_spent')->default(0); // In minutes
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('icon')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('icon');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropColumn(['status_id', 'order', 'time_estimate', 'time_spent']);
        });

        Schema::dropIfExists('task_statuses');
    }
};
