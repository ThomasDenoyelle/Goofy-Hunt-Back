# SAE 5.01 - Treasure Hunt

## Authors

- Betry Eliott (betr0003)
- Denoyelle Thomas (deno0021)
- Lor Anthony (lor0041)
- Lyfoung Constantin (lyfo0002)
- Gerardin Raphaël (gera0109)

## Installation / Configuration

1. Clone the project :

```
git clone https://iut-info.univ-reims.fr/gitlab/lor0041/sae5-01-back.git
```

2. Install dependances :

```
composer install
```

3. Launch the docker containers :

```
docker compose up -d
```

## Scripts

- `composer start` : Start the Symfony web server.
- `composer test` : Runs the tests (PHP CS Fixer, Twig CS Fixer, YAML linting, PHPStan, Codeception)
- `composer fix` : Fix code errors with PHP CS Fixer
- `composer jwt` : Generate a JWT key pair for authentication

## Example of a user

Email : user@user.com
Password : test

 
