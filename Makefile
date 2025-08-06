build:
	docker-compose build
up:
	docker-compose up -d --remove-orphans
down:
	docker-compose down

require:
	docker exec php-fpm composer require $1

#Display a list of all available migrations and their status
.PHONY: m\:l
m\:l:
	docker exec php-fpm ./vendor/bin/doctrine-migrations migrations:list

#Generate a blank migration class
.PHONY: m\:c
m\:c:
	docker exec php-fpm ./vendor/bin/doctrine-migrations migrations:generate

#View the status of a set of migrations
.PHONY: m\:s
m\:s:
	docker exec php-fpm ./vendor/bin/doctrine-migrations migrations:status

#applly migrations
.PHONY: m\:m
m\:m:
	docker exec php-fpm ./vendor/bin/doctrine-migrations migrations:migrate

#rollback migrations
.PHONY: m\:prev
m\:prev:
	docker exec php-fpm ./vendor/bin/doctrine-migrations migrations:migrate prev

#rollback migrations
.PHONY: m\:next
m\:next:
	docker exec php-fpm ./vendor/bin/doctrine-migrations migrations:migrate next


composer\:install:
	docker exec php-fpm composer install
	docker exec php-fpm composer dump-autoload --optimize --classmap-authoritative

composer\:require:
	docker exec php-fpm composer require $1


composer\:dump:
	docker exec php-fpm composer dump-autoload --optimize --classmap-authoritative


