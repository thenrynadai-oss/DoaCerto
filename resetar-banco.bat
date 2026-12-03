@echo off
rem Volta o banco do DoaCerto para o estado original do doacerto.sql
rem Rode isto ANTES de apresentar (com o MySQL do XAMPP ligado).
"C:\xampp\mysql\bin\mysql.exe" -u root -e "DROP DATABASE IF EXISTS doacerto;"
"C:\xampp\mysql\bin\mysql.exe" -u root --default-character-set=utf8mb4 < "C:\xampp\htdocs\DoaCerto\database\doacerto.sql"
echo Banco do DoaCerto resetado.
pause
