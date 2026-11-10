Renseignement sur les technologies qui vont être importantes pour ce projet :

regard rapide sur Blade --> terrifiant

Instalation de l'environement de travail sur la bdd en vu de comprendre les requétes ORM
téléchargement de pgAdmin --> réussi 

Séance 2: 

Set-up Database --> ajout table places et table place_user en respectant la forme voulu 

Obtention de la clé API, recherche pour faire des requétes (http-client documentation)

Ajout de variables d'environement pour la clé API et URL

Création fichier OpenweatherRequestAPI.php pour les requétes API a faire 

Séance 3 : 

setup api --> recherche sur auth:sanctum et les tokens (je ferais ca vers la fin du projet)

php artisan migrate:fresh --> mettre a jour les tables a partir d'un migrate déja existant (que en dev, en prod on remigrate juste)
table présente a l'origine dans les migrations a ne pas toucher 
models a utiliser pour les requétes bdd plus tard

explication prof de la structure de l'appli (on sépare web et notre api pour ne renvoyer que le blade a l'user et que le json a des serv externes 
pour faciliter leur accés, les requétes api restent les mêmes pour les deux)
![alt text]({72275BB2-F6A8-48C5-B552-05EF918645D0}.png)

amélioration databse (clés primare / étrangère) 

openweatherrequest fonctionne et renvoie bien le json --> manque a ajouter un input ou mettre le nom de la ville 

front vite fait



