<?php

    $lang_splash = ["splash_title" => "PRESENTATION DU PTRE",
"splash_top_features_title" => "Top Features",
"splash_configuration_title" => "Configuration PTRE",
"splash_easyptre_title" => "EasyPTRE",
"splash_features_title" => "Autres fonctionnalités",
"splash_splash" => '<b>PTRE est un outil permettant de sauvegarder et partager vos rapports d\'espionnages</b> avec une grande simplicité. Vous pouvez sauvegarder vos RE depuis :
        <ul><li><b>Discord</b>, en installant le bot PTRE sur votre serveur</li>
        <li><a href="https://greasyfork.org/fr/scripts/514909-oglight/code" target="_blank">OGLight</a>, en installant l\'add-on dans votre navigateur</li>
        <li><a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE, script officiel pour PTRE</a> (compatible avec AGR, OGL, OGI)</li>
        <li>OGame Infinity</li>
        <li>Directement depuis le site web</li></ul>

        <b>Vos rapports seront privés et uniquement partagés entres les membres de votre équipe.</b> PTRE propose aussi des outils de profilage d\'activité ingame, de recherche et de trie afin de gérer vos RE.
        <br><br>Pour commencer, il vous suffit de <a href="/?page=team">créer votre alliance</a> et <a href="https://discordapp.com/oauth2/authorize?&client_id=512294332058042388&scope=bot%20applications.commands" target="_blank">d\'installer le bot PTRE</a>.
        <br><br>Ci-dessous, vous trouverez toutes les fonctionnaliés du PTRE.',
"splash_invitation_bot" => '<h3>Ajouter le bot PTRE à votre serveur Discord</h3>
            <br>Afin de disposer de toutes les fonctionnaliés du site, vous pouvez <a href="https://discordapp.com/oauth2/authorize?&client_id=512294332058042388&scope=bot%20applications.commands" target="_blank">inviter le bot PTRE</a> sur votre serveur discord.
            <br><br>Le bot n\'a <b>pas besoin de disposer des droits administrateurs</b>.
            <br><br>Le bot n\'a pas besoin d\'être présent sur tous les channels de votre serveur.',
"splash_channel" => '<h3>Configurer les accès du bot</h3>
                    <br>Comme pour un utilisateur classique, inviter le bot afin qu\'il détecte les rapports d\'espionnages :
                    <ul>
                        <li>Dans tous vos channels</li>
                        <li>Ou uniquement dans un channel dédié</li>
                    </ul>',
"splash_associate" => '<h3>Créer votre équipe et configurer votre serveur Discord</h3><a href="/?page=team">Créez votre équipe</a> sur le site PTRE, puis tapez <b>/ptre-config</b> sur votre serveur Discord : un formulaire vous guide pour associer votre serveur à votre équipe (clé WO), choisir l\'univers par défaut, le salon des RE et les notifications.<br><br>Tous les RE postés sur ce Discord seront alors <b>privés à votre équipe</b>. Sans association, ils sont publics.<br><br><a href="/?page=discord_integration">Guide complet de configuration Discord</a>',
"ptre_example" => '<h3>Importer vos rapports d\'espionnage depuis Discord</h3>
                    Copier-coller vos clés API sur votre serveur Discord, elle seront alors directement envoyé sur le site PTRE qui stockera vos rapports sans limite de temps.<br><br>De plus, <b>l\'évolution de la flotte sera affichée !</b>',
"splash_re" => '<h3>Suivre l\'évolution des flottes</h3>
                    Vos RE sont <b>conservés sans limite de temps</b>. Même après qu\'ils ne soient plus disponible sur les serveurs OGame ou de Topraider, vous pourrez retrouver le RE auquel vous pensiez.

                    <br><br>De plus, <b>PTRE met en avant les différences et l\'évolution des flottes</b> au fil du temps.',
"splash_recherche" => '<h3>Recherche de joueur via Discord</h3>
                    Retrouver <b>tous vos RE directement depuis discord</b>.<br><br>La fiche du joueur recherché contiendra : <ul><li>le meilleur rapport</li><li>le lien vers le profil PTRE</li><li>toutes les coordonnées oû sa flotte a été vue</li><li>le nombre d\'activités ingame</li><li>ses anciens pseudos</li></ul>',
"splash_alias" => '<h3>Ajouter un alias à vos RE</h3>
                    Taguer les RE avec un alias afin :
                    <ul>
                        <li>De <b>retrouver plus facilement vos RE</b> lors des recherches</li>
                        <li>De vous y retrouver suite au changement de pseudos IG</li>
                    </ul>',
"ptre_help" => '<h3>Recherche avancée Discord</h3>
                    Le bot discord possède de multiples critères de recherches (par univers, par flotte, par bunker, etc).
                    <br><br><b>Le PTRE est capable de gérer de multiples univers sur un même serveur Discord.</b>',
"splash_search" => '<h3>Recherche avancée via le PTRE</h3>
                    Vous pouvez aussi effectuer une recherche avancée sur le site du PTRE',
"splash_report" => '<h3>Signaler les RE obsolètes</h3>
                    Vous pouvez <b>signaler les RE privés obsolètes</b> afin de nettoyer votre environnement.',
"splash_gestion" => '<h3>Gestion des RE</h3>
                    Les RE signalés seront automatiquement supprimés après une semaine de signalement. Il est possible d\'annuler un signalement.

                    <br><br>Vous pouvez aussi <b>archiver certains RE</b> afin de les mettre de côté sans pour autant les supprimer définitivement.',
"multi_teams" => '<h3>Gestion Multi-Teams</h3>
                    Vous pouvez rejoindre <b>plusieurs Equipes</b> afin d\'utiliser le PTRE pour tous vos comptes ingame.

                    <br><br><b>Switcher d\'une Equipe à l\'autre en un clic !</b>',
"splash_flash" => '<h3>Rapport de flash de flotte</h3>
                    En une commande Discord, <b>lister toutes les positions connues</b> d\'une flotte !<br>(les banques ne seront pas listées)',
"splash_oglight" => '<h3>Intégration dans OGLight / Infinity</h3>

                    <b>PTRE est intégré dans OGLight.</b> Vous pouvez <b>directement sauvegarder</b> vos rapports d\'espionnage depuis vos messages ingame</b> !
                    <br><br>De plus, OGLight / PTRE permettent de <b>dresser un relevé d\'activité ingame</b> (voir plus bas).
                    <br><br><a href="https://greasyfork.org/fr/scripts/514909-oglight/code" target="_blank">Découvrir OGLight !</a>
                    <br><i>(L\'utilisation d\'OGLight est optionnelle, mais fortement recommandée)</i>',
"oglight_activity_planning" => '<h3>Planning d\'activité visible ingame (via OGL)</h3>Le <b>profil d\'activité OGL/PTRE est directement consultable ingame</b>.<br><br>Via la bouton PTRE dans le panneau épinglé à droite, vous trouverez :<ul><li>les infos PTRE de la cible</li><li>son profil d\'activité</li><li>un lien vers son profil PTRE</li><li>un lien vers le meilleur rapport disponible</li></ul>',
"ptre_activity_graph_short" => '<h3>Planning d\'activité détaillé (créneau de 1 à 60 min)</h3>Sur le site de PTRE, vous aurez accès à un profilage beaucoup plus détaillé via les fonctionnalités :<ul><li><b>table en plein écran</li><li>fenêtre de 1 à 60 minutes</li><li>affichage des contre-espionnages</li><li>affichage des CDR</li><li>drag and drop</li><li>tooltip détaillé</li></ul></b>',
"oglight_settings" => '<h3>Configuration OGLight</h3>Entrer votre clé d\'Equipe (TM-XXXX) dans vos paramètres OGLight.',
"meta_team" => '<h3>Coalition</h3>Une Coalition est un regroupement de <b>deux Equipes PTRE qui souhaient mettre en commun TOUS leurs relevés d\'activités ingame ainsi que les données de galaxie (telle que les volantes).</b><br><br><i>(Les rapports d\'espionnages ne sont pas partagés.)</i>',
"ptre_profile" => 'Sur le profil PTRE de vos cibles, vous retrouverez :<ul><li>le meilleur rapport disponible</li><li>les coordonnées</li><li>le relevé d\'activités</li><li>la liste des rapports d\'espionnage</li></ul>',
"oglight_import_spy_report_acti" => '<h3>Activité de contre-espionnages</h3>
                    <b>Les contre-espionnages sont relevés par OGLight et envoyés à PTRE afin d\'alimenter la base d\'activité.</b> <br><br>(Ces activités s\'ajoutent aux activités classiques relevées dans la vue galaxie)',
"oglight_sync_planets" => '<h3>Synchronisation de la galaxie</h3>
                    <b>Les positions des colonies / lunes sont partagées entre les membres d\'une même équipe.</b><br><br>Concrètement et en exemple : cela signifie que si Arthur trouve la volante de Valentin en parcourant la galaxie, alors tous les membres de la Coalition d\'Arthur verront la volante de Valentin dés qu\'ils afficheront les coordonées OGL de Valentin (et ce, sans avoir jamais vraiment vu la volante IG). Cela fonctionne pour les colos et lunes... ',
"galaxy_event_explorer" => '<h3>Galaxy Event Explorer</h3><b>Visualiser en un coup d\'oeil tout ce qui s\'est passé ingame !</b><br>Cette fonctionnalité fusionne les données de l\'API publique (telles que sur MMORPG) <b>avec les données envoyées par OGLight ou Infinity</b>. Les données sont mises à jour lorsque vous parcourez la galaxie et sont partagées avec votre Equipe sur le site et sur Discord.<br><br><a href="/?page=galaxy_event_explorer">TESTER GALAXY EVENT EXPLORER</a>',
"space_explorer" => '<h3>Space Explorer</h3><b>Voir les évènements de la galaxie sur une carte !</b><br>Le Space Explorer affiche les mêmes évènements live que le Galaxy Event Explorer, mais de manière géographique : une ligne par galaxie, les systèmes regroupés en tuiles cliquables. Repérer les zones chaudes d\'un coup d\'oeil, ouvrir les détails dans une pop-up.<br><br><a href="/?page=space_explorer">TESTER SPACE EXPLORER</a>',
"oglight_versus_infinity_1" => '<h3>Compatibilité des Scripts : OGLight VS OGame Infinity</h3><br>PTRE est entièrement intégré dans OGLight.<br><br>Du côté d\'OGame Infinity (un fork d\'OGLight) : l\'intégration n\'est pas complète, mais les fonctionnalités de bases sont accessibles.<br><br>',
"orion_anomalies" => '<h3>Orion : environnement des anomalies</h3>Avec <a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE</a>, <b>chaque anomalie Orion affiche un badge danger / warning / safe</b> (scanner et missions) selon la présence de joueurs du top militaire dans le système ou à proximité.<br><br>Survolez ou cliquez le badge pour ouvrir l\'Orion Box :<ul><li>le propriétaire de la position</li><li>les joueurs du système</li><li>le top militaire autour</li></ul>Vos alliés (vous, votre alliance, votre Team PTRE) ne comptent pas dans le danger. Le <span style="color:var(--clr-danger)">(!)</span> signale un changement de planète récent vu par votre Team.',
"orion_helper" => '<h3>Orion Helper</h3><b>Optimisez vos gains Orion</b> directement dans le jeu :<ul><li>badge MSU par Lithium sur chaque mission, coloré selon votre objectif</li><li>badges Objet Premium, Lithium et Vaisseaux aléatoires</li><li>tri des missions par MSU/Li ou par MSU, livraisons en premier</li><li>nombre de transporteurs nécessaires sur les missions de livraison</li></ul><i>(Désactivable dans les réglages d\'EasyPTRE.)</i>',
"orion_simulator_helper" => '<h3>Simulator Helper</h3>Dans le simulateur de combat des vagues Orion, <b>gardez un seul type de vaisseau</b> de votre flotte chargée, avec la quantité choisie.<br><br>Idéal pour tester des compos mono-flotte (full GT, full EDLM, etc).',
'easyptre' => '<h3>EasyPTRE</h3><b>Si vous utilisez PTRE</b>, vous devriez installer <a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE</a> quelque soit le script que vous utilisez déjà.<br><br>EasyPTRE fournit des fonctionnalités avancées de PTRE, compatible avec AGR, OGL et OGI (sans prendre le pas sur ces outils). Il va s\'adapter selon l\'outil que vous utilisez',
"easyptre_friends_phalanx" => '<h3>Friends & Phalanx</h3>Directement dans le jeu, EasyPTRE localise <b>vos amis les plus proches et leurs phalanges</b> autour de votre position.<br><br>Idéal pour savoir quel allié peut phalanger une cible près de chez vous.',
"splash_position_8_finder" => '<h3>Position 8 Finder</h3>
                                       <a href="/?page=position_8_finder">Un outil simple</a> pour trouver en quelques clics l\'emplacement que vous souhaitez !<br><br>Choisissez l\'emplacement recherché et parcourez la galaxie afin de trouver le spot idéal...',
"oglight_sync_targets" => '<h3>Synchronisation des cibles</h3>Synchronisez (une partie) de vos cibles entre alliés.<br>Ces cibles seront soumises au suivis d\'activité et étiquetées dans la galaxie.',
"ptre_lifeforms_support" => '<h3>Support des Formes de Vies</h3>Détails des technologies, batiments et bonus de formes de vie.',
"ptre_moonbreak" => '<h3>Moonbreak calculator</h3>PTRE vous donne directement le nombre d\'EDLM nécessaire à la destruction total d\'une lune.',
"ptre_target_list" => '<h3>Gestion de la liste de cible Ingame</h3>Depuis le site, gérez votre liste de cible d\'Equipe. Ces cibles sont directement synchrinisables Ingame depuis EasyPTRE et bientôt OGLight.',
"galaxy_notification" => '<h3>Notifications de Galaxie</h3>Recevez directement sur Discord les notifications d\'évènements de galaxie générées quand vos amis sondent.<br><br>Vous pouvez cliquer sur le lien afin d\'afficher le Galaxy Event Explorer.',
"ptre_auto_channel" => '<h3>Discord multi-univers</h3>Si votre équipe joue sur plusieurs univers, PTRE peut envoyer les notifications de chaque univers dans ses propres salons :<ul><li><b>salons par défaut</b> (noms libres) : par exemple <code>ptre-reports</code>, <code>ptre-galaxy</code> et <code>ptre-fights</code></li><li><b>salons par univers</b> (noms exacts) : par exemple <code>ptre-fr-123</code>, <code>ptre-fr-123-gala</code> et <code>ptre-fr-123-fights</code></li></ul>Créez vos salons comme sur l\'image, puis tapez <b>/ptre-config</b> (ou <b>!ptre !config</b>) sur Discord pour activer le multi-univers.<br><br><a href="/?page=discord_integration">Guide complet de configuration Discord</a>',
"splash_lead" => "Sauvegardez, partagez et exploitez vos rapports d'espionnage OGame avec votre équipe, depuis Discord, OGLight, OGame Infinity ou EasyPTRE.",
"splash_cta_team" => "Créer votre équipe",
"splash_cta_easyptre" => "Installer EasyPTRE",
"splash_cta_bot" => "Inviter le bot Discord",
"splash_nav_compatibility" => "Compatibilité",
"splash_show_more" => "Afficher toutes les fonctionnalités",
"easyptre_gee" => '<h3>Galaxy Event Explorer ingame</h3>Les <b>évènements de galaxie de votre équipe</b> (nouvelles lunes, départs de planètes, etc) affichés <b>directement dans le jeu</b>, sur une carte de votre galaxie.<br><br>Les mêmes données que le <a href="/?page=galaxy_event_explorer">Galaxy Event Explorer</a> du site, sans quitter OGame.',
"easyptre_popup" => '<h3>Galaxy Pop-up</h3>Cliquez sur l\'icône PTRE d\'un joueur dans la galaxie pour afficher :<ul><li>ses infos PTRE et les changements récents de la position</li><li>les derniers évènements de galaxie</li><li>les notes partagées avec votre équipe</li><li>l\'évolution de ses points et classements</li></ul>Vos cibles sont mises en avant dans la galaxie, avec une liste <b>Do Not Probe</b> synchronisée avec votre équipe.',
"easyptre_agr" => '<h3>EasyPTRE avec AGR</h3>Si vous jouez avec AGR, EasyPTRE apporte les fonctionnalités PTRE de base :<ul><li>sauvegarde des RE dans votre équipe et envoi sur Discord</li><li>envoi des activités ingame et des contre-espionnages</li><li>suivi des évènements de galaxie (avec notifications Discord)</li><li>flotte du joueur (meilleur RE) directement dans le jeu</li><li>partage des cibles avec votre équipe</li></ul>',
"splash_compatibility_table_title" => 'Table de compatibilité des outils',
// Tools compatibility table (pages/splash.php)
"compat_feature" => 'Fonctionnalité',
"compat_install" => 'Installer',
"compat_details" => 'détails',
"compat_yes" => 'YES',
"compat_no" => 'NO',
"compat_spy_reports" => 'Importer des rapports d\'espionnage vers PTRE',
"compat_discord" => 'RE envoyé en notification Discord',
"compat_best_report" => 'Récupération Ingame des infos PTRE des cibles',
"compat_activities" => 'Envoyer les activités Ingame des cibles vers PTRE',
"compat_counter_spy" => 'Envoyer les messages de contre-espionnages en tant qu\'activité Ingame',
"compat_activity_graph" => 'Affichage du graphique d\'activité Ingame',
"compat_galaxy_push" => 'Envoi des informations de la galaxie vers la base de données PTRE',
"compat_galaxy_sync" => 'Récupération Ingame des informations de la galaxie (volantes)',
"compat_targets" => 'Synchronisation des cibles d\'équipe',
"compat_friends_phalanx" => 'Friends &amp; Phalanx (listes des amis et niveaux de phalanges alliés)',
"compat_gee" => 'Affichage des évènements du Galaxy Event Explorer',
"compat_lifeforms" => 'Synchronisation des technos FDV avec PTRE'];