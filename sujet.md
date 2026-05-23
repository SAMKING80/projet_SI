# sujet: Gestion du classement et d'archivage des documents du domaine de la scolarité

&#x20;

## &#x09;DEFINITION:



&#x09;La gestion du classement et de l'archivage en scolarité est l'ensemble des techniques permettant d'organiser les documents (dossiers d'élèves, notes, diplômes) pour les retrouver facilement et respecter la loi.

&#x09;Le Classement : C'est l'organisation des documents actifs

&#x09;L'Archivage : C'est la conservation sécurisée des documents inactifs



## &#x09;BESOIN:

&#x09;Cette gestion répond à quatre besoins essentiels pour un établissement :

&#x09;

&#x09;Besoin Administratif : Pouvoir délivrer rapidement une attestation de scolarité ou un duplicata de diplôme à un ancien élève, même 30 ans après.

&#x09;

&#x09;Besoin Juridique (Preuve) : Justifier des décisions prises en cas de litige avec une famille ou un étudiant.

&#x09;	

&#x09;Besoin Légal : Respecter les obligations de conservation imposées par l'État.

&#x09;

&#x09;Besoin Historique : Préserver la mémoire de l'établissement

&#x09;

## &#x20;       PILIER: 



&#x09;Voici les trois piliers pour bien comprendre le concept :



&#x09;1. Le "Cycle de Vie" du document (Le voyage du dossier)Un document de scolarité (comme une fiche d'inscription) passe par trois étapes :Archives courantes : C'est le dossier de l'élève qui est en classe actuellement. On l'ouvre tous les jours dans le bureau de la scolarité. Archives intermédiaires : L'élève a terminé ses études. On garde son dossier dans un local de stockage pendant quelques années, au cas où il reviendrait demander un duplicata. Archives définitives : Après 10 ou 50 ans, on décide si on garde le document pour l'Histoire (ex: le registre des diplômes) ou si on le détruit (ex: un certificat médical d'absence).



&#x09;2. Le "Plan de Classement" (L'adresse du document)C'est la structure qui permet de savoir où ranger quoi. Sans lui, chacun range à sa manière et on perd tout. Exemple concret : On décide que tous les dossiers sont rangés par \[Année de sortie] > \[Ordre Alphabétique].C'est comme une arborescence sur un ordinateur : Scolarité > Promo\_2023 > Dossiers\_Individuels > NOM\_Prenom.



&#x09;3. La "DUA" (Le calendrier de conservation)C'est la règle d'or. La Durée d'Utilité Administrative (DUA) répond à la question : "Combien de temps ai-je l'obligation légale de garder ce papier ?"Une copie d'examen ? On la garde souvent 1 an (temps des recours).Un PV de délibération de diplôme ? On le garde à vie (pour prouver qu'une personne a bien son diplôme dans 30 ans).En résumé :Gérer le classement et l'archivage, c'est s'assurer que l'on sait ce qu'on a, où c'est rangé, et quand on a le droit de s'en débarrasser pour ne pas s'encombrer inutilement tout en restant dans la légalité.



## &#x20;	Les différentes manières de classer et archiver:

Il existe plusieurs méthodes selon le volume et le type de documents :



Par mode d'organisation (Ordres de classement) :

&#x09;Alphabétique : Pour les dossiers individuels par nom de famille.

&#x09;Numérique (ou matricule) : Utiliser le numéro d'étudiant pour éviter les homonymes.

&#x09;Chronologique : Pour classer les procès-verbaux d'examen par année.

&#x09;Thématique : Regrouper par sujet (ex: bourses, stages, inscriptions).

Par support technique :

&#x09;Archivage Physique : Dossiers papier rangés dans des boîtes d'archives et des 			rayonnages.

&#x09;Archivage Numérique (GED) : Utilisation de logiciels de Gestion Électronique des 		Documents pour stocker des fichiers scannés ou nativement numériques.





## la theorie des 3 age :

&#x09;Chaque document passe par trois stades :



&#x09;L'âge courant (Archives courantes) : Le document est utilisé quotidiennement pour l'activité (ex: le dossier d'inscription de l'année). Il est stocké dans les bureaux.



&#x09;L'âge intermédiaire (Archives intermédiaires) : Le document n'est plus utilisé quotidiennement, mais doit être conservé pour des raisons administratives ou juridiques (ex: copies d'examens pendant 1 an pour les recours). Il est stocké dans un local de pré-archivage.

&#x09;

&#x09;L'âge définitif (Archives définitives) : Le document a perdu son utilité administrative. On décide de son sort final selon un tableau de gestion :

Conservation illimitée : Pour l'Histoire (ex: PV de résultats).

Destruction : Élimination sécurisée (ex: certificats médicaux après 5 ans).



&#x09;DIFFERENCE ENTRE ARCHIVER ET STOCKER 

Il ne faut pas confondre "stocker des fichiers" et "archiver". L'archivage repose sur 4 piliers :

&#x09;Authenticité : Prouver que le document est bien l'original.

&#x09;Intégrité : Garantir que le document n'a pas été modifié depuis son archivage.

&#x09;Lisibilité : S'assurer que le format (ex: PDF/A) sera lisible dans 50 ans.

&#x09;Traçabilité : Savoir qui a consulté le document et quand.



## &#x20;Le Tableau de Gestion (Le "Référentiel")



&#x09;C'est le catalogue de règles de votre application. Sans lui, le logiciel ne sait pas quoi faire des fichiers.

Dans la vraie vie : C’est un grand tableau Excel utilisé par l’administration.

Dans votre application : C’est la table SQL de référence (ex: TABLE\_TYPES\_DOCUMENTS).



## Le Versement (Le "Transfert de responsabilité")

Le versement, c'est l'action de déplacer des documents du bureau (actifs) vers le local d'archives (intermédiaires).Le concept : On ne jette pas les dossiers en vrac dans une boîte. On crée un Bordereau de Versement.Dans votre application : C’est une fonctionnalité de "panier". L'utilisateur sélectionne 50 dossiers d'élèves diplômés, clique sur "Verser", et l'application génère un reçu numérique (le bordereau).Pourquoi c'est important ? Cela permet de tracer le mouvement.



## Le Récolement (L' "Inventaire de contrôle")

C'est la vérification physique (ou numérique) pour s'assurer que ce qui est écrit dans la base de données existe bien "en vrai".

Le concept : C'est comme faire l'inventaire dans un magasin. On passe dans les rayons (ou les dossiers serveurs) et on coche : "Boîte n°102 ? Présente. Dossier Dupont ? Présent."

Dans votre application : Vous pouvez imaginer une interface où l'archiviste scanne des QR Codes sur les boîtes d'archives physiques. L'application compare le scan avec sa base de données et signale les documents manquants ou mal rangés.

L'utilité : Éviter de perdre des documents. En scolarité, perdre un PV de notes est une faute grave.



## exemple de cycle



&#x09;Étape 1 : Création et Vie Active (Archives Courantes)Action : Le jury signe le PV le 15 juin 2024. Le secrétariat l'enregistre dans votre Webapp.Dans le système : L'utilisateur crée une fiche document. Il sélectionne le type "PV de délibération" dans le Tableau de Gestion.Automatisme : Le système lit les règles liées à ce type : DUA = 5 ans en bureau / Sort Final = Conservation Permanente.Statut : "Actif". Le document est consultable en un clic pour répondre aux élèves qui contestent leur note.

&#x09;

&#x09;Étape 2 : Le Versement (Passage aux Archives Intermédiaires)Action : Nous sommes en septembre 2029 (5 ans plus tard). Le PV n'est plus utile au quotidien.Dans le système : Votre application envoie une notification : "Lot de PV 2024 prêt pour versement".Le Bordereau : Le secrétaire sélectionne les PV et valide le Versement. Le système génère un numéro de bordereau (ex: VER-2029-001).Statut : "Intermédiaire". Le document change d'emplacement (il quitte le dossier "Bureau" pour le dossier "Dépôt d'archives" ou un serveur de stockage froid).

&#x09;

&#x09;Étape 3 : Le Sort Final (Archives Définitives)Action : Le temps passe. La DUA administrative est totalement purgée.Dans le système : L'application consulte la règle de Sort Final définie au début. Pour un PV, la règle est "Conservation".Le transfert : Le système prépare le paquet numérique (ou physique) pour un transfert aux Archives Départementales ou au service historique de l'université.Note : Si c'était une justification d'absence, le système aurait proposé la "Destruction" et demandé une validation humaine pour supprimer définitivement le fichier.

&#x09;

&#x09;Étape 4 : Le Récolement (Le contrôle de routine)Action : En 2035, l'archiviste fait l'inventaire.Dans le système : Il ouvre le module Récolement. Il scanne la boîte ou vérifie l'ID numérique. Le système coche "Présent". Si le fichier est corrompu ou la boîte égarée, le système génère un rapport d'anomalie.



















































prompt:"Je souhaite concevoir une application web de Gestion du classement et d'archivage des documents de scolarité. L'objectif est d'automatiser le cycle de vie du document (archives courantes, intermédiaires, définitives) et d'assurer le respect des Durées d'Utilité Administrative (DUA).Utilise la méthode Merise pour m'aider dans la conception :Dictionnaire des données : Liste les propriétés nécessaires (ex: ID\_Document, Type\_Doc, Date\_Creation, DUA\_Annees, Statut\_Archive, Emplacement\_Stockage, etc.).Modèle Conceptuel des Données (MCD) : Identifie les entités (Élève, Document, Type\_Document, Utilisateur, Salle\_Archive) et les associations (Ex: 'Est lié à', 'Est rangé dans'). Précise les cardinalités.Règles de Gestion : Définis les règles d'automatisation (ex: 'Si Date\_Courante > Date\_Creation + DUA alors changer statut en A\_DETRUIRE ou A\_ARCHIVER').Modèle Logique des Données (MLD) : Traduis le MCD en tables SQL prêtes à l'emploi.Fonctionnalités Webapp : Propose une structure d'interface (Dashboard pour les alertes de DUA expirées, moteur de recherche multi-critères, interface de versement numérique).Réponds de manière structurée pour que je puisse utiliser ces éléments dans mon dossier technique."















