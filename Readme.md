# Formapro
## Installation

````
git clone [https://adresse_du_repo]
cd formapro
-- Adapter le contenu suivant avec vos identifiants locaux de connexion à votre DB
echo DATABASE_URL="postgresql://app:!ChangeMe!@127.0.0.1:5432/formapro?serverVersion=16&charset=utf8" > .env.dev.local
composer install
php bin/console doctrine:migration:migrate
````
