





<?php

use App\Domain\Vacancies\Models\Vacancy;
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
        Schema::create('cvs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Vacancy::class)
                ->index()
                ->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('fio');
            $table->string('email')->unique();
            $table->string('whatsapp')->unique()->nullable();
            $table->string('phone');
            $table->string('birthday');
            $table->string('sex');
            $table->text('description')->nullable();
            $table->string('file')->nullable()->comment('rezyume fayl');
            $table->string('path')->nullable()->comment('rezyume fayl urli');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cvs');
    }
};
