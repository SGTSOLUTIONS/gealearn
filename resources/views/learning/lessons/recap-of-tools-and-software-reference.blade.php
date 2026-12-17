{{-- resources/views/learning/lessons/15-20-recap.blade.php --}}
{{-- CONTENT ONLY --}}

<p>
    Module 16 is a reference library, not a story. Its 19 pages cover the tools you will meet in almost every GIS project,
    from desktop software to web services. This recap pulls them together into five groups, gives you a practice checklist,
    and points to what comes next.
</p>

<h2>Learning goals</h2>
<ul>
    <li>See how the 19 references fit into five tool groups</li>
    <li>Recall the one-line job of each tool</li>
    <li>Work through a practice checklist that touches every group</li>
</ul>
    

<h2>Visual Guide: The Five Groups at a Glance</h2>

<div class="gx-flow">

    <div class="gx-card gx-c1">
        <div class="gx-head">1 Desktop</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            16.1 QGIS<br>
            16.2 ArcGIS Pro<br>
            16.7 PyQGIS<br>
            16.8 ArcPy
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <div class="gx-card gx-c2">
        <div class="gx-head">2 Libraries</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            16.3 GDAL<br>
            16.4 OGR<br>
            16.5 GeoPandas<br>
            16.6 Shapely
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <div class="gx-card gx-c3">
        <div class="gx-head">3 Server</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            16.9 PostGIS<br>
            16.10 PostgreSQL<br>
            16.11 GeoServer<br>
            16.19 Spatial SQL
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <div class="gx-card gx-c4">
        <div class="gx-head">4 Web Maps</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            16.12 OpenLayers<br>
            16.13 Leaflet<br>
            16.14 CesiumJS
        </div>
    </div>

    <div class="gx-arrow">&rarr;</div>

    <div class="gx-card gx-c5">
        <div class="gx-head">5 Formats</div>
        <div style="padding: 8px; text-align: left; font-size: 11px; line-height: 1.6;">
            16.15 GeoJSON<br>
            16.16 WMS<br>
            16.17 WFS<br>
            16.18 Coordinate systems
        </div>
    </div>

</div>

<div class="gx-caption">
    Desktop &rarr; Libraries &rarr; Database / Server &rarr; Web Maps &rarr; Formats and Standards
</div>


<p>
    The diagram maps all 19 references into the five families introduced on the module's first page, so you can see where each page sits in a real workflow.
</p>

<h2>Key Points (Q&A)</h2>
<ul>
    <li><strong>What does the desktop group do?</strong> QGIS and ArcGIS Pro for interactive work, with PyQGIS and ArcPy to automate it.</li>
    <li><strong>What does the libraries group do?</strong> GDAL and OGR convert and process files, GeoPandas handles spatial tables, and Shapely builds and tests geometries.</li>
    <li><strong>What does the database and server group do?</strong> PostgreSQL hosts PostGIS, which stores geometry and answers spatial SQL; GeoServer publishes that data as WMS and WFS.</li>
    <li><strong>What does the web maps group do?</strong> Leaflet, OpenLayers and CesiumJS display data in the browser: 2D simple, 2D full-featured, and 3D.</li>
    <li><strong>What does the formats and standards group do?</strong> GeoJSON exchanges vectors, WMS and WFS carry them over the web, and EPSG codes keep coordinate systems consistent.</li>
    <li><strong>Which tool should I pick?</strong> Interactive work → QGIS or ArcGIS Pro; batch processing → GDAL, OGR or GeoPandas; large shared data → PostGIS; publishing → GeoServer; display → Leaflet, OpenLayers or CesiumJS.</li>
</ul>

<h2>Practice Checklist</h2>
<div style="border: 2px solid #04AA6D; border-radius: 6px; padding: 12px; margin: 20px 0; background: #fff; font-size: 12px;">
    <ol style="margin: 0; padding-left: 20px; line-height: 1.8;">
        <li>Keep a one-page cheat sheet of your most used QGIS (or ArcGIS Pro) shortcuts.</li>
        <li>Run <code>gdalinfo</code> and <code>ogrinfo</code> on a file, then convert it with <code>ogr2ogr</code>.</li>
        <li>Read, reproject and save a layer with GeoPandas.</li>
        <li>Create a point, a buffer and an intersection with Shapely.</li>
        <li>Run one spatial SQL query in PostGIS and publish the layer in GeoServer.</li>
        <li>Show the layer in Leaflet or OpenLayers using WMS or GeoJSON.</li>
        <li>Check the EPSG code of every dataset before you combine them.</li>
    </ol>
</div>

<div class="tip">
    <p style="margin:0"><strong>Tip:</strong> Treat this module as a lookup, not a lesson to memorise. When a project needs a format, a command or a service, come back to the matching page, copy the pattern, and check the output before you trust it.</p>
</div>
