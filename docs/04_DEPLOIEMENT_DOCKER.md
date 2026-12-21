# 04 — Déploiement physique : 2 machines + Docker

```
   Étudiants / Enseignants / Admin  (navigateur)
                    │  HTTP :80
                    ▼
   ┌─────────── MACHINE 1 : SERVEUR WEB (ex. 192.168.1.10) ───────────┐
   │  Docker :  nginx ──► php-fpm (Laravel 13)          │
   └──────────────────────────────┬────────────────────────────────────┘
                                  │ MySQL :3306 (autorisé uniquement depuis 192.168.1.10)
   ┌──────────────────────────────▼────────────────────────────────────┐
   │ MACHINE 2 : SERVEUR BASE DE DONNÉES (ex. 192.168.1.20)             │
   │  Docker :  mysql:8.0   (volume persistant mysql_data)              │
   └────────────────────────────────────────────────────────────────────┘
```
Les 2 machines doivent être sur le **même réseau** (switch/routeur/Wi-Fi) avec des **IP fixes**. Remplacez les IP d'exemple par les vôtres.
*Pas de 2 PC ? 2 machines virtuelles Ubuntu en mode « réseau pont (bridge) » sous VirtualBox donnent exactement la même démo.*

## Étape 0 — Préparer les 2 machines (Ubuntu Server 24.04 recommandé)
```bash
sudo apt update && sudo apt -y upgrade
sudo apt -y install ca-certificates curl git ufw
# Docker (dépôt officiel)
curl -fsSL https://get.docker.com | sudo sh
sudo usermod -aG docker $USER && newgrp docker
docker --version && docker compose version
```
IP fixe (Ubuntu, Netplan) : éditer `/etc/netplan/*.yaml` avec `addresses: [192.168.1.20/24]`, `routes`, `nameservers` puis `sudo netplan apply`. (Ou réservation DHCP dans le routeur.)

## Étape 1 — MACHINE 2 : serveur de base de données
```bash
git clone https://github.com/<compte>/examplus.git && cd examplus && git switch main
cp .env.db.example .env.db
nano .env.db                      # CHANGER les mots de passe !
docker compose -f docker-compose.db.yml up -d
docker compose -f docker-compose.db.yml ps        # doit afficher "healthy"
```
**Pare-feu (important)** — Docker contourne UFW pour les ports publiés. Autorisez MySQL uniquement depuis le serveur web :
```bash
sudo ufw allow OpenSSH && sudo ufw enable
# Règle Docker : tout refuser sur 3306 sauf l'IP du serveur web (remplacer eth0 / IP)
sudo iptables -I DOCKER-USER -i eth0 -p tcp --dport 3306 ! -s 192.168.1.10 -j DROP
sudo apt -y install iptables-persistent   # accepter d'enregistrer les règles
```
Test depuis la machine 1 (plus tard) : `nc -zv 192.168.1.20 3306` doit réussir ; depuis un autre PC il doit échouer.

## Étape 2 — MACHINE 1 : serveur web
```bash
git clone https://github.com/<compte>/examplus.git && cd examplus && git switch main
cp .env.web.example .env.web
nano .env.web          # APP_URL, DB_HOST=192.168.1.20, DB_PASSWORD identique à .env.db
# Générer la clé d'application et la coller dans APP_KEY :
docker compose -f docker-compose.web.yml build
docker compose -f docker-compose.web.yml run --rm app php artisan key:generate --show
nano .env.web          # coller la clé : APP_KEY=base64:....
docker compose -f docker-compose.web.yml up -d
docker compose -f docker-compose.web.yml exec app php artisan migrate --force
docker compose -f docker-compose.web.yml exec app php artisan db:seed --force   # données de démo (optionnel)
sudo ufw allow OpenSSH && sudo ufw allow 80/tcp && sudo ufw enable
```
Ouvrir `http://192.168.1.10` depuis un autre PC du réseau. Vérifier la santé : `http://192.168.1.10/up`.

## Étape 3 — Vérifications pour la soutenance
| Test | Commande / action |
|---|---|
| Les conteneurs tournent | `docker compose -f docker-compose.web.yml ps` |
| L'appli parle bien à la BD distante | `docker compose -f docker-compose.web.yml exec app php artisan migrate:status` |
| Les logs | `docker compose -f docker-compose.web.yml logs -f app` |
| La BD est isolée | Depuis un 3e PC : `nc -zv 192.168.1.20 3306` → échec |
| Persistance | `docker compose ... down && up -d` → les données sont toujours là (volume) |
| 100 utilisateurs (optionnel) | `sudo apt install apache2-utils && ab -n 500 -c 50 http://192.168.1.10/login` |

## Mise à jour du code
```bash
git pull && docker compose -f docker-compose.web.yml up -d --build
docker compose -f docker-compose.web.yml exec app php artisan migrate --force
```

## Sauvegarde de la base (machine 2)
```bash
docker compose -f docker-compose.db.yml exec mysql sh -c 'mysqldump -u root -p"$MYSQL_ROOT_PASSWORD" examplus' > backup_$(date +%F).sql
# automatiser : crontab -e  ->  0 2 * * * cd ~/examplus && <commande ci-dessus> 
```

## Dépannage
| Symptôme | Cause probable |
|---|---|
| `SQLSTATE[HY000] [2002] Connection refused/timed out` | mauvaise `DB_HOST`, MySQL pas prêt, règle pare-feu trop stricte |
| `Access denied for user` | mot de passe `.env.web` ≠ `.env.db` (si vous changez le mot de passe après le 1er démarrage, supprimer le volume : `docker compose -f docker-compose.db.yml down -v`) |
| Page blanche / 500 | `APP_KEY` vide ; voir `docker compose ... logs app` |
| 403/404 sur les assets | nginx ne voit pas `./public` : lancer les commandes depuis le dossier du projet |

## Sécurité en production (à citer au jury)
`APP_DEBUG=false`, mots de passe forts, MySQL non exposé hors serveur web, utilisateur MySQL dédié (pas root), sessions en base, HTTPS conseillé (certificat via Nginx + Let's Encrypt si nom de domaine).
