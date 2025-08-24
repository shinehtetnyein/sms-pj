<?php

use App\Models\ClassType;
use App\Models\UnitOwner;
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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->integer('unit_no');
            $table->string('unit_title');
            $table->string('unit_code');
            $table->text('credit');
            $table->text('level');
            $table->text('description');
            $table->foreignIdFor(ClassType::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(UnitOwner::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
