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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content');
            $table->string('featured_image')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->enum('category', ['berita', 'pengumuman', 'agenda'])->default('berita');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('statistics', function (Blueprint $table) {
            $table->id();
            $table->string('group'); // penduduk, pendidikan, pekerjaan
            $table->string('key'); // laki_laki, sd, petani
            $table->string('label'); // Laki-laki, SD, Petani
            $table->integer('value')->default(0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('budget_years', function (Blueprint $table) {
            $table->id();
            $table->year('fiscal_year')->unique();
            $table->bigInteger('total_budget')->default(0);
            $table->bigInteger('absorbed_budget')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_year_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('image_path');
            $table->text('caption')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('village_info', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_info');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('budget_years');
        Schema::dropIfExists('statistics');
        Schema::dropIfExists('posts');
    }
};
