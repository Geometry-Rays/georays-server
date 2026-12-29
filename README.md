# Geometry Rays Server
This repository contains the source code of the backend servers for the game geometry rays.

If you're looking to download the game please go to [the main repo](https://github.com/Geometry-Rays/geometry-rays).

This server supports every version of the geometry rays client (although all it does for legacy 1.0 and legacy 1.1 is send the latest version number)

If you're looking to make a geometry rays private server read below

# Private Server guide
To make a geometry rays private server you must have a functioning server (obviously), that could be web hosting, a VPS, or your own self-hosted server.

Your server must have mariadb and php 8.5 installed for this to work.

If you have a server I assume you know how to upload things to it so just upload all of the php code here to your server in a place where the internet can access it.

Then install phpmyadmin and import georays.sql to setup the database for your private server.

After thats done fill out the database connection details in lib/connection-blank.php and the auth key in lib/auth-lib-blank.php and then remove the -blank from the end of the names.

I don't feel like explaining how to get the auth keys so go get a guide to RSA encryption please <3
