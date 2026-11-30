<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Les demandes de devis passent par la table des demandes de partenariat.
 *
 * Un électricien ou un agriculteur laisse souvent un téléphone sans
 * adresse électronique : l'un ou l'autre suffit désormais.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partnership_requests', function (Blueprint $table): void {
            $table->string('email', 180)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('partnership_requests', function (Blueprint $table): void {
            $table->string('email', 180)->nullable(false)->change();
        });
    }
};
