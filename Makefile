install: down-clear pull build composer-install migrate
reinstall: down up

composer-install:
	docker compose exec php sh -c "rm -rf ./vendor && composer install --ignore-platform-reqs"
composer-update:
	docker compose exec php sh -c "composer update"
migrate:
	docker compose exec php sh -c "php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration"
up:
	docker compose up -d
build:
	docker compose up -d --build
down:
	docker compose down --remove-orphans

#WARNING удалится volume с базой
down-clear:
	docker compose down -v --remove-orphans
ps:
	docker compose ps
stop:
	docker compose stop
pull:
	docker compose pull
bash:
	docker exec -it platform-php bash
