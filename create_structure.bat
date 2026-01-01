@echo off
echo Creating youtube_videos project structure...
echo.

:: Root folders
mkdir public
mkdir app
mkdir storage

:: Public folders
mkdir public\assets
mkdir public\assets\css
mkdir public\assets\js
mkdir public\assets\images

:: App folders
mkdir app\config
mkdir app\controllers
mkdir app\services
mkdir app\views
mkdir app\helpers

:: Storage folders
mkdir storage\cache
mkdir storage\logs

:: Placeholder files
type nul > public\index.php
type nul > public\.htaccess
type nul > public\assets\css\style.css
type nul > public\assets\js\app.js

type nul > app\config\config.example.php
type nul > app\controllers\VideoController.php
type nul > app\services\YouTubeService.php
type nul > app\views\home.php
type nul > app\views\videos.php
type nul > app\helpers\functions.php

type nul > storage\cache\.gitkeep
type nul > storage\logs\.gitkeep

type nul > README.md
type nul > .gitignore

echo.
echo Folder structure created successfully!
pause
