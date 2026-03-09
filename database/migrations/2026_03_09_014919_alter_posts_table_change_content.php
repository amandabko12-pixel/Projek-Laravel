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
        Schema::table('post', function(Blueprint $table){
            $table->string ('slug')->after('isi')->unique();
            $table->string('thubmnail')->after('slug')->nullsble();
            $table->enum('status', ['draft', 'published', 'archived'])->after('thumbnail')->default('draft');
            $table->foreignId('user_id')->after('status')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
