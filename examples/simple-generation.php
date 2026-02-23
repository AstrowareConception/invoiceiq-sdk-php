<?php

require_once __DIR__ . '/../vendor/autoload.php';

use InvoiceIQ\SDK\InvoiceIQClient;
use InvoiceIQ\SDK\Builder\InvoiceBuilder;
use InvoiceIQ\SDK\Builder\PartyBuilder;
use InvoiceIQ\SDK\DTO\InvoiceLine;
use InvoiceIQ\SDK\DTO\RenderingOptions;
use InvoiceIQ\SDK\DTO\Logo;
use InvoiceIQ\SDK\DTO\Footer;

// 1. Initialiser le client avec votre clé API
$client = new InvoiceIQClient(
    baseUrl: 'https://api.invoiceiq.fr',
    apiKey: 'votre_cle_api_ici'
);

// 2. Construire le vendeur (votre entreprise)
$seller = PartyBuilder::create()
    ->setName('Ma Société SAS')
    ->setRegistrationId('12345678900012')
    ->setVatId('FR12345678901')
    ->setCountryCode('FR')
    ->setAddressDetails(
        line1: '10 Rue de la Paix',
        city: 'Paris',
        postCode: '75001',
        countryCode: 'FR'
    )
    ->setEmail('contact@masociete.fr')
    ->build();

// 3. Construire l'acheteur (votre client)
$buyer = PartyBuilder::create()
    ->setName('Client SAS')
    ->setRegistrationId('98765432100056')
    ->setCountryCode('FR')
    ->setAddressDetails(
        line1: '500 Boulevard de la Croisette',
        city: 'Cannes',
        postCode: '06400',
        countryCode: 'FR'
    )
    ->build();

// 4. Créer les lignes de facture
$lines = [
    new InvoiceLine(
        id: '1',
        name: 'Abonnement Premium SaaS',
        description: 'Accès plateforme pour 25 utilisateurs',
        quantity: 1.0,
        netPrice: 4500.0,
        totalAmount: 4500.0,
        taxRate: 20.0,
        unitCode: 'C62'
    ),
    new InvoiceLine(
        id: '2',
        name: 'Support technique',
        description: 'Support prioritaire 24/7',
        quantity: 1.0,
        netPrice: 500.0,
        totalAmount: 500.0,
        taxRate: 20.0,
        unitCode: 'C62'
    ),
];

// 5. Configurer les options de rendu (optionnel)
$rendering = new RenderingOptions(
    template: 'classic-01',
    font: 'Helvetica',
    primaryColor: '#1e293b',
    accentColor: '#3b82f6',
    logo: new Logo(
        url: 'https://example.com/logo.png',
        width: 150,
        align: 'left'
    ),
    footer: new Footer(
        extraText: 'Ma Société SAS - SIRET 123 456 789 00012 - RCS Paris',
        showPageNumbers: true
    ),
    notes: 'Merci pour votre confiance !',
    locale: 'fr-FR'
);

// 6. Construire la facture complète
$invoice = InvoiceBuilder::create()
    ->setInvoiceNumber('F-2024-' . date('md') . '-001')
    ->setIssueDate(date('Y-m-d'))
    ->setDueDate(date('Y-m-d', strtotime('+30 days')))
    ->setCurrency('EUR')
    ->setSeller($seller)
    ->setBuyer($buyer)
    ->addLines($lines)
    ->setRendering($rendering)
    ->autoCalculateTotals() // Calcule automatiquement les totaux et taxes
    ->build();

// 7. Générer la facture Factur-X
try {
    echo "🚀 Génération de la facture en cours...\n";

    $job = $client->generations()->generate($invoice, [
        'idempotencyKey' => uniqid('invoice-', true),
    ]);

    echo "✅ Job créé avec succès !\n";
    echo "   ID: {$job->id}\n";
    echo "   Status: {$job->status}\n";

    // 8. Attendre que le job soit terminé (polling)
    $maxAttempts = 30;
    $attempt = 0;

    while ($job->isPending() && $attempt < $maxAttempts) {
        echo "⏳ Traitement en cours... (tentative {$attempt}/{$maxAttempts})\n";
        sleep(2);
        $job = $client->generations()->get($job->id);
        $attempt++;
    }

    // 9. Récupérer le résultat
    if ($job->isCompleted()) {
        echo "✅ Facture générée avec succès !\n";
        echo "   URL de téléchargement: {$job->downloadUrl}\n";

        if ($job->reportDownloadUrl) {
            echo "   Rapport de qualité: {$job->reportDownloadUrl}\n";
        }

        // Télécharger le PDF
        $pdfContent = file_get_contents($job->downloadUrl);
        $outputPath = __DIR__ . '/facture-' . $invoice->invoiceNumber . '.pdf';
        file_put_contents($outputPath, $pdfContent);
        echo "   📄 Fichier sauvegardé: {$outputPath}\n";

    } elseif ($job->isFailed()) {
        echo "❌ Échec de la génération: {$job->error}\n";
    } else {
        echo "⚠️  Timeout: Le traitement prend trop de temps\n";
    }

} catch (\InvoiceIQ\SDK\Exceptions\InsufficientCreditsException $e) {
    echo "❌ Crédits insuffisants: {$e->getMessage()}\n";
} catch (\InvoiceIQ\SDK\Exceptions\InvoiceIQException $e) {
    echo "❌ Erreur API: {$e->getMessage()}\n";
    print_r($e->getResponseData());
} catch (\Exception $e) {
    echo "❌ Erreur: {$e->getMessage()}\n";
}
