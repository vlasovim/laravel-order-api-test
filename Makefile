start-demo:
	docker compose up -d --build

stop-demo:
	docker compose down -v
