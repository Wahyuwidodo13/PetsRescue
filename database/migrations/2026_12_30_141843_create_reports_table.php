
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // Relasi dengan pengguna
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Informasi laporan
            $table->string('title');
            $table->text('description');

            // Informasi hewan
            $table->string('animal_type');
            $table->string('animal_name')->nullable();
            $table->string('color')->nullable();
            $table->string('condition');

            // Lokasi laporan
            $table->string('location_name');
            $table->text('address');
            $table->string('city');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Status verifikasi
            $table->string('verification_status')
                ->default('menunggu');

            // Status penanganan
            $table->string('handling_status')
                ->default('perlu_penanganan');

            $table->timestamps();

            $table->index([
                'verification_status',
                'handling_status'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
