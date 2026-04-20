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
        Schema::create('loan_payments', function (Blueprint $table) {
            $table->id();

            // Relation avec le prêt associé (suppression en cascade si le prêt est supprimé)
            $table->foreignId('loan_id')
                ->constrained('loans')
                ->onDelete('cascade')
                ->comment('Clé étrangère vers la table loans');

            // Montant du versement
            $table->decimal('amount_paid', 15, 2)
                ->comment('Montant du remboursement effectué en XOF');

            // Date du paiement
            $table->date('payment_date')
                ->comment('Date effective du versement (jour où l\'argent a été donné)');

            // Notes optionnelles
            $table->text('notes')
                ->nullable()
                ->comment('Informations complémentaires : mode de paiement, référence, observation');

            $table->timestamps();


            // Commentaire global de la table
            $table->comment('Historique des remboursements effectués sur les prêts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_payments');
    }
};
