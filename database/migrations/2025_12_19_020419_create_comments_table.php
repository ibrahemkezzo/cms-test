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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->onDelete('cascade'); // Relation to article
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Optional: registered user
            $table->string('name'); // Guest name
            $table->string('email'); // Guest email
            $table->text('content');
            $table->boolean('is_approved')->default(false); // Pending by default
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
