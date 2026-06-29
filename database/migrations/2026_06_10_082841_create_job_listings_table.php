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
        Schema::create('job_listings', function (Blueprint $table) {
        $table->id();
        $table->text('job_id'); 
        
        // Categorization & Search
        $table->string('category',100)->index(); // e.g., 'IT & Software'
        $table->string('title',100)->index();
        $table->string('company_name',100)->nullable()->index();
        $table->string('location',100)->nullable()->index();
        
        // Details
        $table->string('salary',100 )->nullable();
        $table->string('schedule_type',100)->nullable();
        $table->longText('description')->nullable();
        $table->string('source_board',100)->nullable();
        
        // JSON Data for multiple apply links
        $table->json('apply_options')->nullable(); 
        $table->text('thumbnail')->nullable();
        
        $table->string('posted_at_text')->nullable(); 
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
