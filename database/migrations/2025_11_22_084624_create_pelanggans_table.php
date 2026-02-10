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
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nomor_hp');
            $table->string('alamat');    
                        // Perbaikan utama disini 🔽
            $table->foreignId('wilayah_id')
                ->nullable()
                ->constrained('wilayahs')
                ->nullOnDelete(); // atau ->cascadeOnDelete();

            $table->foreignId('paket_id')
                ->nullable()
                ->constrained('pakets')
                ->nullOnDelete();        
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
