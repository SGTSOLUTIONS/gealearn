<?php
// Topic 11.2: GeoServer Installation
$topic_11_2 = <<<'HTML'
<p>
    GeoServer needs a Java runtime and can be installed from a zip, an installer, a WAR file or a Docker image.
    Every installation follows the same path: get a supported Java, download GeoServer, start it and open it in a browser.
</p>

<h3>Learning goals</h3>
<ul>
    <li>List the install options</li>
    <li>Start GeoServer</li>
    <li>Change the default password</li>
</ul>

<h3>Visual Guide: Four Steps to a Running Server</h3>
<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: stretch; gap: 6px; margin: 20px 0; text-align: center; font-size: 11px;">
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #282A35; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #1565C0; color: #fff; padding: 6px; font-weight: bold;">1 Install Java</div>
        <div style="padding: 6px; background: #fff; flex: 1;">A supported version</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #04AA6D; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #2E7D32; color: #fff; padding: 6px; font-weight: bold;">2 Download</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Zip, WAR or Docker</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #2196F3; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #7B1FA2; color: #fff; padding: 6px; font-weight: bold;">3 Start</div>
        <div style="padding: 6px; background: #fff; flex: 1;">Startup script</div>
    </div>
    <div style="display: flex; align-items: center; font-size: 16px; color: #FF9800;">&rarr;</div>
    <div style="flex: 1 1 135px; min-width: 120px; border: 2px solid #9C27B0; border-radius: 6px; overflow: hidden; display: flex; flex-direction: column;">
        <div style="background: #E65100; color: #fff; padding: 6px; font-weight: bold;">4 Open</div>
        <div style="padding: 6px; background: #fff; flex: 1;">/geoserver in browser</div>
    </div>
</div>
<div style="text-align: center; font-family: monospace; color: #E65100; font-size: 13px; margin-bottom: 20px;">
    Install Java &rarr; Download &rarr; Start &rarr; Open browser
</div>

<h3>Two quick ways to start</h3>
<p>
    Docker is the quickest way to try GeoServer, and the platform-independent zip works on any system that has Java installed.
</p>
<div style="margin: 15px 0; padding: 10px 14px; background: #282A35; color: #fff; border-radius: 4px; font-family: monospace; font-size: 13px; overflow-x:auto;">
    # Option 1: Docker (quickest way to try)<br>
    docker run -d -p 8080:8080 docker.osgeo.org/geoserver:&lt;version&gt;<br><br>
    # Option 2: platform-independent zip<br>
    cd geoserver/bin<br>
    ./startup.sh&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;# startup.bat on Windows<br><br>
    # Then open http://localhost:8080/geoserver
</div>

<h3>Setup details</h3>
<ul>
    <li><strong>Options:</strong> Windows installer, zip, WAR file for Tomcat or Docker image; production works best as a WAR on Tomcat or Docker behind a reverse proxy with HTTPS.</li>
    <li><strong>Data directory:</strong> Holds configuration, styles and file-based data; keep it outside the install folder. Start and stop with bin/startup.sh and bin/shutdown.sh.</li>
    <li><strong>Security & ports:</strong> Change the admin and master passwords under Security > Users, Groups, Roles. If port 8080 is in use, map another one, e.g. -p 8081:8080.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Practical tip:</strong> Keep the data directory outside the install folder so upgrades are safe.</p>
</div>
HTML;

echo $topic_11_2;
?>