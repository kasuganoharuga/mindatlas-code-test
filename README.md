# MindAtlas PHP Code Test — Course Report

A minimal, framework-free PHP 8.1 project that shows a report of user enrolments and their completion status.

## Run locally
1. Create DB and tables:
```sql
CREATE DATABASE IF NOT EXISTS mindatlas_demo;
USE mindatlas_demo;
SOURCE schema.sql;
```
2. Configure DB in `config.php`
3. Seed with demo data:
```bash
php seed.php
```
4. Serve:
```bash
php -S localhost:8080 -t public
```
