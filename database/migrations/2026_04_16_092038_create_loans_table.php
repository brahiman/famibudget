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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // Relation avec la famille (suppression en cascade si la famille est supprimée)
            $table->foreignId('family_id')
                ->constrained()
                ->onDelete('cascade')
                ->comment('Clé étrangère vers la table families');

            // Informations principales du prêt
            $table->string('name')
                ->comment('Nom descriptif du prêt (ex: "Prêt terrain", "Crédit banque")');

            $table->string('lender')
                ->comment('Nom du prêteur : personne physique, tontine, banque, institution');

            $table->decimal('amount', 15, 2)
                ->comment('Montant total emprunté en XOF');

            $table->decimal('interest_rate', 5, 2)
                ->nullable()
                ->comment('Taux d\'intérêt annuel en pourcentage (ex: 5.50 pour 5,5%)');

            // Dates importantes
            $table->date('loan_date')
                ->comment('Date de déblocage des fonds (réception de l\'argent)');

            $table->date('due_date')
                ->nullable()
                ->comment('Date limite de remboursement total du prêt');

            // Suivi du statut
            $table->enum('status', ['active', 'completed', 'overdue'])
                ->default('active')
                ->comment('Statut: active=en cours, completed=remboursé, overdue=en retard');

            $table->text('description')
                ->nullable()
                ->comment('Informations complémentaires sur les conditions ou l\'objet du prêt');

            $table->timestamps();

            // Index pour optimiser les requêtes fréquentes
            $table->index(['family_id', 'status']);

            // Commentaire global de la table
            $table->comment('Prêts et emprunts contractés par les familles (dettes)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
