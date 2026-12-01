DUO (15) UCC IT PORTAL – PHASE 2 (LARAVEL PWA) README.md
ITT307 Internet Authoring II – Major Project – Fall 2026

|----------------------------------------------------------------------------------------------------------------------|

Duo Members \& Student ID#:

Hean Green ID#-20241397
Soneka Upha ID#-20245945

GitHub repository URL: 

https://github.com/HeanUcc/uccit-portal-duo15

|----------------------------------------------------------------------------------------------------------------------|

Project Description:

Build a web application using the Laravel
framework that applies MVC architecture,
routing, ORM-based data access and
authentication. Transform a web application into an
installable progressive web app using a web app
manifest, a service worker and appropriate
caching strategies.

|----------------------------------------------------------------------------------------------------------------------|

Tools/Platforms used in project:

Phoenix Code, PowerShell Terminal, XAMPP (Apache + MySQL), phpMyAdmin, Composer, Laravel + Laravel Breeze (Blade),
erag/laravel-pwa, Git and GitHub, Chrome/Edge DevTools.

|----------------------------------------------------------------------------------------------------------------------|

Setup steps:

/1. composer install
/2. Copy .env.example to .env and set: DB\_CONNECTION=mysql, DB\_HOST=127.0.0.1, DB\_PORT=3306,
DB\_DATABASE=itportal\_laravel, DB\_USERNAME=root, DB\_PASSWORD= (empty on XAMPP).
Create the empty database itportal\_laravel in phpMyAdmin first.
/3. php artisan key:generate
/4. php artisan migrate --seed
/5. php artisan storage:link
/6. npm install \&\& npm run build   (this only styles the Breeze login page)
/7. php artisan erag:update-manifest
/8. php artisan serve   then open http://localhost:8000

|----------------------------------------------------------------------------------------------------------------------|

Administrator Login Details (same account as Assignment 2):

Email address     duoadmin@itportal.com
Password          Duoportal2026!

|----------------------------------------------------------------------------------------------------------------------|



Due (15) Project Contribution Table:

|Duo Members|Project Contributions|
|-|-|
|Hean Green|Migrations, models, seeders, public pages (home, directory, courses, admissions, social, contact),|
||Blade layout, css/portal.css, README.md, GitHub repository setup|
|-------------|---------------------------------------------------------------------------------------------------------|
|Soneka Upha|Breeze authentication, admin controllers (courses resource controller, staff with Storage, messages),|
||Form Requests, /api/courses, PWA setup (config/pwa.php, icons, offline page, service worker caching)|
|-------------|---------------------------------------------------------------------------------------------------------|
|Both|Testing, troubleshooting and screenshots|

|----------------------------------------------------------------------------------------------------------------------|

AI Use Statement:



AI was used as a guidance tool for this project. It was used to explain how to setup and structure the full project files,
explain how to put together each part of the code, how to convert Assignment 2 data and styling into Laravel, and also list setup steps.
AI was also used to explain how to do the full github setup, and how to use terminal for all the necessary prompts.

Full AI Prompt Log:

(Paste your prompts to the AI here.)

|----------------------------------------------------------------------------------------------------------------------|

Duo (15) Members Certification Statement:

(Duo Member 1)

"I CERTIFY THAT I HAVE NOT GIVEN OR RECEIVED ANY UNAUTHORIZED ASSISTANCE
ON THIS ASSIGNMENT"

Electronic Signature: H.Green

Name: Hean Green

Date: November 30, 2026

(Duo Member 2)

"I CERTIFY THAT I HAVE NOT GIVEN OR RECEIVED ANY UNAUTHORIZED ASSISTANCE
ON THIS ASSIGNMENT"

Electronic Signature: S.Upha

Name: Soneka Upha

Date: November 30, 2026

