<?php

    $lang_splash = ["splash_title" => "PRESENTACIÓN DE PTRE",
"splash_top_features_title" => "Características principales",
"splash_configuration_title" => "Configuración PTRE",
"splash_easyptre_title" => "EasyPTRE",
"splash_features_title" => "Otras características",
"splash_splash" => '<b>PTRE es una herramienta fácil de usar para guardar y compartir informes de espionaje.</b> Puede guardar informes de espionaje desde:
        <ul><li><b>Discord</b>, instalando el bot PTRE</li>
        <li><a href="https://greasyfork.org/fr/scripts/514909-oglight/code" target="_blank">OGLight</a>, instalando el complemento en tu navegador</li>
        <li><a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE, official script para PTRE</a> (compatible con AGR, OGL, OGI)</li>
        <li>OGame Infinity</li>
        <li>Directamente a través del sitio web</li></ul>

        <b>Tus informes de espionaje se compartirán únicamente con tus compañeros de equipo</b>. PTRE también puede crear un perfil de actividad dentro del juego, administrar y ordenar informes de espionaje.
        <br><br>Para empezar, sólo necesitas <a href="/?page=team">crear tu equipo</a> y <a href="https://discordapp.com/oauth2/authorize?&client_id=512294332058042388&scope=bot%20applications.commands" target="_blank">instalar PTRE bot</a>.
        <br><br>A continuación encontrarás todas las funciones de PTRE.',
"splash_invitation_bot" => '<h3>Invita al bot PTRE a tu servidor de Discord</h3>
            <br>Para utilizar plenamente las funciones de PTRE, debes <a href="https://discordapp.com/oauth2/authorize?&client_id=512294332058042388&scope=bot%20applications.commands" target="_blank">invitar al bot PTRE</a> a tu servidor de Discord.
            <br><br>El bot <b>no necesita ningún derecho de administrador</b>.
            <br><br>Y no es necesario que esté en todos y cada uno de los canales de tu servidor.',
"splash_channel" => '<h3>Configurar el acceso del bot</h3>
                    <br>Como usuario básico, invita al bot a algunos canales donde deseas que detecte informes de espionaje:
                    <ul>
                        <li>A todos tus canales</li>
                        <li>O solo a un canal dedicado</li>
                    </ul>',
"splash_associate" => '<h3>Crea un equipo y configura tu servidor de Discord</h3><a href="/?page=team">Crea tu equipo</a> en el sitio web de PTRE y luego escribe <b>/ptre-config</b> en tu servidor de Discord: un formulario te guía para asociar tu servidor a tu equipo (clave WO), elegir el universo por defecto, el canal de informes y las notificaciones.<br><br>Todos los informes publicados en este Discord serán <b>privados para tu equipo</b>. Sin asociación, son públicos.<br><br><a href="/?page=discord_integration">Guía completa de configuración de Discord</a>',
"ptre_example" => '<h3>Importar informes de espionaje desde Discord</h3>
        Copia las claves API de los informes de espionaje a tu servidor Discord: se enviarán directamente al sitio web de PTRE y se almacenarán en la base de datos eterna de tu equipo.<br><br><b>¡Además, te mostrará la evolución de la flota!</b>',
"splash_re" => '<h3>Consulta la evolución de la flota</h3>
        Tus informes de espionaje se almacenan hasta que los eliminas. Incluso después de ser eliminado de la API de OGame, seguirá estando disponible para tu equipo.

                    <br><br>Además, <b>PTRE muestra la evolución de la flota</b> en los informes de espionaje.',
"splash_recherche" => '<h3>Búsqueda de jugadores a través de Discord</h3>
        Encuentra <b>todos tus informes de espionaje a través de Discord</b>.<br><br>La vista previa del jugador contendrá: <ul><li>el mejor informe</li><li>un enlace al perfil de PTRE</ li><li>todas las últimas ubicaciones de su flota</li><li>número de actividades dentro del juego</li><li>apodos anteriores</li></ul>',
"splash_alias" => '<h3>Añade un alias a los informes de espionaje</h3>
                    Puedes etiquetar cualquier informe de espionaje:
                    <ul>
                        <li>Para <b>encontrarlo fácilmente</b> durante las investigaciones</li>
                        <li>Cambio de nombre aburrido de seguimiento de IG</li>
                    </ul>',
"ptre_help" => '<h3>Investigación avanzada de discord</h3>
        El bot PTRE tiene muchas opciones de búsqueda (universo, flota, búnkeres, etc).
                    <br><br><b>Incluso puedes administrar múltiples universos en tu servidor Discord.</b>',
"splash_search" => '<h3>Investigación avanzada vía PTRE</h3>
                    También puede utilizar la investigación avanzada en el sitio web de PTRE.',
"splash_report" => '<h3>Informar sobre informes de espionaje obsoletos</h3>
                    Puedes <b>reportar informes de espionaje obsoletos</b> para limpiar tu base de datos.',
"splash_gestion" => '<h3>Gestión de informes de espionaje</h3>
                    Los informes de espionaje reportados se eliminarán después de una semana. Puede cancelar un informe.

                    <br><br>También puede <b>archivar informes de espionaje</b> para mantenerlos a un lado.',
"multi_teams" => '<h3>Gestión multiequipo</h3>
                    Puedes unirte a <b>varios equipos</b> para usar PTRE en todos y cada uno de los universos en los que estés jugando.

                    <br><br><b>Pasa de un equipo a otro con un simple clic !</b>',
"splash_flash" => '<h3>Informe flash</h3>
                    ¡A través de un comando de Discord, <b>enumera todas las posiciones de la flota</b> de cualquier jugador!<br>(se omitirán los bancos)',
"splash_oglight" => '<h3>Integración OGLight / Infinity</h3>

                    <b>PTRE está integrado con OGLight.</b> ¡Puedes <b>enviar directamente</b> tus informes de espionaje <b>desde el juego a través de OGLight!</b>
                    <br><br>OGLight / PTRE puede <b>mostrar un perfil de actividad dentro del juego</b> (detalles a continuación).
                    <br><br><a href="https://greasyfork.org/fr/scripts/514909-oglight/code" target="_blank">¡Empiece a utilizar OGLight!</a>
                    <br><i>(OGLight no es obligatorio, pero se recomienda)</i>',
"oglight_activity_planning" => '<h3>Perfil de actividad dentro del juego (ver OGL)</h3>El <b>gráfico de actividad OGL/PTRE se muestra directamente dentro del juego</b>.<br><br>El botón PTRE (en el panel fijado de OGL) mostrará:<ul ><li>la información PTRE del objetivo</li><li>el perfil de actividad</li><li>un enlace al perfil PTRE</li><li>un enlace al mejor informe</li></ul>',
"ptre_activity_graph_short" => '<h3>Perfil de actividad detallado (1-60 min)</h3>En el sitio web de PTRE, tienes acceso a un perfil de actividad detallado con las siguientes funciones:<ul><li><b>página a pantalla completa</b></li><li><b>ventana de tiempo de 1 a 60 minutos</b></li><li><b>contraespionajes</b></li><li><b>campos de escombros</b></li><li><b>arrastrar y soltar</b></li><li><b>información detallada al pasar el ratón</b></li></ul>',
"oglight_settings" => '<h3>Configuración de OGLight</h3>Ingrese su clave de equipo (TM-XXXX) en la configuración de OGLight.',
"meta_team" => '<h3>Coalición</h3>Una coalición permite <b>dos equipos PTRE compartir todas sus actividades dentro del juego e información de galaxias (como planetas móviles).</b><br><br><i>(Los informes de espionaje no se compartirán. )</i>',
"ptre_profile" => 'En la página de perfil de PTRE, encontrará:<ul><li>el mejor informe disponible</li><li>ubicaciones de planetas</li><li>gráfico de actividad</li><li>todos los informes de espionaje</li></ul>',
"oglight_import_spy_report_acti" => '<h3>Informes de contraespionaje</h3>
        <b>Todos los informes de contraespionaje se envían a PTRE para actualizar la base de datos de actividades.</b> <br><br>(Esas actividades se acumulan con actividades clásicas capturadas desde la vista de galaxia)',
"oglight_sync_planets" => '<h3>Sincronización planeta/luna a través de PTRE</h3>
                <b>PTRE/OGL sincroniza información de galaxias (coordenadas) entre los usuarios de PTRE Coalition.</b><br><br>Para demostrar esta característica: si Arthur encuentra la luna móvil de Valentin en la galaxia, todos los miembros de la Coalición (y el Equipo) de Arthur podrán ver el móvil de Valentin cuando muestren las coordenadas OGL (incluso si nunca vieron el móvil de Valentin).',
"galaxy_event_explorer" => '<h3>Galaxy Event Explorer</h3><b>¡Sigue lo que sucede dentro del juego!</b><br>Esta función combina datos de la API pública (como en MMORPG) <b>con datos enviados por OGLight e Infinity</b> . Los datos se actualizan cuando navegas por la galaxia y se comparten con tus compañeros de equipo.<br><br><a href="/?page=galaxy_event_explorer">PRUEBA EL EXPLORADOR DE EVENTOS DE GALAXY</a>',
"space_explorer" => '<h3>Space Explorer</h3><b>¡Ver los eventos de la galaxia en un mapa!</b><br>Space Explorer muestra los mismos eventos en vivo que Galaxy Event Explorer, pero de forma geográfica: una fila por galaxia, sistemas agrupados en losetas clicables. Detecta zonas calientes de un vistazo, abre los detalles en un modal.<br><br><a href="/?page=space_explorer">PROBAR SPACE EXPLORER</a>',
"oglight_versus_infinity_1" => '<h3>Compatibilidad de herramientas: OGLight VS OGame Infinity</h3><br>PTRE está completamente integrado en OGLight.<br><br>En el lado de OGame Infinity (una bifurcación de OGLight): faltan algunas funciones, pero aún puedes usar la principal. características.<br><br>',
"orion_anomalies" => '<h3>Orion: entorno de las anomalías</h3>Con <a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE</a>, <b>cada anomalía Orion muestra una insignia danger / warning / safe</b> (escáner y misiones) según la presencia de jugadores del top militar en el sistema o cerca.<br><br>Pasa el ratón o haz clic en la insignia para abrir la Orion Box:<ul><li>el propietario de la posición</li><li>los jugadores del sistema</li><li>el top militar alrededor</li></ul>Tus aliados (tú, tu alianza, tu Team PTRE) no cuentan como peligro. El <span style="color:var(--clr-danger)">(!)</span> indica un cambio de planeta reciente visto por tu Team.',
"orion_helper" => '<h3>Orion Helper</h3><b>Optimiza tus ganancias Orion</b> directamente en el juego:<ul><li>insignia MSU por Litio en cada misión, coloreada según tu objetivo</li><li>insignias Objeto Premium, Litio y Naves aleatorias</li><li>misiones ordenadas por MSU/Li o por MSU, entregas primero</li><li>naves de carga necesarias en las misiones de entrega</li></ul><i>(Se puede desactivar en los ajustes de EasyPTRE.)</i>',
"orion_simulator_helper" => '<h3>Simulator Helper</h3>En el simulador de combate de las oleadas Orion, <b>conserva un solo tipo de nave</b> de tu flota cargada, con la cantidad elegida.<br><br>Ideal para probar flotas de un solo tipo de nave (full GC, full EDLM, etc).',
'easyptre' => '<h3>EasyPTRE</h3><b>Si eres usuario PTRE</b>, puedes instalar <a href="https://openuserjs.org/scripts/GeGe_GM/EasyPTRE" target="_blank">EasyPTRE</a>.<br><br>Es una herramienta tolerada que proporciona especial funciones de PTRE para AGR, OGL, OGI.',
"easyptre_friends_phalanx" => '<h3>Friends & Phalanx</h3>Directamente en el juego, EasyPTRE localiza <b>a tus amigos más cercanos y sus falanges</b> alrededor de tu posición.<br><br>Ideal para saber qué aliado puede usar su falange sobre un objetivo cerca de ti.',
"splash_position_8_finder" => '<h3>Buscador de posición 8</h3>
                                       <a href="/?page=position_8_finder">Una herramienta sencilla</a> para encontrar fácilmente el lugar que necesitas en tu universo.<br><br>Simplemente selecciona el lugar que deseas y explora los sistemas gratuitos...',
"oglight_sync_targets" => '<h3>Sincronización de objetivos</h3>Sincroniza tus objetivos con tu equipo.<br>Estos objetivos se usan para el seguimiento de actividad, se comparten y se destacan en la galaxia.',
"ptre_lifeforms_support" => '<h3>Soporte de Formas de Vida</h3>PTRE soporta las Formas de Vida: edificios, investigaciones y bonificaciones.',
"ptre_moonbreak" => '<h3>Calculadora de destrucción de lunas</h3>PTRE te da el número exacto de Estrellas de la Muerte necesarias para destruir una luna al 100%.',
"ptre_target_list" => '<h3>Gestión de la lista de objetivos del juego</h3>Desde el sitio web de PTRE, gestiona los objetivos que quieres enviar al juego a tus compañeros de equipo. Estos objetivos se sincronizan para el seguimiento de actividad y se destacan en la galaxia.',
"galaxy_notification" => '<h3>Notificaciones de galaxia</h3>Recibe en Discord notificaciones de lo que pasa en el juego: nuevas lunas, jugadores que abandonan posiciones, etc.<br><br>Haz clic en el enlace para abrir el Galaxy Event Explorer.',
"ptre_auto_channel" => '<h3>Discord multiuniverso</h3>Si tu equipo juega en varios universos, PTRE puede enviar las notificaciones de cada universo a sus propios canales:<ul><li><b>canales por defecto</b> (nombres libres): por ejemplo <code>ptre-reports</code>, <code>ptre-galaxy</code> y <code>ptre-fights</code></li><li><b>canales por universo</b> (nombres exactos): por ejemplo <code>ptre-es-123</code>, <code>ptre-es-123-gala</code> y <code>ptre-es-123-fights</code></li></ul>Crea tus canales como en la imagen y luego escribe <b>/ptre-config</b> (o <b>!ptre !config</b>) en Discord para activar el modo multiuniverso.<br><br><a href="/?page=discord_integration">Guía completa de configuración de Discord</a>',
"splash_lead" => "Guarda, comparte y aprovecha tus informes de espionaje de OGame con tu equipo, desde Discord, OGLight, OGame Infinity o EasyPTRE.",
"splash_cta_team" => "Crear tu equipo",
"splash_cta_easyptre" => "Instalar EasyPTRE",
"splash_cta_bot" => "Invitar al bot de Discord",
"splash_nav_compatibility" => "Compatibilidad",
"splash_show_more" => "Ver todas las funciones",
"easyptre_gee" => '<h3>Galaxy Event Explorer en el juego</h3>Los <b>eventos de galaxia de tu equipo</b> (nuevas lunas, jugadores que abandonan planetas, etc) mostrados <b>directamente en el juego</b>, en un mapa de tu galaxia.<br><br>Los mismos datos que el <a href="/?page=galaxy_event_explorer">Galaxy Event Explorer</a> del sitio, sin salir de OGame.',
"easyptre_popup" => '<h3>Galaxy Pop-up</h3>Haz clic en el icono PTRE de un jugador en la galaxia para ver:<ul><li>su información PTRE y los cambios recientes de la posición</li><li>los últimos eventos de galaxia</li><li>las notas compartidas con tu equipo</li><li>la evolución de sus puntos y clasificaciones</li></ul>Tus objetivos se destacan en la galaxia, con una lista <b>Do Not Probe</b> sincronizada con tu equipo.',
"easyptre_agr" => '<h3>EasyPTRE con AGR</h3>Si juegas con AGR, EasyPTRE aporta las funciones básicas de PTRE:<ul><li>guardar los informes en tu equipo y enviarlos a Discord</li><li>enviar las actividades del juego y los contraespionajes</li><li>seguimiento de los eventos de galaxia (con notificaciones de Discord)</li><li>flota del jugador (mejor informe) directamente en el juego</li><li>compartir objetivos con tu equipo</li></ul>',
"splash_compatibility_table_title" => 'Tabla de compatibilidad de herramientas',
// Tools compatibility table (pages/splash.php)
"compat_feature" => 'Característica de herramienta',
"compat_install" => 'Instalar',
"compat_details" => 'detalles',
"compat_yes" => 'SÍ',
"compat_no" => 'NO',
"compat_spy_reports" => 'Guardar informes de espionaje en PTRE',
"compat_discord" => 'Llevando los informes de espionaje a Discord',
"compat_best_report" => 'Mostrando el mejor informe de espionaje de PTRE dentro del juego',
"compat_activities" => 'Enviar actividades del jugador a PTRE',
"compat_counter_spy" => 'Envío de mensajes de contraespionaje a la base de datos de actividades',
"compat_activity_graph" => 'Mostrando gráfico de actividad',
"compat_galaxy_push" => 'Detectar y enviar nuevos planetas/lunas a la base de datos del Equipo',
"compat_galaxy_sync" => 'Sincronización dentro del juego de nuevos planetas/lunas de PTRE',
"compat_targets" => 'Sincronización de los objetivos del Equipo (targets)',
"compat_friends_phalanx" => 'Friends &amp; Phalanx (amigos cercanos y nivel de falange)',
"compat_gee" => 'Mostrar Galaxy Event Explorer events ingame',
"compat_lifeforms" => 'Investigaciones y sincronización de Lifeform con PTRE'];