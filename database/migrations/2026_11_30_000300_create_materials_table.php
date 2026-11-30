<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Catalogue du matériel conseillé, au prix public.
 *
 * Il alimente le simulateur de devis : le client voit le matériel suggéré,
 * son prix public et où l'acheter. Le service ne vend pas de matériel et ne
 * prend aucune marge dessus : ces prix sont ceux du vendeur.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('category', 40);
            $table->string('reference', 150)->nullable();
            // Prix public en centimes, toutes taxes comprises.
            $table->unsignedInteger('price_cents');
            $table->string('unit', 40)->default('pièce');
            $table->string('supplier', 100)->nullable();
            $table->string('purchase_url', 500)->nullable();
            // Date à laquelle le prix a été constaté chez le vendeur.
            $table->date('checked_on');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
