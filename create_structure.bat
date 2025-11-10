@echo off
echo Creating DragonStone E-Commerce Directory Structure...

mkdir config 2>nul
mkdir includes 2>nul
mkdir assets 2>nul
mkdir assets\css 2>nul
mkdir assets\js 2>nul
mkdir assets\images 2>nul
mkdir assets\images\products 2>nul
mkdir admin 2>nul
mkdir api 2>nul

echo. > index.php
echo. > config\database.php
echo. > config\config.php
echo. > includes\navbar.php
echo. > includes\footer.php
echo. > includes\functions.php
echo. > assets\css\style.css
echo. > assets\css\navbar.css
echo. > assets\js\main.js
echo. > assets\js\particles.js
echo. > assets\js\animations.js
echo. > products.php
echo. > product-detail.php
echo. > cart.php
echo. > checkout.php
echo. > login.php
echo. > register.php
echo. > profile.php
echo. > community.php
echo. > ecopoints.php
echo. > subscriptions.php
echo. > about.php
echo. > admin\index.php
echo. > admin\products.php
echo. > admin\orders.php
echo. > admin\users.php
echo. > api\cart.php
echo. > api\products.php
echo. > database_setup.sql

echo.
echo ========================================
echo Directory structure created successfully!
echo ========================================
echo.
echo Next steps:
echo 1. Run this batch file (double-click it)
echo 2. Import database_setup.sql into phpMyAdmin
echo 3. Update config\database.php with your DB credentials
echo 4. Open http://localhost/Deliv2 in your browser
echo.
pause