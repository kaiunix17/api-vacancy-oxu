<?php

use App\Domain\Categories\Models\Category;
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
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Category::class)
                ->index()
                ->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('title');
            $table->text('short_text');
            $table->string('job_experience')->comment('1 - har qanday tajriba, 2 - amaliyot, 3 - masofadan ishlash, 4 - pedagogik ish staji');
            $table->string('job_type')->comment('1 - to\'liq kunlik ish, 2 - vaqtinchalik, 3 - yarim kunlik');
            $table->text('requirements')->comment('talablar')->nullable();
            $table->text('tasks')->comment('vazifalar')->nullable();
            $table->string('contract_type')->comment('shartnoma turi')->nullable();
            $table->string('work_trip')->comment('ish safari')->nullable();
            $table->string('trial_period')->comment('sinov muddati')->nullable();
            $table->string('working_time')->comment('ish vaqti')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
