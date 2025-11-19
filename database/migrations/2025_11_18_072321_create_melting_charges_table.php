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
        Schema::create('melting_charges', function (Blueprint $table) {
            $table->id();

            // Dari Card "Info Utama"
            $table->date('process_date');
            $table->string('shift', 10)->nullable();
            $table->string('operator')->nullable();
            $table->string('furnance')->nullable();
            $table->string('jenis_charge')->nullable();

            // Dari Tab "Jenis RS"
            $table->decimal('agari', 10, 2)->default(0);
            $table->decimal('ngprod', 10, 2)->default(0);
            $table->decimal('rs_ace', 10, 2)->default(0);

            // Dari Tab "KG Steel Scrap"
            $table->decimal('chd', 10, 2)->default(0);
            $table->decimal('itf', 10, 2)->default(0);
            $table->decimal('ngchd', 10, 2)->default(0);
            $table->decimal('shredded', 10, 2)->default(0);
            $table->decimal('shredded_yamanaka', 10, 2)->default(0);
            $table->decimal('ssgm', 10, 2)->default(0);
            $table->decimal('sslokal', 10, 2)->default(0);
            $table->decimal('yamanaka', 10, 2)->default(0);

            // Dari Tab "KG RS"
            $table->decimal('brc', 10, 2)->default(0);
            $table->decimal('gatting', 10, 2)->default(0);
            $table->decimal('ingot', 10, 2)->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('melting_charges');
    }
};