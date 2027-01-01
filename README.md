# utilitytools.bd

Live site code (SPA build + PHP API) for https://utilitytools.bd
Hostinger auto-deploys from this repo (git -> Hostinger).

## Never commit
- `api/config.php` (real DB/JWT secrets) — copy `api/config.example.php` on server
- `api/data/*.sqlite`, `api/data/.jwt_secret`

## New Bangla tools (1 Jan 2027)
30 static tools in `tool/<slug>.html`, hub at `/tool/new-tools`,
rewrite rule 5b in `.htaccess`, listed in `api/sitemap.php` + `sitemap.xml`.
