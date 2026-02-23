<?php

require_once __DIR__ . '/../vendor/autoload.php';

use InvoiceIQ\SDK\InvoiceIQClient;
use InvoiceIQ\SDK\Builder\InvoiceBuilder;
use InvoiceIQ\SDK\Builder\PartyBuilder;
use InvoiceIQ\SDK\DTO\InvoiceLine;

/**
 * Exemple: Transformer un PDF existant en Factur-X
 *
 * Ce scénario est utile si vous avez déjà un PDF de facture
 * et que vous voulez y ajouter les métadonnées XML Factur-X
 */

// 1. Initialiser le client
$client = new InvoiceIQClient(
    apiKey: 'votre_cle_api_ici'
);

// 2. Chemin vers votre PDF existant
$pdfPath = __DIR__ . '/invoice-original.pdf';

if (!file_exists($pdfPath)) {
    die("❌ Fichier PDF introuvable: {$pdfPath}\n");
}

// 3. Construire les métadonnées de la facture
$seller = PartyBuilder::create()
    ->setName('InvoiceLabs SAS')
    ->setRegistrationId('12345678900012')
    ->setVatId('FR12123456789')
    ->setCountryCode('FR')
    ->setAddressDetails(
        line1: '10 Rue de la Paix',
        city: 'Paris',
        postCode: '75001',
        countryCode: 'FR'
    )
    ->build();

$buyer = PartyBuilder::create()
    ->setName('Client Exemple')
    ->setCountryCode('FR')
    ->setAddressDetails(
        line1: '5 Avenue des Champs-Élysées',
        city: 'Paris',
        postCode: '75008',
        countryCode: 'FR'
    )
    ->build();

$invoice = InvoiceBuilder::create()
    ->setInvoiceNumber('INV-2024-0042')
    ->setIssueDate('2024-02-22')
    ->setSeller($seller)
    ->setBuyer($buyer)
    ->addLine(new InvoiceLine(
        id: '1',
        name: 'Abonnement Service Cloud',
        quantity: 1.0,
        netPrice: 100.0,
        totalAmount: 100.0,
        taxRate: 20.0
    ))
    ->addLine(new InvoiceLine(
        id: '2',
        name: 'Frais de mise en service',
        quantity: 1.0,
        netPrice: 25.0,
        totalAmount: 25.0,
        taxRate: 20.0
    ))
    ->autoCalculateTotals()
    ->build();

// 4. Transformer le PDF en Factur-X
try {
    echo "🚀 Transformation du PDF en Factur-X...\n";

    $job = $client->transformations()->transform(
        filePath: $pdfPath,
        metadata: $invoice,
        options: [
            'idempotencyKey' => uniqid('transform-', true),
        ]
    );

    echo "✅ Job créé: {$job->id}\n";

    // 5. Attendre la fin du traitement
    $maxAttempts = 20;
    $attempt = 0;

    while ($job->isPending() && $attempt < $maxAttempts) {
        echo "⏳ Traitement en cours...\n";
        sleep(2);
        $job = $client->transformations()->get($job->id);
        $attempt++;
    }

    // 6. Récupérer le résultat
    if ($job->isCompleted()) {
        echo "✅ Transformation réussie !\n";
        echo "   URL: {$job->downloadUrl}\n";

        // Télécharger le PDF Factur-X
        $facturxContent = file_get_contents($job->downloadUrl);
        $outputPath = __DIR__ . '/invoice-facturx.pdf';
        file_put_contents($outputPath, $facturxContent);
        echo "   📄 Fichier sauvegardé: {$outputPath}\n";

        // Afficher le rapport de compatibilité
        if ($job->reportDownloadUrl) {
            $report = json_decode(file_get_contents($job->reportDownloadUrl), true);
            echo "\n📊 Rapport de compatibilité:\n";
            echo "   Score: {$report['finalScore']}/100\n";
            echo "   Profil: {$report['profile']}\n";

            if (!empty($report['issues'])) {
                echo "   ⚠️  Problèmes détectés:\n";
                foreach ($report['issues'] as $issue) {
                    echo "      - {$issue['message']} ({$issue['code']})\n";
                }
            }
        }

    } elseif ($job->isFailed()) {
        echo "❌ Échec: {$job->error}\n";
    }

} catch (\InvoiceIQ\SDK\Exceptions\InvoiceIQException $e) {
    echo "❌ Erreur: {$e->getMessage()}\n";
}
