@echo off
cd /d "%~dp0"
title Preparer l'envoi vers OVH

set "PHP="
for /d %%D in ("C:\wamp64\bin\php\php*" "C:\wamp\bin\php\php*") do if exist "%%D\php.exe" set "PHP=%%D\php.exe"
if not defined PHP (
  echo PHP est introuvable. Verifiez que WAMP est installe dans C:\wamp64 ou C:\wamp.
  pause
  exit /b 1
)

where git >nul 2>nul
if not errorlevel 1 if exist ".git" (
  echo Mise a jour depuis GitHub...
  git pull --ff-only
  echo.
)

"%PHP%" bin\package.php
if errorlevel 2 (
  start "" notepad "config-ovh.php"
  echo.
  pause
  exit /b 0
)
echo.
echo Envoyez TOUT le contenu du dossier a-envoyer-ovh dans le dossier labuzan de l'hebergement (FileZilla).
start "" explorer "a-envoyer-ovh"
pause
