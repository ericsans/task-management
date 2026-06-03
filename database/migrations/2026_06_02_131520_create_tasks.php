<?php

use App\Models\Task;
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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable();
            $table->string('name')->nullable();
            $table->integer('priority')->nullable();
            $table->timestamps();
        });

        /**
         * Dummy Data
         */
        Task::create(['project_id' => 1, 'name'=> 'Project #1 - Task #1', 'priority' => 1]);
        Task::create(['project_id' => 1, 'name'=> 'Project #1 - Task #2', 'priority' => 2]);
        Task::create(['project_id' => 1, 'name'=> 'Project #1 - Task #3', 'priority' => 3]);
        Task::create(['project_id' => 1, 'name'=> 'Project #1 - Task #4', 'priority' => 4]);
        Task::create(['project_id' => 1, 'name'=> 'Project #1 - Task #5', 'priority' => 5]);

        Task::create(['project_id' => 2, 'name'=> 'Project #2 - Task #1', 'priority' => 1]);
        Task::create(['project_id' => 2, 'name'=> 'Project #2 - Task #2', 'priority' => 2]);
        Task::create(['project_id' => 2, 'name'=> 'Project #2 - Task #3', 'priority' => 3]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
