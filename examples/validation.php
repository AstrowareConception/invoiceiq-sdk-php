<?php

require_once __DIR__ . '/../vendor/autoload.php';

use InvoiceIQ\SDK\InvoiceIQClient;

/**
 * Exemple: Valider un document Factur-X existant
 */

// 1. Initialiser le client
$client = new InvoiceIQClient(
    apiKey: 'votre_cle_api_ici'
);

// 2. Chemin vers le PDF à valider
$pdfPath = __DIR__ . '/facture-a-valider.pdf';

if (!file_exists($pdfPath)) {
    die("❌ Fichier PDF introuvable: {$pdfPath}\n");
}

try {
    echo "🔍 Validation du document Factur-X en cours...\n";

    // 3. Lancer la validation
    $job = $client->validations()->validate(
        filePath: $pdfPath,
        options: [
            'referenceId' => 'VALIDATION-' . date('YmdHis'),
            'idempotencyKey' => uniqid('val-', true),
        ]
    );

    echo "✅ Validation créée: {$job->id}\n";

    // 4. Attendre le résultat
    $maxAttempts = 15;
    $attempt = 0;

    while ($job->isPending() && $attempt < $maxAttempts) {
        echo "⏳ Analyse en cours...\n";
        sleep(1);
        $job = $client->validations()->get($job->id);
        $attempt++;
    }

    // 5. Afficher le résultat
    if ($job->isCompleted()) {
        echo "✅ Validation terminée !\n\n";

        // Récupérer le rapport détaillé
        $report = $client->validations()->getReport($job->id);

        echo "📊 Résultats de la validation:\n";
        echo "   Status: {$report['status']}\n";
        echo "   Profil détecté: " . ($report['profile'] ?? 'Non détecté') . "\n";
        echo "   Score: " . ($report['score'] ?? 'N/A') . "/100\n";

        if (isset($report['isValid']) && $report['isValid']) {
            echo "   ✅ Document conforme au standard Factur-X\n";
        } else {
            echo "   ⚠️  Document non conforme\n";
        }

        // Afficher les erreurs détectées
        if (!empty($report['errors'])) {
            echo "\n❌ Erreurs détectées:\n";
            foreach ($report['errors'] as $error) {
                echo "   - [{$error['severity']}] {$error['message']}\n";
                if (isset($error['code'])) {
                    echo "     Code: {$error['code']}\n";
                }
            }
        }

        // Afficher les avertissements
        if (!empty($report['warnings'])) {
            echo "\n⚠️  Avertissements:\n";
            foreach ($report['warnings'] as $warning) {
                echo "   - {$warning['message']}\n";
            }
        }

        // Suggestions d'amélioration
        if (!empty($report['suggestions'])) {
            echo "\n💡 Suggestions:\n";
            foreach ($report['suggestions'] as $suggestion) {
                echo "   - {$suggestion}\n";
            }
        }

    } elseif ($job->isFailed()) {
        echo "❌ Échec de la validation: {$job->error}\n";
    }

    // 6. Lister les validations récentes (optionnel)
    echo "\n📋 Dernières validations:\n";
    $recentValidations = $client->validations()->list([
        'page' => 0,
        'limit' => 5,
    ]);

    if (isset($recentValidations['items'])) {
        foreach ($recentValidations['items'] as $validation) {
            echo "   - {$validation['id']} - {$validation['status']} - {$validation['createdAt']}\n";
        }
    }

} catch (\InvoiceIQ\SDK\Exceptions\InvoiceIQException $e) {
    echo "❌ Erreur API: {$e->getMessage()}\n";
    print_r($e->getResponseData());
} catch (\Exception $e) {
    echo "❌ Erreur: {$e->getMessage()}\n";
}
