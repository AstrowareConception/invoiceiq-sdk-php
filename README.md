# InvoiceIQ SDK PHP

SDK PHP officiel pour l'API InvoiceIQ - Validation, transformation et génération de factures électroniques Factur-X conformes.

## 🚀 Installation

```bash
composer require invoiceiq/sdk-php
```

## 📋 Prérequis

- PHP 8.1 ou supérieur
- Extension `ext-json`
- Compte InvoiceIQ avec clé API (inscription sur [invoiceiq.fr](https://invoiceiq.fr))

## 🔑 Authentification

Le SDK supporte deux méthodes d'authentification :

### 1. Clé API (recommandé pour serveur à serveur)

```php
use InvoiceIQ\SDK\InvoiceIQClient;

$client = new InvoiceIQClient(
    apiKey: 'votre_cle_api'
);
```

### 2. Token Bearer JWT

```php
$client = new InvoiceIQClient(
    bearerToken: 'votre_token_jwt'
);
```

## 📦 Services disponibles

### 1. Génération de factures Factur-X

Créez une facture complète (PDF + XML Factur-X) à partir de données structurées.

```php
use InvoiceIQ\SDK\Builder\InvoiceBuilder;
use InvoiceIQ\SDK\Builder\PartyBuilder;
use InvoiceIQ\SDK\DTO\InvoiceLine;

// Construire le vendeur
$seller = PartyBuilder::create()
    ->setName('Ma Société SAS')
    ->setVatId('FR12345678901')
    ->setCountryCode('FR')
    ->setAddressDetails(
        line1: '10 Rue de la Paix',
        city: 'Paris',
        postCode: '75001',
        countryCode: 'FR'
    )
    ->build();

// Construire l'acheteur
$buyer = PartyBuilder::create()
    ->setName('Client SAS')
    ->setCountryCode('FR')
    ->build();

// Créer la facture
$invoice = InvoiceBuilder::create()
    ->setInvoiceNumber('F-2024-001')
    ->setIssueDate(date('Y-m-d'))
    ->setSeller($seller)
    ->setBuyer($buyer)
    ->addLine(new InvoiceLine(
        name: 'Service Premium',
        quantity: 1.0,
        netPrice: 1000.0,
        totalAmount: 1000.0,
        taxRate: 20.0
    ))
    ->autoCalculateTotals()
    ->build();

// Générer le Factur-X
$job = $client->generations()->generate($invoice);

// Attendre la fin du traitement
while ($job->isPending()) {
    sleep(2);
    $job = $client->generations()->get($job->id);
}

if ($job->isCompleted()) {
    // Télécharger le PDF
    $pdfContent = file_get_contents($job->downloadUrl);
    file_put_contents('facture.pdf', $pdfContent);
}
```

### 2. Transformation PDF → Factur-X

Transformez un PDF existant en document Factur-X en y ajoutant les métadonnées XML.

```php
$invoice = InvoiceBuilder::create()
    ->setInvoiceNumber('INV-2024-001')
    ->setIssueDate('2024-02-22')
    ->setSeller($seller)
    ->setBuyer($buyer)
    ->addLine($line)
    ->autoCalculateTotals()
    ->build();

$job = $client->transformations()->transform(
    filePath: '/path/to/invoice.pdf',
    metadata: $invoice
);
```

### 3. Validation de documents

Validez la conformité d'un document Factur-X existant.

```php
$job = $client->validations()->validate('/path/to/facturx.pdf');

// Récupérer le rapport de validation
$report = $client->validations()->getReport($job->id);

echo "Score: {$report['finalScore']}/100\n";
echo "Profil: {$report['profile']}\n";

foreach ($report['issues'] as $issue) {
    echo "- {$issue['message']}\n";
}
```

### 4. Correction automatique

Réparez automatiquement un document Factur-X non conforme.

```php
$job = $client->corrections()->correct(
    filePath: '/path/to/invalid-facturx.pdf',
    mode: 'auto'
);
```

## 🎨 Options de rendu

Personnalisez l'apparence de vos factures générées :

```php
use InvoiceIQ\SDK\DTO\RenderingOptions;
use InvoiceIQ\SDK\DTO\Logo;
use InvoiceIQ\SDK\DTO\Footer;

$rendering = new RenderingOptions(
    template: 'classic-01',
    font: 'Helvetica',
    primaryColor: '#1e293b',
    accentColor: '#3b82f6',
    logo: new Logo(
        url: 'https://example.com/logo.png',
        width: 150
    ),
    footer: new Footer(
        extraText: 'SIRET 123 456 789 00012 - RCS Paris',
        showPageNumbers: true
    ),
    notes: 'Merci pour votre confiance !',
    locale: 'fr-FR'
);

$invoice = InvoiceBuilder::create()
    // ... autres champs
    ->setRendering($rendering)
    ->build();
```

## 🧪 Tests

```bash
composer test
```

## 📚 Exemples

Consultez le dossier `examples/` pour des cas d'usage complets :

- `simple-generation.php` - Génération complète d'une facture
- `transformation.php` - Transformation d'un PDF existant
- `validation.php` - Validation et analyse de conformité

## 🔄 Gestion des jobs asynchrones

Toutes les opérations retournent un objet `JobResponse` :

```php
$job = $client->generations()->generate($invoice);

// Vérifier le statut
if ($job->isPending()) {
    echo "En cours de traitement...";
}

if ($job->isCompleted()) {
    echo "URL: {$job->downloadUrl}";
}

if ($job->isFailed()) {
    echo "Erreur: {$job->error}";
}
```

## 🛡️ Gestion des erreurs

Le SDK définit des exceptions spécifiques :

```php
use InvoiceIQ\SDK\Exceptions\InsufficientCreditsException;
use InvoiceIQ\SDK\Exceptions\UnauthorizedException;
use InvoiceIQ\SDK\Exceptions\BadRequestException;

try {
    $job = $client->generations()->generate($invoice);
} catch (InsufficientCreditsException $e) {
    echo "Crédits insuffisants: {$e->getMessage()}";
} catch (UnauthorizedException $e) {
    echo "Authentification invalide";
} catch (BadRequestException $e) {
    echo "Données invalides: {$e->getMessage()}";
    print_r($e->getResponseData());
}
```

## 💰 Coûts en crédits

- **Validation** : 1 crédit
- **Transformation** : 5 crédits
- **Génération** : 10 crédits
- **Correction** : 5 crédits

## 🔗 Ressources

- [Documentation API](https://docs.invoiceiq.fr)
- [Site officiel](https://invoiceiq.fr)
- [Support](mailto:support@invoiceiq.fr)

## 📄 Licence

MIT

## 🤝 Contribution

Les contributions sont les bienvenues ! Veuillez créer une issue ou une pull request sur GitHub.
