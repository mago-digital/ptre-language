<?php

    $lang_splash = ["splash_title" => "PTRE PRESENTATION",
"splash_top_features_title" => "Top Features",
"splash_configuration_title" => "PTRE configuration",
"splash_easyptre_title" => "EasyPTRE",
"splash_features_title" => "Other Features",
"splash_splash" => '<b>PTRE is an easy-to-use tool to save and share spy reports.</b> You can save spy reports from:
        <ul><li><b>Discord</b>, by installing the PTRE bot</li>
        <li><a href="https://greasyfork.org/fr/scripts/514909-oglight/code" target="_blank">OGLight</a>, by installing the add-on into your browser</li>
        <li><a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE, ingame official script for PTRE</a> (compatible with AGR, OGL, OGI)</li>
        <li>OGame Infinity</li>
        <li>Directly through the website</li></ul>

        <b>Your spy reports will be shared only with your team mates</b>. PTRE can also create an ingame activity profile, manage and sort spy reports.
        <br><br>To get started, you just need to <a href="/?page=team">create your team</a> and <a href="https://discordapp.com/oauth2/authorize?&client_id=512294332058042388&scope=bot%20applications.commands" target="_blank">install PTRE bot</a>.
        <br><br>Bellow, you will find all PTRE features.',
"splash_invitation_bot" => '<h3>Invit PTRE bot to your Discord server</h3>
            <br>To fully use PTRE features, you have to <a href="https://discordapp.com/oauth2/authorize?&client_id=512294332058042388&scope=bot%20applications.commands" target="_blank">invit the PTRE bot</a> to your Discord server.
            <br><br>The bot does <b>not need any administrator rights</b>.
            <br><br>And it does not need to be in each and every channels of your server.',
"splash_channel" => '<h3>Configure bot\'s access</h3>
                    <br>As a basic user, invit the bot to some channels where you want it to detect spy reports:
                    <ul>
                        <li>To all your channels</li>
                        <li>Or only to a dedicated channel</li>
                    </ul>',
"splash_associate" => '<h3>Create a Team and configure your Discord server</h3><a href="/?page=team">Create your Team</a> on the PTRE website, then type <b>/ptre-config</b> on your Discord server: a form guides you to link your server to your Team (WO key), choose the default universe, the spy reports channel and the notifications.<br><br>All spy reports posted on this Discord will be <b>private to your Team</b>. Without association, they are public.<br><br><a href="/?page=discord_integration">Full Discord setup guide</a>',
"ptre_example" => '<h3>Import spy reports from Discord</h3>
                    Copy-past spy reports API keys to your Discord server: it will be directly sent to the PTRE website and store into your team timeless database.<br><br><b>In addition, fleet evolution will be displayed!</b>',
"splash_re" => '<h3>Check fleet evolution</h3>
                    Your spy reports are stored till you delete them. Even after being removed from OGame API, it will still be available for your team.

                    <br><br>In addition, <b>PTRE displays fleet evolution</b> across spy reports.',
"splash_recherche" => '<h3>Player search via Discord</h3>
                    Find <b>all your spy reports via Discord</b>.<br><br>The player preview will contain: <ul><li>the best report</li><li>a link to PTRE profile</li><li>all his fleet last locations</li><li>number of ingame activities</li><li>previous nicknames</li></ul>',
"splash_alias" => '<h3>Add an alias to spy reports</h3>
                    You can tag any spy report:
                    <ul>
                        <li>To <b>easily find it</b> during researches</li>
                        <li>Track IG boring renaming</li>
                    </ul>',
"ptre_help" => '<h3>Advanced Discord research</h3>
                    The PTRE bot have many search options (universe, fleet, bunkers, etc).
                    <br><br><b>You can even manage multiple universes on your Discord server.</b>',
"splash_search" => '<h3>Advanced research via PTRE</h3>
                    You may also use advanced research on the PTRE website.',
"splash_report" => '<h3>Report deprecated spy reports</h3>
                    You can <b>report deprecated spy reports</b> to clean your database.',
"splash_gestion" => '<h3>Spy reports management</h3>
                    Reported spy reports will be deleted after one week. You can cancel a reporting.

                    <br><br>You may also <b>archive spy reports</b> to keep them aside.',
"multi_teams" => '<h3>Multi-Team management</h3>
                    You can join <b>several Teams</b> to use PTRE for each and every universe you are playing.

                    <br><br><b>Swap from a team to another with a simple click !</b>',
"splash_flash" => '<h3>Flash report</h3>
                    Via one Discord command, <b>list all fleet positions</b> of any player!<br>(banks will be skipped)',
"splash_oglight" => '<h3>OGLight / Infinity integration</h3>

                    <b>PTRE is integrated with OGLight.</b> You can <b>directly push</b> your spy reports <b>from ingame through OGLight!</b>
                    <br><br>OGLight / PTRE can <b>display an ingame activity profile</b> (details bellow).
                    <br><br><a href="https://greasyfork.org/fr/scripts/514909-oglight/code" target="_blank">Get started with OGLight!</a>
                    <br><i>(OGLight is not mandatory, but recommended)</i>',
"oglight_activity_planning" => '<h3>Ingame activity profile (vie OGL)</h3>The <b>OGL/PTRE activity graphic is directly displayed ingame</b>.<br><br>The PTRE button (in the OGL pinned pannel) will display :<ul><li>the PTRE informations of the target</li><li>the activity profile</li><li>a link to the PTRE profile</li><li>a link to the best report</li></ul>',
"ptre_activity_graph_short" => '<h3>Advanced activity table (1 to 60 min step)</h3>On the PTRE website, you can have access to a detailed activity profile with following features:<ul><li><b>full screen page</li><li>timeframe window from 1 minute to 60 minutes</li><li>counter-spy display</li><li>debris field display</li><li>drag and drop</li><li>detailled data tooltip</li></ul></b>',
"oglight_settings" => '<h3>OGLight Configuration</h3>Enter your Team key (TM-XXXX) in the OGLight settings.',
"meta_team" => '<h3>Coalition</h3>A Coalition allow <b>two PTRE Teams to share all their ingame activites and galaxy informations (as mobiles planets).</b><br><br><i>(Spy reports will not be shared.)</i>',
"ptre_profile" => 'On the PTRE profile page, you will find :<ul><li>the best report available</li><li>planet locations</li><li>activity graphic</li><li>all the spy reports</li></ul>',
"oglight_import_spy_report_acti" => '<h3>Counter-Spy reports</h3>
        <b>All counter-spy reports are sent to PTRE to update activity database.</b> <br><br>(Thoses actvities stacks with classic activities catched from galaxy view)',
"oglight_sync_planets" => '<h3>Planet / Moon sync over PTRE</h3>
                <b>PTRE/OGL syncs galaxy informations (coordinates) accross PTRE Coalition\'s users.</b><br><br>To demonstrate this feature: if Arthur finds Valentin\'s mobile moon in the galaxy, all members of Arthur\'s Coalition (and Team) will be able to see Valentin\'s mobile when they display OGL coordinates (even if they never saw Valentin\'s mobile).',
"galaxy_event_explorer" => '<h3>Galaxy Event Explorer</h3><b>Follow what is going on ingame!</b><br>This feature merges data from public API (like in MMORPG) <b>with data sent by OGLight and Infinity</b>. Data are updated when you browse the galaxy and shared with your teamates.<br><br><a href="/?page=galaxy_event_explorer">TRY GALAXY EVENT EXPLORER</a>',
"space_explorer" => '<h3>Space Explorer</h3><b>See galaxy events on a map!</b><br>The Space Explorer displays the same live events as Galaxy Event Explorer, but arranged geographically: one row per galaxy, systems bucketed into clickable tiles. Spot hot zones at a glance, drill down to details in a modal.<br><br><a href="/?page=space_explorer">TRY SPACE EXPLORER</a>',
"oglight_versus_infinity_1" => '<h3>Tool compatibility: OGLight VS OGame Infinity</h3><br>PTRE is fully integrated to OGLight.<br><br>On the OGame Infinity side (an OGLight fork): few features are missing, but you may still use the main features.<br><br>',
"orion_anomalies" => '<h3>Orion: anomaly surroundings</h3>With <a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE</a>, <b>each Orion anomaly displays a danger / warning / safe badge</b> (scanner and missions) depending on military top players in the system or nearby.<br><br>Hover or click the badge to open the Orion Box:<ul><li>the position owner</li><li>the players in the system</li><li>the military top players around</li></ul>Your allies (yourself, your alliance, your PTRE Team) are not counted as a danger. The <span style="color:var(--clr-danger)">(!)</span> flags a recent planet change seen by your Team.',
"orion_helper" => '<h3>Orion Helper</h3><b>Optimize your Orion gains</b> directly ingame:<ul><li>MSU per Lithium badge on each mission, colored according to your target</li><li>Premium Item, Lithium and Random Ships badges</li><li>missions sorted by MSU/Li or by MSU, delivery missions first</li><li>cargo ships needed on delivery missions</li></ul><i>(Can be disabled in EasyPTRE settings.)</i>',
"orion_simulator_helper" => '<h3>Simulator Helper</h3>In the Orion waves combat simulator, <b>keep only one ship type</b> of your loaded fleet, with the chosen amount.<br><br>Perfect to test single-ship-type fleets (full LC, full DS, etc).',
'easyptre' => '<h3>EasyPTRE</h3><b>If you use PTRE</b>, you should install <a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE</a>, no matter what is your main tool.<br><br>It\'s a tolerated tool that provides more PTRE features. Tool is compatible with AGR, OGL, OGI. It will adapt depending on what tool you use.',
"easyptre_friends_phalanx" => '<h3>Friends & Phalanx</h3>Directly ingame, EasyPTRE locates <b>your closest friends and their phalanx</b> around your position.<br><br>Perfect to know which ally can phalanx a target near you.',
"splash_position_8_finder" => '<h3>Position 8 Finder</h3>
                                       <a href="/?page=position_8_finder">An simple tool</a> to easily find the spot you need in your universe.<br><br>Just select the spot you want and browse free systems...',
"oglight_sync_targets" => '<h3>Targets sync</h3>Sync targets over your Team.<br>Thoses targets will be available to activity tracking, data sharing and highlighted in galaxy.',
"ptre_lifeforms_support" => '<h3>Lifeforms support</h3>PTRE supports Lifeforms: buildings, researchs, bonuses.',
"ptre_moonbreak" => '<h3>Moonbreak calculator</h3>PTRE give you the right number of DS needed to get a 100% moonbreak.',
"ptre_target_list" => '<h3>Ingame target list management</h3>Via PTRE website, manage targets you want to push ingame to your teammates. Thoses targets will be synced for activity tracking and highlighted in galaxy.',
"galaxy_notification" => '<h3>Galaxy notifications</h3>Get notifications overs Discord about what is going on ingame. New moons created, player leaving positions, etc.<br><br>You may click on link to display Galaxy Event Explorer.',
"ptre_auto_channel" => '<h3>Discord multi-universe</h3>If your Team plays on several universes, PTRE can send the notifications of each universe to its own channels:<ul><li><b>default channels</b> (free names): for instance <code>ptre-reports</code>, <code>ptre-galaxy</code> and <code>ptre-fights</code></li><li><b>per-universe channels</b> (exact names): for instance <code>ptre-en-1</code>, <code>ptre-en-1-gala</code> and <code>ptre-en-1-fights</code></li></ul>Create your channels like on the screenshot, then type <b>/ptre-config</b> (or <b>!ptre !config</b>) on Discord to enable the multi-universe mode.<br><br><a href="/?page=discord_integration">Full Discord setup guide</a>',
"splash_lead" => "Save, share and use your OGame spy reports with your Team, from Discord, OGLight, OGame Infinity or EasyPTRE.",
"splash_cta_team" => "Create your Team",
"splash_cta_easyptre" => "Install EasyPTRE",
"splash_cta_bot" => "Invite the Discord bot",
"splash_nav_compatibility" => "Compatibility",
"splash_show_more" => "Show all features",
"easyptre_gee" => '<h3>Ingame Galaxy Event Explorer</h3>Your <b>Team galaxy events</b> (new moons, players leaving planets, etc) displayed <b>directly ingame</b>, on a map of your galaxy.<br><br>The same data as the website <a href="/?page=galaxy_event_explorer">Galaxy Event Explorer</a>, without leaving OGame.',
"easyptre_popup" => '<h3>Galaxy Pop-up</h3>Click a player PTRE icon in the galaxy to display:<ul><li>his PTRE infos and the recent changes of the position</li><li>the last galaxy events</li><li>the notes shared with your Team</li><li>his points and ranks over the last days</li></ul>Your targets are highlighted in the galaxy, with a <b>Do Not Probe</b> list synced with your Team.',
"easyptre_agr" => '<h3>EasyPTRE with AGR</h3>If you play with AGR, EasyPTRE brings the PTRE core features:<ul><li>saving spy reports to your Team and pushing them to Discord</li><li>pushing ingame activities and counter spy messages</li><li>galaxy events tracking (with Discord notifications)</li><li>player fleet (best report) directly ingame</li><li>sharing targets with your Team</li></ul>',
"splash_compatibility_table_title" => 'Tools compatibility table',
// Tools compatibility table (pages/splash.php)
"compat_feature" => 'Tool Feature',
"compat_install" => 'Install',
"compat_details" => 'details',
"compat_yes" => 'YES',
"compat_no" => 'NO',
"compat_spy_reports" => 'Saving Spy Reports to PTRE',
"compat_discord" => 'Pushing Spy Reports to Discord',
"compat_best_report" => 'Displaying ingame PTRE best Spy report',
"compat_activities" => 'Sending player\'s activities to PTRE',
"compat_counter_spy" => 'Sending counter spy messages to activity database',
"compat_activity_graph" => 'Displaying activity graphic',
"compat_galaxy_push" => 'Detecting and sending new planets / moons to Team database',
"compat_galaxy_sync" => 'Syncing back ingame new planets / moons from PTRE',
"compat_targets" => 'Syncing Ingame Team targets',
"compat_friends_phalanx" => 'Friends &amp; Phalanx (close friends and phalanx levels)',
"compat_gee" => 'Display Galaxy Event Explorer events directly ingame',
"compat_lifeforms" => 'Researchs and Lifeform sync to PTRE'];