<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->unsignedBigInteger('category_id');
            $table->year('release_year');
            $table->integer('duration');      
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('thumbnail_url');
            $table->timestamps();    
            $table->softDeletes();        
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
