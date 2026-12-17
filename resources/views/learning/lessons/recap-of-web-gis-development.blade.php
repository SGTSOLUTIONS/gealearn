{{-- resources/views/learning/lessons/10-24-module-recap.blade.php --}}
{{-- CONTENT ONLY --}}

<p>
    The 23 topics go from Web GIS concepts to front-end and back-end basics, map libraries, interactive features, and secure deployment.
</p>

<h2>Learning goals</h2>
<ul>
    <li>Summarize the Web GIS workflow from concepts to deployment</li>
    <li>Connect front-end, back-end, and map libraries</li>
    <li>Complete the practice checklist to reinforce learning</li>
</ul>

<h2>Visual Guide: Web GIS Development Workflow</h2>
<div class="gx-flow">

    <div class="gx-card gx-c1">
        <div class="gx-head">1 Concepts</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
    <!-- Box 1: Concepts -->
    
            11.1 Introduction<br>
            11.2 Client-server<br>
            11.3 Web mapping
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <!-- Box 2: Front end -->
    <div class="gx-card gx-c2"> 
        <div class="gx-head">2 Frontend</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            11.4 HTML<br>
            11.5 CSS<br>
            11.6 JavaScript
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <!-- Box 3: Back end -->
    <div class="gx-card gx-c3"> 
        <div class="gx-head">3 Backend</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            11.7 PHP<br>
            11.8 REST API<br>
            11.9 JSON, GeoJSON
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <!-- Box 4: Libraries -->
    <div class="gx-card gx-c4"> 
        <div class="gx-head">4 Libraries</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            11.10 OpenLayers<br>
            11.11 Leaflet<br>
            11.12 CesiumJS
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <!-- Box 5: Features & Ship -->
    <div class="gx-card gx-c5"> 
        <div class="gx-head">5 Features</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            11.13 Interactive<br>
            11.14 Layers<br>
            11.15 GeoJSON<br>
            11.16 Styling<br>
            11.17 Search<br>
            11.18 Editing<br>
            11.19 Authentication<br>
            11.20 Roles<br>
            11.21 Dashboard<br>
            11.22 Responsive<br>
            11.23 Deployment
        </div>
    </div>

</div>

<div class="gx-caption">
    &larr; Learn the web &rarr; Serve data &rarr; Draw the map &rarr; Add tools &rarr; Secure and deploy &rarr;
</div>

<p>
    The diagram shows the structure of Module 10. The topics go from Web GIS concepts to front-end and back-end basics, map libraries, interactive features, and secure deployment. The practice checklist below helps reinforce learning. Next up is Module 11 - GeoServer and Map Services.
</p>

<h2>Practice checklist</h2>
<ul>
    <li>Build an HTML page with a Leaflet map centred on your city and an OpenStreetMap base layer.</li>
    <li>Write a PHP script that returns a PostGIS table as GeoJSON.</li>
    <li>Load that GeoJSON with fetch() and style the polygons by population.</li>
    <li>Add a layer control and a search box that filters features by name.</li>
    <li>Add a login page and limit editing to the editor role.</li>
    <li>Show the map and a chart together in a responsive dashboard and deploy it over HTTPS.</li>
</ul>

<div class="tip">
    <p style="margin:0"><strong>Tip:</strong> Complete the practice checklist to reinforce the Web GIS concepts.</p>
</div>