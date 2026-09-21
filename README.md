# SAE 5.01 - Chasse aux trésors

## Auteurs

- Betry Eliott (betr0003)
- Denoyelle Thomas (deno0021)
- Lor Anthony (lor0041)
- Lyfoung Constantin (lyfo0002)
- Gerardin Raphaël (gera0109)

## Installation / Configuration

1. Cloner le projet :

```
git clone https://iut-info.univ-reims.fr/gitlab/lor0041/sae5-01-back.git
```

2. Installer les dépendances :

```
composer install
```

3. Lancer les conteneurs :

```
docker compose up -d
```

## Scripts

- `composer start` : Lance le serveur web symfony
- `composer test` : Lance les tests (PHP CS Fixer, Twig CS Fixer, YAML linting, PHPStan, Codeception)
- `composer fix` : Corrige les erreurs de code avec PHP CS Fixer

 
