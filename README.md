# SAE 5.01 - Treasure Hunt

## Authors

| Name               | login     |
|--------------------|-----------|
| Betry Eliott       | betr0003  |
| Denoyelle Thomas   | deno0021  |
| Lor Anthony        | lor0041   |
| Lyfoung Constantin | lyfo0002  |
| Gerardin Raphaël   | gera0109  |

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

4. Creation of the database :

```
composer db
```

## Scripts

- `composer start` : Start the Symfony web server.
- `composer test` : Runs the tests (PHP CS Fixer, Twig CS Fixer, YAML linting, PHPStan, Codeception)
- `composer fix` : Fix code errors with PHP CS Fixer
- `composer jwt` : Generate a JWT key pair for authentication

## Examples of users

| Email            | Password      |
|------------------|---------------|
| user@user.com    | test          |
| admin@admin.com  | test          |


## Application features

When you're logged in, you can: 
- change your profile (avatar, firstname, lastname, email, password)
- see details and search a user in the list of users ("Utilisateurs")
- join or create a team
- see details and search a team in the list of teams ("Equipes")
- delete a team where you're a owner
- create a treasure hunt if you're in a team with multiple choices riddles, text-field riddle and qrcode riddle.
