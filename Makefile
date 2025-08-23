start:
	@echo "начинаем готовить сайт для запуска"
	cp .env.example .env
	@echo "делаем и заполняем БД"
	php artisan migrate:fresh --seed
	@echo "обновляем конфиг свагера"
	php artisan l5-swagger:generate
	@echo "заходите по адресу покликайте (ваш домен, локальный наверное)/api/documentation#/"
