@echo off
setlocal
cd /d "%~dp0"
docker info >nul 2>&1
if errorlevel 1 (
 echo Installez ou demarrez Docker Desktop en mode Linux puis relancez ce fichier.
 start "" "https://docs.docker.com/desktop/setup/install/windows-install/"
 pause
 exit /b 1
)
if not exist vendor\autoload.php (
 echo Dependances absentes. Utilisez le ZIP Windows ou lancez composer install.
 pause
 exit /b 1
)
for /f %%s in ('powershell -NoProfile -Command "[guid]::NewGuid().ToString()"') do set "PRET_SECRET=%%s"
if not defined PRET_SECRET goto erreur
set "dc=docker compose -p prettech-windows -f compose.yaml -f windows.yaml"
%dc% up -d --build --wait || goto erreur
%dc% exec -T web php bin/console doctrine:migrations:migrate -n || goto erreur
%dc% exec -T database mysql -upret -ppret prettech -N -e "SELECT COUNT(*) FROM categorie" | findstr /x "0" >nul
if not errorlevel 1 (
 %dc% exec -T database mysql -upret -ppret prettech < demo.sql || goto erreur
)
start "" http://localhost:8124/materiels
exit /b 0
:erreur
echo Echec du demarrage. Consultez le message ci-dessus.
pause
exit /b 1
