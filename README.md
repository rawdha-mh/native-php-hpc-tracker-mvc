# Native PHP HPC Job & Experiment Tracker (MVC-inspired)

Now with **Models** extracting DB queries from Controllers.

## Quick Start (Docker)
1. Copy `.env.example` → `.env`
2. `docker compose up -d`
3. `docker compose exec mysql bash -lc "mysql -uapp -papp hpc_tracker < /docker-entrypoint-initdb.d/migrations/001_init.sql"`
4. `docker compose exec mysql bash -lc "mysql -uapp -papp hpc_tracker < /docker-entrypoint-initdb.d/seeds/001_seed.sql"`
5. Run `composer install`
6. Open http://localhost:8080 (login: admin@example.com / admin123)