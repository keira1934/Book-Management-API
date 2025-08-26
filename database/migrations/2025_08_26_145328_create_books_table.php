<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('book_name', 150);
            $table->text('description');
            $table->string('author', 150);
            $table->date('published_date');
            $table->timestamps();
            
            // Unique constraint for book_name and author combination
            $table->unique(['book_name', 'author']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('books');
    }
};