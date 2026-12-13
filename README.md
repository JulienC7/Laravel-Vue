# App Music - TD Clé API

Projet du cours Laravel / VueJS (IIM). C'est une petite appli de musique : on peut ajouter des musiques avec leur pochette, les écouter, les modifier, et chaque utilisateur a des playlists.

Le TD consistait à ajouter des clés API pour que les utilisateurs puissent récupérer leurs playlists en JSON depuis une autre application.

Stack : Laravel 13, Jetstream (Inertia + Vue 3), Tailwind, SQLite.

## Installation

```
git clone https://github.com/JulienC7/Laravel-Vue.git
cd Laravel-Vue
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Le site tourne ensuite sur http://localhost:8000.

Le seed crée un compte de test (`test@example.com` / `password`), 50 musiques et quelques playlists par utilisateur.

## Ce qui a été fait pour le TD

- Table `api_keys` (id, uuid, user_id, name, key, timestamps) et modèle `ApiKey`.
- Page "Clés API" dans le dashboard (lien dans le menu en haut) : liste des clés, création, changement du nom, suppression. Un utilisateur ne voit et ne peut modifier que ses propres clés (policy `ApiKeyPolicy`).
- Route `GET /api/playlists` qui renvoie les playlists de l'utilisateur avec leurs musiques.
- Middleware `EnsureValidApiKey` sur cette route : il lit le header `x-api-key`, cherche la clé correspondante et connecte son propriétaire pour la requête. Sans header ou avec une mauvaise clé, l'API répond en 401.
- Bonus : la clé est stockée hashée (sha256) dans la base. Elle n'est affichée qu'une seule fois, juste après la création. Si on la perd, il faut en créer une nouvelle.

Pour que la route API ait quelque chose à renvoyer, j'ai aussi ajouté les playlists : table `playlists`, table pivot `playlist_track` (avec un `play_count`) et les relations entre User, Playlist et Track.

## Tester l'API

1. Se connecter, aller dans "Clés API" et créer une clé.
2. Copier la clé affichée (elle ne sera plus visible ensuite).
3. Appeler l'API avec la clé dans le header :

```
curl -H "x-api-key: VOTRE_CLE" http://localhost:8000/api/playlists
```

Sous PowerShell, utiliser `curl.exe` au lieu de `curl`.

Exemple de réponse :

```json
{
    "data": [
        {
            "slug": "ma-playlist-x8k2pq",
            "title": "Ma playlist",
            "created_at": "2026-12-13T18:20:00.000000Z",
            "updated_at": "2026-12-13T18:20:00.000000Z",
            "tracks": [
                {
                    "uuid": "trk-0e89966a-1c28-4ffd-9ba9-d33fa663ebfc",
                    "title": "Titre de la musique",
                    "artist": "Nom de l'artiste",
                    "music_url": "http://localhost:8000/storage/tracks/musics/....mp3",
                    "image_url": "http://localhost:8000/storage/tracks/images/....jpg",
                    "plays_count": 5507,
                    "play_count": 119
                }
            ]
        }
    ]
}
```

## Tests

```
php artisan test
```

Les tests utilisent une base SQLite en mémoire, donc ils ne touchent pas à la base de dev. Les fichiers liés au TD :

- `tests/Feature/ApiKeyModelTest.php`
- `tests/Feature/ApiKeyCrudTest.php`
- `tests/Feature/ApiPlaylistsTest.php`

## Fichiers principaux

- `app/Models/ApiKey.php`, `app/Models/Playlist.php`
- `app/Http/Controllers/ApiKeyController.php`
- `app/Http/Controllers/Api/PlaylistController.php`
- `app/Http/Middleware/EnsureValidApiKey.php`
- `app/Http/Resources/PlaylistResource.php`, `TrackResource.php`
- `resources/js/Pages/ApiKeys/`
- `routes/web.php`, `routes/api.php`
